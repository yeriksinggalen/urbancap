<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'assigned_area_slug', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_SUPER_ADMIN = 'super_admin';
    public const ROLE_OPERATOR_CCTV = 'operator_cctv';
    public const ROLE_CONTRIBUTOR_MITRA = 'contributor_mitra';
    public const ROLE_PEMANGKU_KEBIJAKAN = 'pemangku_kebijakan';
    public const ROLE_WISATAWAN = 'wisatawan';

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
            'is_active' => 'boolean',
        ];
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function canMonitorCctv(): bool
    {
        return $this->is_active && $this->hasRole(self::ROLE_SUPER_ADMIN, self::ROLE_OPERATOR_CCTV);
    }

    public function canManageMasterData(): bool
    {
        return $this->is_active && $this->hasRole(self::ROLE_SUPER_ADMIN);
    }

    public function canUpdatePartnerInfo(): bool
    {
        return $this->is_active && $this->hasRole(self::ROLE_SUPER_ADMIN, self::ROLE_CONTRIBUTOR_MITRA);
    }

    public function canAccessExecutiveDashboard(): bool
    {
        return $this->is_active && $this->hasRole(self::ROLE_SUPER_ADMIN, self::ROLE_PEMANGKU_KEBIJAKAN);
    }
}
