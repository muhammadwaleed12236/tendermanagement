<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;

/**
 * Queues HTML documents and renders them into real .pdf files in a single
 * headless Chrome/Edge CDP batch session (fast, keeps @page & letterheads),
 * with a pure-PHP multi-page PDF fallback if Chrome/Node is unavailable.
 */
class HeadlessPdfBatchRenderer
{
    /** @var array<int, array{zip_path:string, html:string, landscape:bool, margin_inches:float, prefer_css_page_size:bool}> */
    private array $queue = [];

    /**
     * Queue an HTML string to be rendered into a PDF inside the backup ZIP.
     */
    public function add(string $zipEntryPath, string $html, array $options = []): void
    {
        $this->queue[] = [
            'zip_path' => ltrim(str_replace('\\', '/', $zipEntryPath), '/'),
            'html' => $this->prepareHtmlAssetsForLocalPdf($html),
            'landscape' => (bool) ($options['landscape'] ?? false),
            'margin_inches' => (float) ($options['margin_inches'] ?? 0.2),
            'prefer_css_page_size' => (bool) ($options['prefer_css_page_size'] ?? true),
        ];
    }

    public function count(): int
    {
        return count($this->queue);
    }

    /**
     * Render all queued HTML documents and add the resulting PDFs directly into $zip.
     * Cleans up all temporary files after reading them into memory via addFromString().
     */
    public function renderAllIntoZip(\ZipArchive $zip): int
    {
        if (empty($this->queue)) {
            return 0;
        }

        $browserPath = self::detectBrowserBinary();
        $nodePath = self::detectNodeBinary();
        $scriptPath = base_path('scripts/html_to_pdf_batch.mjs');
        $canRunHeadless = $browserPath
            && $nodePath
            && self::safeIsFile($scriptPath)
            && function_exists('proc_open');

        if (!$canRunHeadless) {
            $renderedCount = 0;
            foreach ($this->queue as $item) {
                $fallbackBytes = self::buildPlainTextPdfFromHtml($item['html'], basename($item['zip_path']));
                if ($fallbackBytes !== '') {
                    $zip->addFromString($item['zip_path'], $fallbackBytes);
                    $renderedCount++;
                }
            }
            return $renderedCount;
        }

        $tempRoot = sys_get_temp_dir();
        if (!self::isWithinOpenBasedir($tempRoot) || !@is_dir($tempRoot) || !@is_writable($tempRoot)) {
            $tempRoot = storage_path('app/erp_pdf_tmp');
            if (!@is_dir($tempRoot)) {
                @mkdir($tempRoot, 0775, true);
            }
        }

        $workDir = rtrim($tempRoot, '\\/') . DIRECTORY_SEPARATOR . 'erp_pdf_batch_' . uniqid('', true);
        if (!@mkdir($workDir, 0775, true) && !is_dir($workDir)) {
            // Fallback directly to pure-PHP PDF generation if temp directory cannot be created
            $renderedCount = 0;
            foreach ($this->queue as $item) {
                $fallbackBytes = self::buildPlainTextPdfFromHtml($item['html'], basename($item['zip_path']));
                if ($fallbackBytes !== '') {
                    $zip->addFromString($item['zip_path'], $fallbackBytes);
                    $renderedCount++;
                }
            }
            return $renderedCount;
        }

        $renderedCount = 0;

        try {
            $tasks = [];
            foreach ($this->queue as $idx => $item) {
                $htmlFile = $workDir . DIRECTORY_SEPARATOR . "doc_{$idx}.html";
                $pdfFile = $workDir . DIRECTORY_SEPARATOR . "doc_{$idx}.pdf";
                @file_put_contents($htmlFile, $item['html']);
                $tasks[] = [
                    'index' => $idx,
                    'zipPath' => $item['zip_path'],
                    'htmlPath' => $htmlFile,
                    'pdfPath' => $pdfFile,
                    'landscape' => $item['landscape'],
                    'marginInches' => $item['margin_inches'],
                    'preferCssPageSize' => $item['prefer_css_page_size'],
                ];
            }

            try {
                $manifestPath = $workDir . DIRECTORY_SEPARATOR . 'manifest.json';
                @file_put_contents($manifestPath, json_encode($tasks, JSON_UNESCAPED_SLASHES));

                $process = new Process([$nodePath, $scriptPath, $browserPath, $manifestPath]);
                $process->setTimeout(max(90, count($tasks) * 3));
                $process->run();
            } catch (\Throwable $e) {
                // Fall back to pure-PHP PDF generation for any docs without Chrome output
            }

            foreach ($tasks as $idx => $task) {
                $pdfFile = $task['pdfPath'];
                $zipPath = $task['zipPath'];

                if (self::safeIsFile($pdfFile) && @filesize($pdfFile) > 200) {
                    $bytes = @file_get_contents($pdfFile);
                    if ($bytes !== false && str_starts_with($bytes, '%PDF')) {
                        $zip->addFromString($zipPath, $bytes);
                        $renderedCount++;
                        continue;
                    }
                }

                // Pure-PHP multi-page PDF fallback if headless Chrome wasn't present or failed on server
                $fallbackBytes = self::buildPlainTextPdfFromHtml($this->queue[$idx]['html'], basename($zipPath));
                if ($fallbackBytes !== '') {
                    $zip->addFromString($zipPath, $fallbackBytes);
                    $renderedCount++;
                }
            }
        } finally {
            if (@is_dir($workDir)) {
                File::deleteDirectory($workDir);
            }
        }

        return $renderedCount;
    }

