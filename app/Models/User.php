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

    public static function getAdminRolesMap(): array
    {
        $path = storage_path('app/admin_roles.json');
        if (!file_exists($path)) {
            return [];
        }
        $decoded = json_decode((string) file_get_contents($path), true);
        if (!is_array($decoded)) {
            return [];
        }
        $normalized = [];
        foreach ($decoded as $email => $role) {
            $normalized[strtolower(trim((string) $email))] = $role === 'admin' ? 'superadmin' : strtolower(trim((string) $role));
        }
        return $normalized;
    }

    public static function saveAdminRolesMap(array $roles): void
    {
        $path = storage_path('app/admin_roles.json');
        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $clean = [];
        foreach ($roles as $email => $role) {
            $e = strtolower(trim((string) $email));
            $r = strtolower(trim((string) $role));
            if ($r === 'admin') {
                $r = 'superadmin';
            }
            if ($e !== '' && in_array($r, ['owner', 'superadmin', 'showroom', 'suku_cadang', 'administrasi'], true)) {
                $clean[$e] = $r;
            }
        }
        file_put_contents($path, json_encode($clean, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    public function getAdminRoleAttribute(): string
    {
        $roles = self::getAdminRolesMap();
        $role = $roles[strtolower(trim((string) $this->email))] ?? 'superadmin';
        return $role === 'admin' ? 'superadmin' : $role;
    }

    public function getAdminRoleLabelAttribute(): string
    {
        return match ($this->admin_role) {
            'owner'        => 'Owner / Pemilik',
            'superadmin'   => 'Super Admin',
            'showroom'     => 'Admin Showroom',
            'suku_cadang'  => 'Admin Suku Cadang & Bengkel',
            'administrasi' => 'Admin Administrasi & Keuangan',
            default        => 'Super Admin',
        };
    }
}
