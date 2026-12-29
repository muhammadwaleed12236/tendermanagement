<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ErpSystemSetting;
use App\Services\DashboardWidgetService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardWidgetController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || (!$user->isAdmin() && !$user->hasAnyPermission(['settings.dashboard_widgets', 'settings.color_theme', 'settings.font_system']))) {
            abort(403, 'Unauthorized access to Dashboard Widgets Setup.');
        }

        $catalog = DashboardWidgetService::catalog();
        $selectedKeys = DashboardWidgetService::resolveSelectedKeys();
        $groupedCatalog = collect($catalog)->groupBy('group')->all();

        return view('settings.dashboard_widgets', compact(
            'catalog',
            'selectedKeys',
            'groupedCatalog'
        ));
    }

    public function save(Request $request)
    {
        $user = Auth::user();
        if (!$user || (!$user->isAdmin() && !$user->hasPermission('settings.dashboard_widgets'))) {
            abort(403, 'Unauthorized to update Dashboard Widgets.');
        }

        $validKeys = implode(',', array_keys(DashboardWidgetService::catalog()));
        $validated = $request->validate([
            'widgets' => 'required|array|size:4',
            'widgets.*' => "required|string|distinct|in:{$validKeys}",
        ], [
            'widgets.size' => 'Strictly 4 dashboard bottom boxes must be configured.',
            'widgets.*.distinct' => 'Each of the 4 dashboard bottom boxes must display a unique module.',
        ]);

        $ordered = array_values(array_slice($validated['widgets'], 0, 4));

        ErpSystemSetting::updateOrCreate(
            [
                'category' => DashboardWidgetService::SETTING_CATEGORY,
                'scope_type' => 'global',
                'module_id' => null,
                'setting_key' => DashboardWidgetService::SETTING_KEY,
            ],
            [
                'sub_pages_scope' => true,
                'setting_value' => json_encode($ordered),
                'updated_by' => $user->id,
            ]
        );

        ActivityLog::record(
            action: 'updated',
            module: 'SystemSettings',
            description: 'Updated Dashboard Bottom 4 Widgets: ' . implode(', ', $ordered)
        );

        return redirect()->route('settings.dashboard-widgets')
            ->with('success', 'Dashboard 4-Box Layout updated successfully! Open Dashboard to preview your customized widgets.');
    }

    public function reset()
    {
        $user = Auth::user();
        if (!$user || (!$user->isAdmin() && !$user->hasPermission('settings.dashboard_widgets'))) {
            abort(403, 'Unauthorized to reset Dashboard Widgets.');
        }

        $defaults = DashboardWidgetService::DEFAULT_KEYS;

        ErpSystemSetting::updateOrCreate(
            [
                'category' => DashboardWidgetService::SETTING_CATEGORY,
                'scope_type' => 'global',
                'module_id' => null,
                'setting_key' => DashboardWidgetService::SETTING_KEY,
            ],
            [
                'sub_pages_scope' => true,
                'setting_value' => json_encode($defaults),
                'updated_by' => $user->id,
            ]
        );

        ActivityLog::record(
            action: 'reset',
            module: 'SystemSettings',
            description: 'Restored Dashboard Bottom 4 Widgets to default configuration.'
        );

        return redirect()->route('settings.dashboard-widgets')
            ->with('success', 'Dashboard 4-Box Layout restored to defaults.');
    }
}
