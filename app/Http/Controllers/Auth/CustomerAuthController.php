<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Customer;
use Illuminate\Support\Facades\Hash;

class CustomerAuthController extends Controller
{
    protected function rememberIntendedRedirect(Request $request): void
    {
        $redirect = trim((string) $request->query('redirect', ''));
        if ($redirect === '') {
            return;
        }

        // Hanya izinkan URL lokal (path relatif atau host yang sama) demi keamanan open-redirect
        $appHost = parse_url(url('/'), PHP_URL_HOST);
        $targetHost = parse_url($redirect, PHP_URL_HOST);
        $isRelative = str_starts_with($redirect, '/') && !str_starts_with($redirect, '//');

        if ($isRelative || ($targetHost && $targetHost === $appHost)) {
            $request->session()->put('url.intended', $redirect);
        }
    }

    public function showLoginForm(Request $request)
    {
        $this->rememberIntendedRedirect($request);
        return view('customer.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::guard('customer')->attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('customer.profile'));
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan tidak sesuai.',
        ])->onlyInput('email');
    }
    
    public function showRegisterForm(Request $request)
    {
        $this->rememberIntendedRedirect($request);
        return view('customer.auth.register');
    }

    public function register(Request $request)
    {
        // Support split first_name and last_name from the luxury form
        if (!$request->filled('name') && ($request->filled('first_name') || $request->filled('last_name'))) {
            $request->merge([
                'name' => trim($request->input('first_name') . ' ' . $request->input('last_name'))
            ]);
        }

        // Auto sync password_confirmation if not explicitly separate
        if ($request->filled('password') && !$request->has('password_confirmation')) {
            $request->merge([
                'password_confirmation' => $request->input('password')
            ]);
        }

        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:customers',
            'phone'    => 'required|string|max:30',
            'address'  => 'nullable|string|max:500',
            'password' => 'required|min:8|confirmed',
        ], [
            'name.required'     => 'Nama lengkap wajib diisi.',
            'email.required'    => 'Alamat email wajib diisi.',
            'email.unique'      => 'Alamat email ini sudah terdaftar.',
            'phone.required'    => 'Nomor telepon / WhatsApp wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal harus 8 karakter.',
        ]);

        $cleanPhone = preg_replace('/\D+/', '', $data['phone']);
        if (str_starts_with($cleanPhone, '8')) {
            $cleanPhone = '0' . $cleanPhone;
        } elseif (str_starts_with($cleanPhone, '62')) {
            $cleanPhone = '0' . substr($cleanPhone, 2);
        }

        $customer = Customer::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'phone'    => $cleanPhone ?: $data['phone'],
            'address'  => $data['address'] ?? null,
            'password' => Hash::make($data['password']),
        ]);

        Auth::guard('customer')->login($customer);
        $request->session()->regenerate();
        return redirect()->intended(route('customer.profile'))->with('success', 'Selamat datang di Climax Sport! Akun Anda telah aktif.');
    }

    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function updateProfile(Request $request)
    {
        $customer = Auth::guard('customer')->user();
        if (!$customer) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'phone'    => 'nullable|string|max:30',
            'address'  => 'nullable|string|max:500',
            'password' => 'nullable|min:8|confirmed',
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'password.min'       => 'Password baru minimal harus 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak sesuai.',
        ]);

        $customer->name = $validated['name'];
        if ($request->has('phone')) {
            $customer->phone = $validated['phone'];
        }
        if ($request->has('address')) {
            $customer->address = $validated['address'];
        }
        if ($request->filled('password')) {
            $customer->password = Hash::make($validated['password']);
        }

        $customer->save();

        return back()->with('success', 'Profil dan pengaturan akun berhasil diperbarui!');
    }
}