    /**
     * Rewrite local web asset paths (/storage/..., /uploads/..., /images/..., http://host/storage/...)
     * to file:/// absolute paths so headless Chrome renders letterheads, logos, stamps & signatures.
     */
    private function prepareHtmlAssetsForLocalPdf(string $html): string
    {
        $publicRoot = str_replace('\\', '/', public_path());
        $storagePublic = str_replace('\\', '/', storage_path('app/public'));

        // Normalize full app/localhost URLs for storage/uploads/images into relative paths first
        $html = preg_replace_callback(
            '#\b(https?://[^/"\'\s)]+)(/(?:storage|uploads|images|assets|docs|company_profile)/[^"\'\s)>]+)#i',
            fn (array $m) => $m[2],
            $html
        ) ?? $html;

        // Convert root-relative local asset URLs inside src="..." or url(...) to file:/// paths
        $html = preg_replace_callback(
            '#(["\'(\s])(/(storage|uploads|images|assets|docs)/[^"\'\s)>]+)#i',
            function (array $m) use ($publicRoot, $storagePublic): string {
                $prefix = $m[1];
                $webPath = $m[2];
                $folder = strtolower($m[3]);
                $decoded = urldecode(strtok($webPath, '?#') ?: $webPath);

                $localPath = null;
                if ($folder === 'storage') {
                    $rel = ltrim(substr($decoded, strlen('/storage/')), '/');
                    $candidate = $storagePublic . '/' . $rel;
                    if (is_file($candidate)) {
                        $localPath = $candidate;
                    }
                }
                if (!$localPath) {
                    $candidate = $publicRoot . '/' . ltrim($decoded, '/');
                    if (is_file($candidate)) {
                        $localPath = $candidate;
                    }
                }

                if (!$localPath) {
                    return $m[0];
                }

                $uri = self::toFileUri($localPath);
                return $prefix . $uri;
            },
            $html
        ) ?? $html;

        // Remove print auto-trigger scripts and control toolbars so exported PDF is clean
        $html = str_replace('window.print()', 'void(0)', $html);
        $injectCss = '<style>@media print { .no-print, .btn, button { display: none !important; } }</style>';
        if (stripos($html, '</head>') !== false) {
            $html = preg_replace('#</head>#i', $injectCss . '</head>', $html, 1) ?? ($injectCss . $html);
        } else {
            $html = $injectCss . $html;
        }

        return $html;
    }

    private static function toFileUri(string $path): string
    {
        $normalized = str_replace('\\', '/', $path);
        $encoded = implode('/', array_map(
            fn ($seg) => preg_match('/^[A-Za-z]:$/', $seg) ? $seg : rawurlencode($seg),
            explode('/', ltrim($normalized, '/'))
        ));
        return str_starts_with($normalized, '/') ? 'file:///' . $encoded : 'file:///' . $encoded;
    }

    /**
     * Check whether a candidate path stays within PHP open_basedir restrictions (if active).
     */
    public static function isWithinOpenBasedir(string $path): bool
    {
        $path = trim($path);
        if ($path === '') {
            return false;
        }

        // Skip Windows drive paths on Linux and POSIX absolute paths on Windows
        if (DIRECTORY_SEPARATOR === '/' && preg_match('/^[A-Za-z]:[\\\\\/]/', $path)) {
            return false;
        }
        if (DIRECTORY_SEPARATOR === '\\' && str_starts_with($path, '/')) {
            return false;
        }

        $openBasedir = trim((string) @ini_get('open_basedir'));
        if ($openBasedir === '') {
            return true;
        }

        $normTarget = str_replace('\\', '/', $path);
        foreach (explode(PATH_SEPARATOR, $openBasedir) as $allowed) {
            $allowed = trim($allowed);
            if ($allowed === '') {
                continue;
            }
            $normAllowed = str_replace('\\', '/', $allowed);
            $normAllowedTrimmed = rtrim($normAllowed, '/');
            if ($normAllowedTrimmed === '') {
                return true;
            }
            if ($normTarget === $normAllowedTrimmed || str_starts_with($normTarget, $normAllowedTrimmed . '/')) {
                return true;
            }
        }

        return false;
    }

