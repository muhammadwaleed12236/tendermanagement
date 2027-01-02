<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Middleware\EnsureUserIsActive;
use App\Models\User;
use App\Services\MailConfigService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Support\Testing\Fakes\MailFake;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $normalized = Str::lower(trim((string) $request->input('email', '')));
        $request->merge(['email' => $normalized]);

        $request->validate([
            'email' => ['required', 'email'],
        ]);

        // Match case-insensitively on SQLite/MySQL so uppercase user input works cleanly.
        $matchedUser = User::whereRaw('LOWER(email) = ?', [$normalized])->first();
        if (!$matchedUser) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => __(Password::INVALID_USER)]);
        }

        if (!$matchedUser->isActive()) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => EnsureUserIsActive::DEACTIVATED_MESSAGE]);
        }

        MailConfigService::applyRuntimeConfig();

        $isFaked = (Mail::getFacadeRoot() instanceof MailFake) || app()->runningUnitTests();
        $activeMailer = MailConfigService::effectiveMailer();

        if ($activeMailer === 'log' && !$isFaked) {
            Log::warning('Password reset blocked from faking success because MAIL_MAILER is set to log-only.', [
                'email' => $matchedUser->email,
            ]);

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Outgoing email server (SMTP) is not configured yet on this server. Please contact System Admin to set up SMTP credentials in System Settings -> Email & SMTP Setting.',
                ]);
        }

        try {
            $status = Password::sendResetLink(['email' => $matchedUser->email]);
        } catch (\Throwable $e) {
            Log::error('Password reset email dispatch failed: ' . $e->getMessage(), [
                'email' => $matchedUser->email,
                'mailer' => $activeMailer,
                'host' => config('mail.mailers.smtp.host'),
            ]);

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Unable to send reset email right now (' . strtoupper($activeMailer) . '): ' . Str::limit($e->getMessage(), 180),
                ]);
        }

        return $status == Password::RESET_LINK_SENT
            ? back()->with('status', __('We have emailed your password reset link to :email. Please check both Inbox and Spam/Junk folders.', ['email' => $matchedUser->email]))
            : back()->withInput($request->only('email'))
                ->withErrors(['email' => __($status)]);
    }
}
