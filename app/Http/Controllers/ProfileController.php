<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile overview and settings tabs.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        $activeTab = (string) $request->query('tab', 'overview');
        if (!in_array($activeTab, ['overview', 'password', 'appearance', 'notifications', 'activity', 'security'], true)) {
            $activeTab = 'overview';
        }

        $recentLogs = ActivityLog::where('user_id', $user->id)
            ->orderByDesc('id')
            ->take(10)
            ->get();

        return view('profile.edit', compact('user', 'activeTab', 'recentLogs'));
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        ActivityLog::record(
            action: 'updated',
            module: 'User Profile',
            description: 'Updated personal profile details.'
        );

        return Redirect::route('profile.edit', ['tab' => 'overview'])->with('success', 'Profile information updated successfully.');
    }

    /**
     * Upload and update profile avatar photo.
     */
    public function updatePhoto(Request $request): RedirectResponse
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $user = $request->user();
        if ($user->avatar_path && Storage::disk('public')->exists($user->avatar_path)) {
            Storage::disk('public')->delete($user->avatar_path);
        }

        $path = $request->file('avatar')->store('avatars', 'public');
        $user->update(['avatar_path' => $path]);

        ActivityLog::record(
            action: 'updated',
            module: 'User Profile',
            description: 'Updated user profile photo.'
        );

        return Redirect::route('profile.edit', ['tab' => 'overview'])->with('success', 'Profile photo updated successfully.');
    }

    /**
     * Save user notification preferences.
     */
    public function updateNotifications(Request $request): RedirectResponse
    {
        $user = $request->user();
        $prefs = [
            'tender_deadlines' => $request->boolean('tender_deadlines'),
            'bill_alerts' => $request->boolean('bill_alerts'),
            'task_reminders' => $request->boolean('task_reminders'),
            'backup_alerts' => $request->boolean('backup_alerts'),
        ];

        $user->update(['notification_preferences' => $prefs]);

        return Redirect::route('profile.edit', ['tab' => 'notifications'])->with('success', 'Notification settings saved successfully.');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
