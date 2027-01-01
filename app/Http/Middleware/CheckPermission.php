<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(401, 'Unauthenticated.');
        }

        if (!$user->isActive()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'deactivated' => true,
                    'message' => EnsureUserIsActive::DEACTIVATED_MESSAGE,
                    'redirect' => route('login', ['deactivated' => 1]),
                ], 401);
            }

            return redirect()
                ->route('login')
                ->with('account_deactivated', EnsureUserIsActive::DEACTIVATED_MESSAGE);
        }

        $allowedPermissions = array_values(array_filter(array_map('trim', explode('|', $permission))));

        if (empty($allowedPermissions) || !$user->hasAnyPermission($allowedPermissions)) {
            abort(403, "You do not have permission [{$permission}] to access this section.");
        }

        return $next($request);
    }
}
