<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\QuickAccessButton;
use App\Services\ErpThemeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuickAccessController extends Controller
{
    public function save(Request $request)
    {
        $user = Auth::user();
        if (!$user || (!$user->isAdmin() && !$user->hasPermission('users.manage'))) {
            abort(403, 'Only administrators can customize Quick Access buttons.');
        }

        $validated = $request->validate([
            'buttons' => 'required|array',
            'buttons.*.module_key' => 'required|string|max:80',
            'buttons.*.title' => 'required|string|max:100',
            'buttons.*.route_name' => 'required|string|max:120',
            'buttons.*.icon_class' => 'required|string|max:100',
            'buttons.*.accent_color' => 'nullable|string|max:20',
            'buttons.*.is_visible' => 'required|boolean',
        ]);

        QuickAccessButton::query()->delete();
        foreach (array_values($validated['buttons']) as $idx => $item) {
            QuickAccessButton::create([
                'user_id' => null,
                'module_key' => $item['module_key'],
                'title' => trim($item['title']),
                'route_name' => $item['route_name'],
                'icon_class' => $item['icon_class'],
                'accent_color' => $item['accent_color'] ?: '#0866D9',
                'sort_order' => $idx,
                'is_visible' => (bool) $item['is_visible'],
            ]);
        }

        ActivityLog::record(
            action: 'updated',
            module: 'Dashboard',
            description: 'Customized Dashboard Quick Access buttons (' . count($validated['buttons']) . ' items).'
        );

        return response()->json([
            'success' => true,
            'buttons' => ErpThemeService::getQuickAccessButtons(),
            'message' => 'Quick Access buttons updated successfully.',
        ]);
    }

    public function reset()
    {
        $user = Auth::user();
        if (!$user || (!$user->isAdmin() && !$user->hasPermission('users.manage'))) {
            abort(403, 'Unauthorized.');
        }

        QuickAccessButton::query()->delete();
        $buttons = ErpThemeService::getQuickAccessButtons();

        ActivityLog::record(
            action: 'reset',
            module: 'Dashboard',
            description: 'Reset Dashboard Quick Access buttons to default configuration.'
        );

        return response()->json([
            'success' => true,
            'buttons' => $buttons,
            'message' => 'Quick Access reset to defaults.',
        ]);
    }
}
