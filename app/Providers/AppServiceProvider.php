<?php

namespace App\Providers;

use App\Services\MailConfigService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Hydrate configured SMTP / Mail settings for Password Reset and outgoing ERP emails
        try {
            MailConfigService::applyRuntimeConfig();
        } catch (\Throwable) {
            // Ignore during initial bootstrap before database tables exist
        }

        // Grant permission check via User model hasPermission
        Gate::before(function ($user, $ability) {
            if ($user && method_exists($user, 'hasPermission')) {
                if ($user->hasPermission($ability)) {
                    return true;
                }
            }
            return null; // fallback to policies if defined
        });
    }
}
