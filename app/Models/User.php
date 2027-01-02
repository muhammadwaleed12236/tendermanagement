<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\ErpResetPasswordNotification;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'custom_permissions',
        'last_login_at',
        'last_login_ip',
        'company_name',
        'avatar_path',
        'designation',
        'company_established',
        'notification_preferences',
        'phone',
        'address',
        'tax_number',
        'strn_number',
        'agpr_vendor_no',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'custom_permissions' => 'array',
            'notification_preferences' => 'array',
            'last_login_at' => 'datetime',
        ];
    }

    public static function primaryAdmin(): ?self
    {
        return static::where('role', 'admin')->orderBy('id')->first();
    }

    public function adminTier(): int
    {
        if (!$this->isAdmin()) {
            return 0;
        }
        $adminIds = static::where('role', 'admin')
            ->orderBy('id')
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->values();
        $index = $adminIds->search((int) $this->id);
        return $index === false ? 0 : ($index + 1);
    }

    public function isPrimaryAdmin(): bool
    {
        if (!$this->isAdmin()) {
            return false;
        }
        $primary = static::primaryAdmin();
        return $primary ? ((int) $this->id === (int) $primary->id) : true;
    }

    public function avatarUrl(): ?string
    {
        $path = trim((string) ($this->avatar_path ?? ''));
        if ($path === '') {
            return null;
        }
        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($path) || file_exists(public_path('storage/' . $path))) {
            $ver = $this->updated_at ? $this->updated_at->timestamp : time();
            return route('profile.avatar', ['user' => $this->id, 'v' => $ver], false);
        }
        return null;
    }

    public function isSecondAdmin(): bool
    {
        return $this->adminTier() === 2;
    }

    public function isThirdOrHigherAdmin(): bool
    {
        return $this->adminTier() >= 3;
    }

    public function isSecondaryAdmin(): bool
    {
        return $this->isAdmin() && !$this->isPrimaryAdmin();
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    public function isAccountant(): bool
    {
        return $this->role === 'accountant';
    }

    public function isOperator(): bool
    {
        return $this->role === 'operator';
    }

    public function isAuditor(): bool
    {
        return $this->role === 'auditor';
    }

    public function isEvaluator(): bool
    {
        return $this->role === 'evaluator';
    }

    public function isVendor(): bool
    {
        return $this->role === 'vendor';
    }

    public function isActive(): bool
    {
        return ($this->status ?? 'active') === 'active';
    }

    /**
     * Check if user has specific permission
     */
    public function hasPermission(string $permission): bool
    {
        // Inactive users have zero permissions
        if (!$this->isActive()) {
            return false;
        }

        // Primary System Admin has all permissions automatically
        if ($this->isPrimaryAdmin()) {
            return true;
        }

        // 2nd Admin respects explicit custom_permissions (Color Theme & Font System frozen by default unless explicitly allowed)
        if ($this->isSecondaryAdmin()) {
            if (is_array($this->custom_permissions)) {
                if (in_array("!{$permission}", $this->custom_permissions, true)) {
                    return false;
                }
                return in_array($permission, $this->custom_permissions, true);
            }
            if (in_array($permission, ['settings.color_theme', 'settings.font_system'], true)) {
                return false;
            }
            return true;
        }

        // Explicit custom permissions strictly govern access when configured
        if (is_array($this->custom_permissions)) {
            if (in_array("!{$permission}", $this->custom_permissions, true)) {
                return false; // explicitly denied
            }
            return in_array($permission, $this->custom_permissions, true);
        }

        // Fall back to role permissions only when custom_permissions is null (role default)
        $rolePermissions = \App\Services\PermissionService::getPermissionsForRole($this->role ?? 'vendor');
        return in_array($permission, $rolePermissions, true);
    }

    /**
     * Check if user has any of the specified permissions
     */
    public function hasAnyPermission(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if ($this->hasPermission((string) $permission)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Check if user has one of the given roles
     */
    public function hasRole(string|array $roles): bool
    {
        if (is_string($roles)) {
            $roles = [$roles];
        }
        return in_array($this->role, $roles, true);
    }

    /**
     * Get clean display name for role
     */
    public function getRoleDisplayName(): string
    {
        return \App\Services\PermissionService::ROLES[$this->role]['name'] ?? ucfirst($this->role ?? 'User');
    }

    /**
     * Get badge styling for role
     */
    public function getRoleBadge(): array
    {
        return \App\Services\PermissionService::ROLES[$this->role] ?? [
            'name' => ucfirst($this->role ?? 'User'),
            'badge' => 'bg-slate-100 text-slate-800 border-slate-200',
            'dot' => 'bg-slate-400',
            'description' => 'User account',
        ];
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class, 'user_id');
    }

    public function tenders(): HasMany
    {
        return $this->hasMany(Tender::class, 'created_by');
    }

    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class, 'user_id');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'evaluator_id');
    }

    public function bills(): HasMany
    {
        return $this->hasMany(Bill::class, 'vendor_id');
    }

    /**
     * Send the branded Al-Madina Enterprises ERP password reset notification.
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ErpResetPasswordNotification((string) $token));
    }
}