    /**
     * Safely check is_file() without triggering open_basedir E_WARNING exceptions.
     */
    public static function safeIsFile(?string $path): bool
    {
        if (!is_string($path) || trim($path) === '') {
            return false;
        }
        if (!self::isWithinOpenBasedir($path)) {
            return false;
        }

        set_error_handler(static fn () => true);
        try {
            return is_file($path);
        } catch (\Throwable $e) {
            return false;
        } finally {
            restore_error_handler();
        }
    }

    public static function detectBrowserBinary(): ?string
    {
        $candidates = array_filter([
            env('HEADLESS_BROWSER_PATH'),
            env('CHROME_PATH'),
            'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
            'C:\\Program Files (x86)\\Google\\Chrome\\Application\\chrome.exe',
            'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe',
            'C:\\Program Files\\Microsoft\\Edge\\Application\\msedge.exe',
            '/usr/bin/google-chrome',
            '/usr/bin/chromium',
            '/usr/bin/chromium-browser',
            '/usr/local/bin/chrome',
        ]);
        foreach ($candidates as $path) {
            if (self::safeIsFile((string) $path)) {
                return (string) $path;
            }
        }
        return null;
    }

    public static function detectNodeBinary(): ?string
    {
        $candidates = array_filter([
            env('NODE_PATH'),
            'C:\\Program Files\\nodejs\\node.exe',
            'C:\\Program Files (x86)\\nodejs\\node.exe',
            '/usr/bin/node',
            '/usr/local/bin/node',
        ]);
        foreach ($candidates as $path) {
            if (self::safeIsFile((string) $path)) {
                return (string) $path;
            }
        }
        if (!function_exists('proc_open')) {
            return null;
        }
        // Check PATH via Process safely
        try {
            $proc = new Process([DIRECTORY_SEPARATOR === '\\' ? 'where' : 'which', 'node']);
            $proc->setTimeout(5);
            $proc->run();
            if ($proc->isSuccessful()) {
                $first = trim(explode("\n", str_replace("\r", '', $proc->getOutput()))[0] ?? '');
                if ($first !== '' && self::safeIsFile($first)) {
                    return $first;
                }
            }
        } catch (\Throwable $e) {
            // Ignore lookup failure
        }
        return null;
    }

    /**
     * Minimal valid pure-PHP PDF 1.4 generator used only if headless Chrome/Node is absent.
     */
    public static function buildPlainTextPdfFromHtml(string $html, string $title = 'Document'): string
    {
        $clean = preg_replace('#<(script|style)\b[^>]*>.*?</\1>#is', ' ', $html) ?? $html;
        $clean = preg_replace('#<(tr|br|p|div|li|h[1-6])[^>]*>#i', "\n", $clean) ?? $clean;
        $clean = preg_replace('#<td[^>]*>#i', ' | ', $clean) ?? $clean;
        $text = html_entity_decode(strip_tags($clean), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $rawLines = preg_split('/\R+/', $text) ?: [];

        $lines = [$title, str_repeat('=', min(78, max(20, strlen($title))))];
        foreach ($rawLines as $line) {
            $trimmed = trim(preg_replace('/\s+/', ' ', $line) ?? '');
            if ($trimmed === '') {
                continue;
            }
            $ascii = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $trimmed) ?: $trimmed;
            $ascii = preg_replace('/[^\x20-\x7E]/', ' ', $ascii) ?? '';
            foreach (str_split($ascii, 92) as $chunk) {
                $lines[] = $chunk;
            }
        }

        $pages = array_chunk($lines, 48) ?: [['Empty Document']];
        $objects = [];
        $pageObjectIds = [];
        $nextId = 4; // 1=Catalog, 2=Pages, 3=Font

        foreach ($pages as $pageLines) {
            $stream = "BT\n/F1 10 Tf\n40 800 Td\n14 TL\n";
            foreach ($pageLines as $line) {
                $escaped = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $line);
                $stream .= "({$escaped}) Tj T*\n";
            }
            $stream .= 'ET';

            $contentId = $nextId++;
            $pageId = $nextId++;
            $objects[$contentId] = "<< /Length " . strlen($stream) . " >>\nstream\n{$stream}\nendstream";
            $objects[$pageId] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 3 0 R >> >> /Contents {$contentId} 0 R >>";
            $pageObjectIds[] = $pageId;
        }

        $kidsRef = implode(' ', array_map(fn ($id) => "{$id} 0 R", $pageObjectIds));
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[2] = "<< /Type /Pages /Kids [{$kidsRef}] /Count " . count($pageObjectIds) . ' >>';
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';
        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }
        $xrefOffset = strlen($pdf);
        $maxId = max(array_keys($objects));
        $pdf .= "xref\n0 " . ($maxId + 1) . "\n0000000000 65535 f \n";
        for ($i = 1; $i <= $maxId; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i] ?? 0);
        }
        $pdf .= "trailer\n<< /Size " . ($maxId + 1) . " /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF\n";

        return $pdf;
    }
}
