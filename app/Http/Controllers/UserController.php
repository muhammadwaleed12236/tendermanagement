<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\RolePermissionSetting;
use App\Models\User;
use App\Services\PermissionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of all users
     */
    public function index(Request $request)
    {
        $query = User::query();

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($role = $request->query('role')) {
            $query->where('role', $role);
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $users = $query->orderBy('name')->paginate(15)->withQueryString();

        // Statistics
        $totalUsers = User::count();
        $activeUsers = User::where('status', 'active')->count();
        $deactivatedUsers = User::where('status', 'inactive')->count();
        $adminUsers = User::whereIn('role', ['admin', 'manager'])->count();
        $staffUsers = User::whereIn('role', ['accountant', 'operator', 'auditor'])->count();

        $roles = PermissionService::ROLES;

        return view('users.index', compact('users', 'totalUsers', 'activeUsers', 'deactivatedUsers', 'adminUsers', 'staffUsers', 'roles'));
    }

    /**
     * Show the form for creating a new user
     */
    public function create()
    {
        $roles = PermissionService::ROLES;
        $permissionGroups = PermissionService::PERMISSIONS;

        return view('users.create', compact('roles', 'permissionGroups'));
    }

    /**
     * Store a newly created user in storage
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'role' => ['required', 'string', Rule::in(array_keys(PermissionService::ROLES))],
            'status' => ['required', 'string', Rule::in(['active', 'inactive'])],
            'company_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'custom_permissions' => ['nullable', 'array'],
            'custom_permissions.*' => ['string'],
        ]);

        $validated['password'] = Hash::make($validated['password']);
        if ($request->boolean('custom_permissions_submitted')) {
            $validated['custom_permissions'] = array_values($request->input('custom_permissions', []));
        } elseif ($validated['role'] === 'admin') {
            $all = array_keys(PermissionService::getAllPermissionsFlat());
            $validated['custom_permissions'] = array_values(array_diff($all, ['settings.color_theme', 'settings.font_system']));
        } else {
            $validated['custom_permissions'] = $request->input('custom_permissions', null);
        }

        $user = User::create($validated);

        ActivityLog::record(
            action: 'created',
            module: 'Users',
            description: "Created new user [{$user->name}] ({$user->email}) with role [{$user->getRoleDisplayName()}] and status [{$user->status}].",
            subject: $user,
            properties: [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'status' => $user->status,
                'permissions' => $user->custom_permissions,
            ]
        );

        return redirect()->route('users.index')->with('success', "User [{$user->name}] created successfully.");
    }

    /**
     * Show the form for editing the specified user
     */
    public function edit(User $user)
    {
        $roles = PermissionService::ROLES;
        $permissionGroups = PermissionService::PERMISSIONS;
        $rolePermissions = PermissionService::getPermissionsForRole($user->role);

        return view('users.edit', compact('user', 'roles', 'permissionGroups', 'rolePermissions'));
    }

    /**
     * Update the specified user in storage
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'role' => ['required', 'string', Rule::in(array_keys(PermissionService::ROLES))],
            'status' => ['required', 'string', Rule::in(['active', 'inactive'])],
            'company_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'custom_permissions' => ['nullable', 'array'],
            'custom_permissions.*' => ['string'],
        ]);

        // Safety check: Prevent deactivating yourself
        if ($user->id === Auth::id() && $validated['status'] === 'inactive') {
            return back()->withErrors(['status' => 'You cannot deactivate your own logged-in account.']);
        }

        // Safety check: Prevent secondary admins from deactivating the primary System Admin
        if ($user->isPrimaryAdmin() && $validated['status'] === 'inactive' && !Auth::user()?->isPrimaryAdmin()) {
            return back()->withErrors(['status' => 'Only the Primary System Administrator can deactivate the primary administrator account.']);
        }

        // Safety check: Prevent deactivating the only active administrator account
        if ($validated['role'] === 'admin' && $validated['status'] === 'inactive' && $user->isActive() && User::where('role', 'admin')->where('status', 'active')->count() <= 1) {
            return back()->withErrors(['status' => 'Cannot deactivate the only active administrator account.']);
        }

        // Safety check: Prevent demoting yourself from admin
        if ($user->id === Auth::id() && $user->isAdmin() && $validated['role'] !== 'admin') {
            return back()->withErrors(['role' => 'You cannot remove admin role from your own account.']);
        }

        $oldRole = $user->role;
        $oldStatus = $user->status;

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        if ($validated['role'] === 'admin' && $user->isPrimaryAdmin()) {
            $validated['custom_permissions'] = null;
        } elseif ($request->boolean('custom_permissions_submitted')) {
            $validated['custom_permissions'] = array_values($request->input('custom_permissions', []));
        } elseif ($validated['role'] === 'admin') {
            $validated['custom_permissions'] = is_array($user->custom_permissions)
                ? $user->custom_permissions
                : array_values(array_diff(array_keys(PermissionService::getAllPermissionsFlat()), ['settings.color_theme', 'settings.font_system']));
        } else {
            $validated['custom_permissions'] = $request->input('custom_permissions', null);
        }

        $user->update($validated);

        if ($user->status === 'inactive') {
            $this->revokeUserRememberToken($user);
        }

        ActivityLog::record(
            action: 'updated',
            module: 'Users',
            description: "Updated user [{$user->name}] ({$user->email}). Role: {$oldRole} &rarr; {$user->role}, Status: {$oldStatus} &rarr; {$user->status}.",
            subject: $user,
            properties: [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'status' => $user->status,
                'custom_permissions' => $user->custom_permissions,
            ]
        );

        return redirect()->route('users.index')->with('success', "User [{$user->name}] updated successfully.");
    }

    /**
     * Activate or deactivate a user account immediately and terminate remembered sessions.
     */
    public function toggleStatus(Request $request, User $user)
    {
        $actor = Auth::user();
        if (!$actor || !$actor->isAdmin()) {
            abort(403, 'Only System Administrators can activate or deactivate user accounts.');
        }

        if ($user->id === $actor->id) {
            return back()->with('error', 'You cannot deactivate your own logged-in account.');
        }

        if ($user->isPrimaryAdmin() && !$actor->isPrimaryAdmin()) {
            return back()->with('error', 'Only the Primary System Administrator can change the primary administrator account status.');
        }

        $requestedStatus = $request->input('status');
        $nextStatus = in_array($requestedStatus, ['active', 'inactive'], true)
            ? $requestedStatus
            : ($user->isActive() ? 'inactive' : 'active');

        if ($nextStatus === 'inactive' && $user->isAdmin() && $user->isActive() && User::where('role', 'admin')->where('status', 'active')->count() <= 1) {
            return back()->with('error', 'Cannot deactivate the only active administrator account.');
        }

        $oldStatus = $user->status ?? 'active';
        $user->update(['status' => $nextStatus]);

        if ($nextStatus === 'inactive') {
            $this->revokeUserRememberToken($user);

            ActivityLog::record(
                action: 'deactivated',
                module: 'Users',
                description: "Deactivated user [{$user->name}] ({$user->email}) and revoked active login access.",
                subject: $user,
                properties: ['old_status' => $oldStatus, 'status' => 'inactive', 'by' => $actor->email]
            );

            return redirect()->route('users.index')->with('success', "User [{$user->name}] has been deactivated. Active sessions will be logged out immediately.");
        }

        ActivityLog::record(
            action: 'activated',
            module: 'Users',
            description: "Activated user [{$user->name}] ({$user->email}) for portal access.",
            subject: $user,
            properties: ['old_status' => $oldStatus, 'status' => 'active', 'by' => $actor->email]
        );

        return redirect()->route('users.index')->with('success', "User [{$user->name}] has been activated and can now sign in.");
    }

    /**
     * Clear any persistent remember-me token when an account is deactivated.
     */
    protected function revokeUserRememberToken(User $user): void
    {
        $user->forceFill(['remember_token' => null])->saveQuietly();
    }

    /**
     * Remove the specified user from storage
     */
    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        if ($user->isAdmin() && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Cannot delete the only administrator account.');
        }

        $userName = $user->name;
        $userEmail = $user->email;
        $userRole = $user->getRoleDisplayName();

        $user->delete();

        ActivityLog::record(
            action: 'deleted',
            module: 'Users',
            description: "Deleted user account [{$userName}] ({$userEmail}) with role [{$userRole}].",
            properties: ['name' => $userName, 'email' => $userEmail, 'role' => $userRole]
        );

        return redirect()->route('users.index')->with('success', "User [{$userName}] was deleted successfully.");
    }

    /**
     * Bulk delete multiple user accounts safely (never self, primary admin, or sole remaining admin).
     */
    public function bulkDestroy(Request $request)
    {
        $ids = collect($request->input('ids', []))
            ->map(fn ($v) => (int) $v)
            ->filter(fn ($v) => $v > 0)
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return back()->with('error', 'Please select at least one user account to delete.');
        }

        $actor = Auth::user();
        $targets = User::whereIn('id', $ids->all())->get();
        $adminCount = User::where('role', 'admin')->count();
        $deletedCount = 0;
        $skipped = [];

        foreach ($targets as $target) {
            if ($target->id === Auth::id()) {
                $skipped[] = $target->name . ' (current session)';
                continue;
            }
            if ($target->isPrimaryAdmin() && (!$actor || !$actor->isPrimaryAdmin())) {
                $skipped[] = $target->name . ' (Primary Admin)';
                continue;
            }
            if ($target->isAdmin() && $adminCount <= 1) {
                $skipped[] = $target->name . ' (only admin)';
                continue;
            }
            if ($target->isAdmin()) {
                $adminCount--;
            }

            $uName = $target->name;
            $uEmail = $target->email;
            $uRole = $target->getRoleDisplayName();
            $target->delete();
            $deletedCount++;

            ActivityLog::record(
                action: 'deleted',
                module: 'Users',
                description: "Bulk deleted user account [{$uName}] ({$uEmail}) with role [{$uRole}].",
                properties: ['name' => $uName, 'email' => $uEmail, 'role' => $uRole]
            );
        }

        if ($deletedCount === 0) {
            return back()->with('error', 'No selected user accounts could be deleted.' . (!empty($skipped) ? ' Skipped: ' . implode(', ', $skipped) . '.' : ''));
        }

        $msg = "{$deletedCount} selected user account(s) deleted successfully.";
        if (!empty($skipped)) {
            $msg .= ' Skipped: ' . implode(', ', $skipped) . '.';
        }

        return redirect()->route('users.index')->with('success', $msg);
    }

    /**
     * Manage Roles and their default permissions matrix
     */
    public function roles()
    {
        $roles = PermissionService::ROLES;
        $permissionGroups = PermissionService::PERMISSIONS;

        // Load active permissions for each role
        $rolePermissionsMap = [];
        foreach ($roles as $key => $roleData) {
            $rolePermissionsMap[$key] = PermissionService::getPermissionsForRole($key);
        }

        // User count per role
        $roleCounts = User::selectRaw('role, count(*) as count')->groupBy('role')->pluck('count', 'role')->toArray();

        return view('users.roles', compact('roles', 'permissionGroups', 'rolePermissionsMap', 'roleCounts'));
    }

    /**
     * Update default permissions for roles
     */
    public function updateRolePermissions(Request $request)
    {
        $matrix = $request->input('role_permissions', []);

        foreach (array_keys(PermissionService::ROLES) as $roleKey) {
            if ($roleKey === 'admin') {
                continue; // Admin always has all
            }

            $perms = isset($matrix[$roleKey]) && is_array($matrix[$roleKey]) ? array_values($matrix[$roleKey]) : [];

            RolePermissionSetting::updateOrCreate(
                ['role' => $roleKey],
                ['permissions' => $perms]
            );
        }

        ActivityLog::record(
            action: 'updated',
            module: 'Users',
            description: "Updated global Role Permissions matrix for all user roles.",
            properties: $matrix
        );

        return redirect()->route('roles.index')->with('success', 'Role permissions matrix updated successfully.');
    }
}
