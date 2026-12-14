<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminRole
{
    /**
     * Proteksi ketat RBAC untuk 5 role admin CLIMAX SPORT:
     * owner, superadmin, showroom, suku_cadang, administrasi.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = Auth::guard('web')->user();

        if (!$user) {
            return redirect()->route('admin.login');
        }

        $currentRole = $user->admin_role;

        // Superadmin memiliki akses penuh ke seluruh route admin
        if ($currentRole === 'superadmin') {
            return $next($request);
        }

        // Jika tidak ada parameter role tertentu, izinkan (mis. admin/dashboard)
        if (empty($roles)) {
            return $next($request);
        }

        $allowedRoles = [];
        foreach ($roles as $roleArg) {
            foreach (explode(',', $roleArg) as $r) {
                $r = strtolower(trim($r));
                if ($r !== '') {
                    $allowedRoles[] = $r;
                }
            }
        }

        if (!in_array($currentRole, $allowedRoles, true)) {
            abort(403, 'Akses ditolak. Halaman ini bukan bagian dari jobdesk divisi Anda.');
        }

        return $next($request);
    }
}
