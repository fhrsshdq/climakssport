<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'membership_tier'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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
        ];
    }

    public function isVip(): bool
    {
        return strtolower((string) ($this->membership_tier ?? 'regular')) === 'vip';
    }

    public function getAdminRoleAttribute(): string
    {
        $path = storage_path('app/admin_roles.json');
        if (!file_exists($path)) {
            return 'admin';
        }
        $roles = json_decode(file_get_contents($path), true) ?? [];
        return $roles[strtolower($this->email)] ?? 'admin';
    }

    public function getAdminRoleLabelAttribute(): string
    {
        return match ($this->admin_role) {
            'owner'        => 'Owner (Monitoring)',
            'superadmin'   => 'Superadmin',
            'administrasi' => 'Administrasi',
            'suku_cadang'  => 'Suku Cadang',
            default        => 'Admin Utama',
        };
    }
}
