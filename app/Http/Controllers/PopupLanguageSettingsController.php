<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Services\PopupLanguageService;
use Illuminate\Http\Request;

class PopupLanguageSettingsController extends Controller
{
    private function authorizeSettings(): void
    {
        $user = auth()->user();
        if (!$user || (!$user->isAdmin() && !$user->hasPermission('settings.popup_language'))) {
            abort(403, 'Unauthorized access to Popup Language Settings.');
        }
    }

    public function index()
    {
        $this->authorizeSettings();

        $currentLanguage = PopupLanguageService::currentLanguage();

        return view('settings.popup_language', compact('currentLanguage'));
    }

    public function save(Request $request)
    {
        $this->authorizeSettings();

        $validated = $request->validate([
            'language' => 'required|string|in:en,roman_ur',
        ]);

        $saved = PopupLanguageService::setLanguage($validated['language'], auth()->id());

        ActivityLog::record(
            action: 'updated',
            module: 'Popup Language Settings',
            description: 'Global popup language switched to ' . ($saved === 'roman_ur' ? 'Roman Urdu' : 'English')
        );

        $flashMsg = $saved === 'roman_ur'
            ? 'Popup language switched to Roman Urdu across the software.'
            : 'Popup language switched to English across the software.';

        return redirect()
            ->route('settings.popup-language')
            ->with('success', $flashMsg);
    }
}
