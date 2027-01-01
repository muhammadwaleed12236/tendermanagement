<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    public const DEACTIVATED_MESSAGE = 'Your account has been deactivated by the System Administrator. Please contact your System Administrator to restore access.';

    /**
     * Force-logout any authenticated user whose account has been deactivated.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && !$user->isActive()) {
            $userId = $user->id;
            $user->forceFill(['remember_token' => null])->saveQuietly();

            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if (config('session.driver') === 'database') {
                $table = config('session.table', 'sessions');
                if (Schema::hasTable($table)) {
                    DB::table($table)->where('user_id', $userId)->delete();
                }
            }

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'deactivated' => true,
                    'message' => self::DEACTIVATED_MESSAGE,
                    'redirect' => route('login', ['deactivated' => 1]),
                ], 401);
            }

            return redirect()
                ->route('login')
                ->with('account_deactivated', self::DEACTIVATED_MESSAGE);
        }

        return $next($request);
    }
}
