<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ErpSystemSetting;
use App\Services\ErpThemeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FontSettingsController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->hasPermission('settings.font_system')) {
            abort(403, 'Unauthorized access to Font System Settings.');
        }
        $isFrozenForUser = !$user->hasPermission('settings.font_system');

        $page = (string) $request->query('page', '1');
        if (!in_array($page, ['1', '2', '3', '4'], true)) {
            $page = '1';
        }

        $modules = ErpThemeService::modules();
        $selectedModule = (string) $request->query('module', $page === '2' ? 'purchase' : ErpThemeService::GLOBAL_MODULE_KEY);
        if ($selectedModule !== ErpThemeService::GLOBAL_MODULE_KEY && !array_key_exists($selectedModule, $modules)) {
            $selectedModule = ErpThemeService::GLOBAL_MODULE_KEY;
        }

        $defaults = ErpThemeService::defaultFonts();
        $families = ErpThemeService::supportedFontFamilies();
        $weights = ErpThemeService::fontWeights();
        $sizes = ErpThemeService::fontSizes();

        $currentFonts = ErpThemeService::getSettings('font_system', $selectedModule === ErpThemeService::GLOBAL_MODULE_KEY ? null : $selectedModule);

        $applyAllSubPages = true;
        if ($selectedModule !== ErpThemeService::GLOBAL_MODULE_KEY) {
            $flag = ErpSystemSetting::where('category', 'font_system')
                ->where('scope_type', 'module')
                ->where('module_id', $selectedModule)
                ->value('sub_pages_scope');
            if ($flag !== null) {
                $applyAllSubPages = (bool) $flag;
            }
        }

        $configuredModules = ErpSystemSetting::where('category', 'font_system')
            ->where('scope_type', 'module')
            ->distinct()
            ->pluck('module_id')
            ->all();

        return view('settings.font_system', compact(
            'page',
            'modules',
            'selectedModule',
            'defaults',
            'families',
            'weights',
            'sizes',
            'currentFonts',
            'applyAllSubPages',
            'configuredModules',
            'isFrozenForUser'
        ));
    }

    public function save(Request $request)
    {
        $user = Auth::user();
        if (!$user->hasPermission('settings.font_system')) {
            abort(403, 'Frozen: Font System Setting requires Primary Administrator permission.');
        }

        $validated = $request->validate([
            'apply_type' => 'required|in:global,module,selected_modules',
            'module_id' => 'nullable|string|max:60',
            'selected_modules' => 'nullable|array',
            'sub_pages_scope' => 'nullable|boolean',
            'fonts' => 'required|array',
            'redirect_page' => 'nullable|string|max:4',
        ]);

        $defaults = ErpThemeService::defaultFonts();
        $validFamilies = array_keys(ErpThemeService::supportedFontFamilies());
        $validWeights = array_keys(ErpThemeService::fontWeights());
        $validSizes = array_map('strval', ErpThemeService::fontSizes());

        $cleanFonts = [];
        foreach ($validated['fonts'] as $key => $val) {
            if (!array_key_exists($key, $defaults)) {
                continue;
            }
            $str = trim((string) $val);
            if ($key === 'font_family') {
                $cleanFonts[$key] = in_array($str, $validFamilies, true) ? $str : 'Inter';
            } elseif (str_ends_with($key, '_weight')) {
                $cleanFonts[$key] = in_array($str, $validWeights, true) ? $str : $defaults[$key];
            } else {
                $cleanFonts[$key] = in_array($str, $validSizes, true) ? $str : $defaults[$key];
            }
        }

        $subPagesScope = (bool) ($validated['sub_pages_scope'] ?? true);

        if ($validated['apply_type'] === 'global') {
            $this->persistFontScope('global', ErpThemeService::GLOBAL_MODULE_KEY, true, $cleanFonts, $user->id);
            $msg = 'Global Font System settings saved successfully.';
        } elseif ($validated['apply_type'] === 'selected_modules') {
            $targets = $validated['selected_modules'] ?? [];
            if (empty($targets)) {
                $this->persistFontScope('global', ErpThemeService::GLOBAL_MODULE_KEY, true, $cleanFonts, $user->id);
                $msg = 'Global Font settings applied to all modules.';
            } else {
                foreach ($targets as $mod) {
                    if (array_key_exists($mod, ErpThemeService::modules())) {
                        $this->persistFontScope('module', $mod, $subPagesScope, $cleanFonts, $user->id);
                    }
                }
                $msg = 'Font settings applied to ' . count($targets) . ' selected module(s).';
            }
        } else {
            $mod = (string) ($validated['module_id'] ?? '');
            if ($mod === '' || $mod === ErpThemeService::GLOBAL_MODULE_KEY) {
                $this->persistFontScope('global', ErpThemeService::GLOBAL_MODULE_KEY, true, $cleanFonts, $user->id);
                $msg = 'Global Font System settings saved.';
            } else {
                $this->persistFontScope('module', $mod, $subPagesScope, $cleanFonts, $user->id);
                $msg = 'Module Font settings saved for ' . (ErpThemeService::modules()[$mod]['label'] ?? $mod) . '.';
            }
        }

        ActivityLog::record(
            action: 'updated',
            module: 'Font System Settings',
            description: $msg
        );

        return redirect()->route('settings.font-system', [
            'page' => $validated['redirect_page'] ?? '1',
            'module' => $validated['module_id'] ?? ErpThemeService::GLOBAL_MODULE_KEY,
        ])->with('success', $msg);
    }

    public function restoreDefault(Request $request)
    {
        $user = Auth::user();
        if (!$user->hasPermission('settings.font_system')) {
            abort(403, 'Frozen: Font System Setting requires Primary Administrator permission.');
        }

        $request->validate([
            'confirm_restore' => 'accepted',
        ], [
            'confirm_restore.accepted' => 'Please confirm by checking the confirmation box before restoring Inter default fonts.',
        ]);

        $existing = ErpSystemSetting::where('category', 'font_system')
            ->whereIn('scope_type', ['global', 'module'])
            ->get()
            ->toArray();

        if (!empty($existing)) {
            ErpSystemSetting::updateOrCreate(
                [
                    'category' => 'font_system',
                    'scope_type' => 'backup_snapshot',
                    'module_id' => 'last_before_restore',
                    'setting_key' => 'snapshot_json',
                ],
                [
                    'setting_value' => json_encode($existing),
                    'updated_by' => $user->id,
                ]
            );
        }

        ErpSystemSetting::where('category', 'font_system')
            ->whereIn('scope_type', ['global', 'module'])
            ->delete();

        ActivityLog::record(
            action: 'restored',
            module: 'Font System Settings',
            description: 'Restored System Default Inter Font System settings across all modules.'
        );

        return redirect()->route('settings.font-system', ['page' => '1'])
            ->with('success', 'Default Inter Font System configuration has been restored across all modules.');
    }

    private function persistFontScope(string $scopeType, string $moduleId, bool $subPagesScope, array $fonts, int $userId): void
    {
        foreach ($fonts as $key => $value) {
            ErpSystemSetting::updateOrCreate(
                [
                    'category' => 'font_system',
                    'scope_type' => $scopeType,
                    'module_id' => $moduleId,
                    'setting_key' => $key,
                ],
                [
                    'sub_pages_scope' => $subPagesScope,
                    'setting_value' => (string) $value,
                    'updated_by' => $userId,
                ]
            );
        }
    }
}
