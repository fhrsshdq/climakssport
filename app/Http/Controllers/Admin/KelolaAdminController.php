<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KelolaAdminController extends Controller
{
    public function index()
    {
        $admins = User::orderBy('id', 'asc')->get();
        $currentUser = Auth::guard('web')->user();
        $currentRole = $currentUser ? $currentUser->admin_role : 'superadmin';

        $availableRoles = [
            'superadmin'   => 'Super Admin (Kontrol Penuh)',
            'showroom'     => 'Admin Showroom (Kendaraan & Test Drive)',
            'suku_cadang'  => 'Admin Suku Cadang & Bengkel (Sparepart & Servis)',
            'administrasi' => 'Admin Administrasi & Keuangan (Transaksi, Customer, Sales)',
        ];

        if ($currentRole === 'owner') {
            $availableRoles = ['owner' => 'Owner / Pemilik (Akses Penuh)'] + $availableRoles;
        }

        return view('admin.kelola-admin.index', compact('admins', 'currentUser', 'currentRole', 'availableRoles'));
    }

    public function store(Request $request)
    {
        $currentRole = Auth::guard('web')->user()?->admin_role ?? 'superadmin';
        $allowedRoles = $currentRole === 'owner'
            ? ['owner', 'superadmin', 'showroom', 'suku_cadang', 'administrasi']
            : ['superadmin', 'showroom', 'suku_cadang', 'administrasi'];

        $validated = $request->validate([
            'name'     => 'required|string|max:120',
            'email'    => 'required|email|max:180|unique:users,email',
            'password' => 'required|string|min:6|max:100',
            'role'     => 'required|in:' . implode(',', $allowedRoles),
        ], [
            'email.unique' => 'Email admin tersebut sudah terdaftar.',
            'role.in'      => 'Role yang dipilih tidak diizinkan untuk level akun Anda.',
        ]);

        $emailLower = strtolower(trim($validated['email']));

        User::create([
            'name'     => trim($validated['name']),
            'email'    => $emailLower,
            'password' => $validated['password'], // auto-hashed via User casts
        ]);

        $roles = User::getAdminRolesMap();
        $roles[$emailLower] = $validated['role'];
        User::saveAdminRolesMap($roles);

        return redirect()->route('admin.kelola-admin.index')
            ->with('success', "Akun admin {$validated['name']} ({$validated['role']}) berhasil ditambahkan!");
    }

    public function updateRole(Request $request, User $user)
    {
        $currentUser = Auth::guard('web')->user();
        $currentRole = $currentUser?->admin_role ?? 'superadmin';
        $targetRole = $user->admin_role;

        if ($currentUser && (int) $currentUser->id === (int) $user->id) {
            return redirect()->route('admin.kelola-admin.index')
                ->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
        }

        if ($targetRole === 'owner' && $currentRole !== 'owner') {
            return redirect()->route('admin.kelola-admin.index')
                ->with('error', 'Akun dengan role Owner terlindungi dan tidak dapat diubah oleh Super Admin.');
        }

        $allowedRoles = $currentRole === 'owner'
            ? ['owner', 'superadmin', 'showroom', 'suku_cadang', 'administrasi']
            : ['superadmin', 'showroom', 'suku_cadang', 'administrasi'];

        $validated = $request->validate([
            'role' => 'required|in:' . implode(',', $allowedRoles),
        ]);

        $roles = User::getAdminRolesMap();
        $roles[strtolower(trim($user->email))] = $validated['role'];
        User::saveAdminRolesMap($roles);

        return redirect()->route('admin.kelola-admin.index')
            ->with('success', "Role untuk {$user->name} berhasil diubah menjadi {$validated['role']}.");
    }

    public function destroy(User $user)
    {
        $currentUser = Auth::guard('web')->user();
        $currentRole = $currentUser?->admin_role ?? 'superadmin';
        $targetRole = $user->admin_role;

        if ($currentUser && (int) $currentUser->id === (int) $user->id) {
            return redirect()->route('admin.kelola-admin.index')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan untuk login.');
        }

        if ($targetRole === 'owner' && $currentRole !== 'owner') {
            return redirect()->route('admin.kelola-admin.index')
                ->with('error', 'Akun Owner terlindungi dan tidak dapat dihapus oleh Super Admin.');
        }

        $emailKey = strtolower(trim($user->email));
        $name = $user->name;
        $user->delete();

        $roles = User::getAdminRolesMap();
        unset($roles[$emailKey]);
        User::saveAdminRolesMap($roles);

        return redirect()->route('admin.kelola-admin.index')
            ->with('success', "Akun admin {$name} berhasil dihapus.");
    }
}
