<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ErpSystemSetting;
use App\Services\ErpThemeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ThemeSettingsController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->hasPermission('settings.color_theme')) {
            abort(403, 'Unauthorized access to Color Theme Settings.');
        }
        $isFrozenForUser = !$user->hasPermission('settings.color_theme');

        $page = (string) $request->query('page', '1');
        if (!in_array($page, ['1', '2', '3', '4'], true)) {
            $page = '1';
        }

        $modules = ErpThemeService::modules();
        $selectedModule = (string) $request->query('module', $page === '2' ? 'purchase' : ErpThemeService::GLOBAL_MODULE_KEY);
        if ($selectedModule !== ErpThemeService::GLOBAL_MODULE_KEY && !array_key_exists($selectedModule, $modules)) {
            $selectedModule = ErpThemeService::GLOBAL_MODULE_KEY;
        }

        $defaults = ErpThemeService::defaultColors();
        $predefined = ErpThemeService::predefinedThemes();
        $globalColors = ErpThemeService::getSettings('color_theme', null);
        $currentColors = ErpThemeService::getSettings('color_theme', $selectedModule === ErpThemeService::GLOBAL_MODULE_KEY ? null : $selectedModule);
        $fonts = ErpThemeService::getSettings('font_system', null);

        $configuredModules = ErpSystemSetting::where('category', 'color_theme')
            ->where('scope_type', 'module')
            ->distinct()
            ->pluck('module_id')
            ->all();

        $applyAllSubPages = true;
        if ($selectedModule !== ErpThemeService::GLOBAL_MODULE_KEY) {
            $flag = ErpSystemSetting::where('category', 'color_theme')
                ->where('scope_type', 'module')
                ->where('module_id', $selectedModule)
                ->value('sub_pages_scope');
            if ($flag !== null) {
                $applyAllSubPages = (bool) $flag;
            }
        }

        return view('settings.color_theme', compact(
            'page',
            'modules',
            'selectedModule',
            'defaults',
            'predefined',
            'globalColors',
            'currentColors',
            'fonts',
            'configuredModules',
            'applyAllSubPages',
            'isFrozenForUser'
        ));
    }

    public function save(Request $request)
    {
        $user = Auth::user();
        if (!$user->hasPermission('settings.color_theme')) {
            abort(403, 'Frozen: Color Theme Setting requires Primary Administrator permission.');
        }

        $validated = $request->validate([
            'apply_type' => 'required|in:global,module,selected_modules',
            'module_id' => 'nullable|string|max:60',
            'selected_modules' => 'nullable|array',
            'sub_pages_scope' => 'nullable|boolean',
            'colors' => 'required|array',
            'redirect_page' => 'nullable|string|max:4',
        ]);

        $defaults = ErpThemeService::defaultColors();
        $cleanColors = [];
        foreach ($validated['colors'] as $key => $val) {
            if (!array_key_exists($key, $defaults)) {
                continue;
            }
            if ($key === 'active_preset') {
                $cleanColors[$key] = preg_replace('/[^a-z0-9_-]/i', '', (string) $val) ?: 'blue';
                continue;
            }
            $hex = strtoupper(trim((string) $val));
            if (!preg_match('/^#[0-9A-F]{6}$/', $hex)) {
                return back()->withErrors(['colors' => "Invalid HEX color code '{$val}' for {$key}."])->withInput();
            }
            $cleanColors[$key] = $hex;
        }

        $subPagesScope = (bool) ($validated['sub_pages_scope'] ?? true);

        if ($validated['apply_type'] === 'global') {
            $this->persistColorScope('global', ErpThemeService::GLOBAL_MODULE_KEY, true, $cleanColors, $user->id);
            $msg = 'Global Color Theme settings saved and applied across the system.';
        } elseif ($validated['apply_type'] === 'selected_modules') {
            $targets = $validated['selected_modules'] ?? [];
            if (empty($targets)) {
                $this->persistColorScope('global', ErpThemeService::GLOBAL_MODULE_KEY, true, $cleanColors, $user->id);
                $msg = 'Global Color Theme applied to all modules.';
            } else {
                foreach ($targets as $mod) {
                    if (array_key_exists($mod, ErpThemeService::modules())) {
                        $this->persistColorScope('module', $mod, $subPagesScope, $cleanColors, $user->id);
                    }
                }
                $msg = 'Theme settings applied to selected modules (' . count($targets) . ').';
            }
        } else {
            $mod = (string) ($validated['module_id'] ?? '');
            if ($mod === '' || $mod === ErpThemeService::GLOBAL_MODULE_KEY) {
                $this->persistColorScope('global', ErpThemeService::GLOBAL_MODULE_KEY, true, $cleanColors, $user->id);
                $msg = 'Global Color Theme settings saved.';
            } else {
                $this->persistColorScope('module', $mod, $subPagesScope, $cleanColors, $user->id);
                $msg = 'Module-wise color theme saved for ' . (ErpThemeService::modules()[$mod]['label'] ?? $mod) . '.';
            }
        }

        ActivityLog::record(
            action: 'updated',
            module: 'Color Theme Settings',
            description: $msg
        );

        return redirect()->route('settings.color-theme', [
            'page' => $validated['redirect_page'] ?? '1',
            'module' => $validated['module_id'] ?? ErpThemeService::GLOBAL_MODULE_KEY,
        ])->with('success', $msg);
    }

    public function restoreDefault(Request $request)
    {
        $user = Auth::user();
        if (!$user->hasPermission('settings.color_theme')) {
            abort(403, 'Frozen: Color Theme Setting requires Primary Administrator permission.');
        }

        $request->validate([
            'confirm_restore' => 'accepted',
        ], [
            'confirm_restore.accepted' => 'Please confirm by checking the confirmation box before restoring default theme.',
        ]);

        // Snapshot existing custom color theme settings before restoring default
        $existing = ErpSystemSetting::where('category', 'color_theme')
            ->whereIn('scope_type', ['global', 'module'])
            ->get()
            ->toArray();

        if (!empty($existing)) {
            ErpSystemSetting::updateOrCreate(
                [
                    'category' => 'color_theme',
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

        ErpSystemSetting::where('category', 'color_theme')
            ->whereIn('scope_type', ['global', 'module'])
            ->delete();

        ActivityLog::record(
            action: 'restored',
            module: 'Color Theme Settings',
            description: 'Restored System Default Blue & White Color Theme across all modules (previous settings snapshotted).'
        );

        return redirect()->route('settings.color-theme', ['page' => '1'])
            ->with('success', 'System Default Blue & White Color Theme has been restored across all modules.');
    }

    private function persistColorScope(string $scopeType, string $moduleId, bool $subPagesScope, array $colors, int $userId): void
    {
        foreach ($colors as $key => $value) {
            ErpSystemSetting::updateOrCreate(
                [
                    'category' => 'color_theme',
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
