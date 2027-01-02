<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Services\MailConfigService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailSettingsController extends Controller
{
    private function authorizeSettings(): void
    {
        $user = auth()->user();
        if (!$user || (!$user->isAdmin() && !$user->hasPermission('settings.email_smtp'))) {
            abort(403, 'Unauthorized access to Email & SMTP Settings.');
        }
    }

    public function index()
    {
        $this->authorizeSettings();

        $settings = MailConfigService::getStoredSettings();
        MailConfigService::applyRuntimeConfig();
        $effectiveMailer = MailConfigService::effectiveMailer();

        return view('settings.email_smtp', compact('settings', 'effectiveMailer'));
    }

    public function save(Request $request)
    {
        $this->authorizeSettings();

        $validated = $request->validate([
            'driver' => 'required|in:auto,smtp,phpmail,sendmail,log',
            'host' => 'nullable|string|max:255',
            'port' => 'nullable|integer|min:1|max:65535',
            'encryption' => 'required|in:tls,ssl,none',
            'username' => 'nullable|string|max:255',
            'password' => 'nullable|string|max:255',
            'from_address' => 'nullable|email|max:255',
            'from_name' => 'nullable|string|max:120',
            'allow_self_signed' => 'nullable|boolean',
            'clear_password' => 'nullable|boolean',
        ]);

        if ($validated['driver'] === 'smtp' && trim((string) ($validated['host'] ?? '')) === '') {
            return back()
                ->withInput($request->except('password'))
                ->withErrors(['host' => 'SMTP Host is required when SMTP Mail Server driver is selected (e.g., smtp.gmail.com or mail.yourdomain.com).']);
        }

        MailConfigService::saveSettings($validated, auth()->id());

        ActivityLog::record(
            action: 'updated',
            module: 'Email & SMTP Settings',
            description: 'Updated outgoing email configuration (driver: ' . $validated['driver'] . ')'
        );

        return redirect()
            ->route('settings.email-smtp')
            ->with('success', 'Email & SMTP settings saved successfully. You can now send a test email below.');
    }

    public function sendTest(Request $request)
    {
        $this->authorizeSettings();

        $validated = $request->validate([
            'test_email' => 'required|email|max:255',
        ]);

        $override = null;
        if ($request->filled('driver')) {
            $override = [
                'driver' => (string) $request->input('driver'),
                'host' => trim((string) $request->input('host', '')),
                'port' => trim((string) $request->input('port', '587')) ?: '587',
                'encryption' => (string) $request->input('encryption', 'tls'),
                'username' => trim((string) $request->input('username', '')),
                'from_address' => trim((string) $request->input('from_address', '')),
                'from_name' => trim((string) $request->input('from_name', '')) ?: 'Al-Madina Enterprises | ERP',
                'allow_self_signed' => $request->boolean('allow_self_signed'),
            ];
            if ($request->filled('password')) {
                $override['password'] = (string) $request->input('password');
            }
        }

        MailConfigService::applyRuntimeConfig($override);
        $mailer = MailConfigService::effectiveMailer();

        if ($mailer === 'log') {
            return back()
                ->withInput($request->except('password'))
                ->withErrors([
                    'test_email' => 'Active mailer is currently "log" only (no real email sent). Please select "SMTP Mail Server" (with Gmail / cPanel credentials) or "Hosting PHP Mail", then try Test Email again.',
                ]);
        }

        try {
            $toEmail = strtolower(trim($validated['test_email']));
            Mail::raw(
                "Al-Madina Enterprises | ERP — Test Email\n\n"
                . "Your outgoing mail configuration ({$mailer}) is working properly.\n"
                . "Sent at: " . now('Asia/Karachi')->format('d M Y, h:i A') . " PKT\n",
                function ($msg) use ($toEmail) {
                    $msg->to($toEmail)
                        ->subject('Al-Madina Enterprises | ERP — SMTP / Email Delivery Test');
                }
            );

            ActivityLog::record(
                action: 'sent',
                module: 'Email & SMTP Settings',
                description: 'Sent test email cleanly to ' . $toEmail . ' via ' . $mailer
            );

            return redirect()
                ->route('settings.email-smtp')
                ->with('success', 'Test email dispatched successfully to ' . $toEmail . ' using [' . strtoupper($mailer) . ']. Please check your Inbox or Spam folder.');
        } catch (\Throwable $e) {
            Log::error('ERP Test Email Failed: ' . $e->getMessage(), [
                'mailer' => $mailer,
                'host' => config('mail.mailers.smtp.host'),
                'port' => config('mail.mailers.smtp.port'),
            ]);

            return back()
                ->withInput($request->except('password'))
                ->withErrors([
                    'test_email' => 'Mail delivery failed (' . strtoupper($mailer) . '): ' . $e->getMessage(),
                ]);
        }
    }
}
