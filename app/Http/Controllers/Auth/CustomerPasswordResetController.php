<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\PasswordOtp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CustomerPasswordResetController extends Controller
{
    /**
     * Step 1: Tampilkan halaman form input nomor WhatsApp terdaftar.
     */
    public function showForgotForm()
    {
        return view('customer.auth.forgot-password');
    }

    /**
     * Step 1 Submit: Cek nomor WhatsApp di database, buat 6 digit OTP (berlaku 5 menit),
     * simpan ke tabel password_otps, lalu arahkan ke Step 2 dengan simulasi bubble chat WhatsApp.
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|min:8|max:30',
        ], [
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'phone.min'      => 'Nomor WhatsApp minimal 8 digit.',
        ]);

        $customer = $this->findCustomerByPhone($request->input('phone'));

        if (!$customer) {
            return back()
                ->withErrors(['phone' => 'Nomor WhatsApp tersebut tidak terdaftar di sistem Climax Sport.'])
                ->withInput();
        }

        $canonicalPhone = $this->toCanonicalPhone($customer->phone ?: $request->input('phone'));
        $this->generateAndStoreOtp($request, $customer, $canonicalPhone);

        return redirect()->route('password.reset.otp');
    }

    /**
     * Step 2: Tampilkan halaman input 6 digit OTP, password baru, dan konfirmasi password
     * beserta notifikasi simulasi pesan WhatsApp di bagian atas layar.
     */
    public function showResetForm(Request $request)
    {
        $phone = $request->session()->get('otp_reset_phone');

        if (!$phone) {
            return redirect()
                ->route('password.request')
                ->withErrors(['phone' => 'Silakan masukkan nomor WhatsApp terdaftar terlebih dahulu untuk menerima kode OTP.']);
        }

        $waSimulation = $request->session()->get('wa_otp_simulation');
        $displayPhone = $this->formatDisplayPhone($phone);

        return view('customer.auth.reset-password-otp', compact('phone', 'displayPhone', 'waSimulation'));
    }

    /**
     * Kirim ulang kode OTP baru untuk nomor yang sedang dalam sesi reset password.
     */
    public function resendOtp(Request $request)
    {
        $phone = $request->session()->get('otp_reset_phone') ?: $request->input('phone');

        if (!$phone) {
            return redirect()->route('password.request');
        }

        $customer = $this->findCustomerByPhone($phone);
        if (!$customer) {
            return redirect()
                ->route('password.request')
                ->withErrors(['phone' => 'Nomor WhatsApp tidak ditemukan. Silakan masukkan ulang nomor Anda.']);
        }

        $canonicalPhone = $this->toCanonicalPhone($customer->phone ?: $phone);
        $this->generateAndStoreOtp($request, $customer, $canonicalPhone);

        return redirect()
            ->route('password.reset.otp')
            ->with('otp_resent', 'Kode OTP baru telah dikirim ulang ke simulasi WhatsApp Anda.');
    }

    /**
     * Step 2 Submit: Verifikasi OTP & masa berlaku, perbarui password dengan Hash::make(),
     * hapus data OTP, dan arahkan ke halaman /login dengan pesan sukses.
     */
    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'phone'    => 'required|string',
            'otp_code' => 'required|digits:6',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'phone.required'     => 'Sesi nomor WhatsApp tidak valid. Silakan ulangi dari langkah pertama.',
            'otp_code.required'  => 'Kode OTP 6 digit wajib diisi.',
            'otp_code.digits'    => 'Kode OTP harus berupa 6 digit angka.',
            'password.required'  => 'Password baru wajib diisi.',
            'password.min'       => 'Password baru minimal harus 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak sesuai.',
        ]);

        $canonicalPhone = $this->toCanonicalPhone($validated['phone']);

        $otpRecord = PasswordOtp::where('phone', $canonicalPhone)
            ->latest()
            ->first();

        if (!$otpRecord || $otpRecord->otp_code !== $validated['otp_code']) {
            return back()
                ->withErrors(['otp_code' => 'Kode OTP tidak valid. Silakan periksa kembali 6 digit kode pada simulasi pesan WhatsApp.'])
                ->withInput($request->except(['password', 'password_confirmation']));
        }

        if ($otpRecord->expires_at->isPast()) {
            $otpRecord->delete();
            $request->session()->forget('wa_otp_simulation');

            return back()
                ->withErrors(['otp_code' => 'Kode OTP telah kedaluwarsa (lebih dari 5 menit). Silakan klik "Kirim Ulang OTP" untuk kode baru.'])
                ->withInput($request->except(['password', 'password_confirmation']));
        }

        $customer = $this->findCustomerByPhone($canonicalPhone);

        if (!$customer) {
            return redirect()
                ->route('password.request')
                ->withErrors(['phone' => 'Akun customer tidak ditemukan di database.']);
        }

        $customer->password = Hash::make($validated['password']);
        $customer->save();

        // Hapus seluruh data OTP untuk nomor ini setelah berhasil digunakan
        PasswordOtp::where('phone', $canonicalPhone)->delete();
        $request->session()->forget(['otp_reset_phone', 'wa_otp_simulation']);

        return redirect()
            ->route('login')
            ->with('success', 'Password Anda berhasil diperbarui! Silakan login menggunakan password baru Anda.');
    }

    /**
     * Buat kode OTP 6 digit acak (berlaku 5 menit), simpan ke database & sesi simulasi WhatsApp.
     */
    private function generateAndStoreOtp(Request $request, Customer $customer, string $canonicalPhone): void
    {
        $otpCode = (string) random_int(100000, 999999);
        $expiresAt = now()->addMinutes(5);

        PasswordOtp::where('phone', $canonicalPhone)->delete();

        PasswordOtp::create([
            'phone'      => $canonicalPhone,
            'otp_code'   => $otpCode,
            'expires_at' => $expiresAt,
        ]);

        $request->session()->put('otp_reset_phone', $canonicalPhone);
        $request->session()->put('wa_otp_simulation', [
            'otp_code'             => $otpCode,
            'phone'                => $canonicalPhone,
            'display_phone'        => $this->formatDisplayPhone($canonicalPhone),
            'customer_name'        => $customer->name,
            'sent_at'              => now()->format('H:i'),
            'expires_at_formatted' => $expiresAt->format('H:i'),
            'expires_at_timestamp' => $expiresAt->timestamp,
        ]);
    }

    /**
     * Normalisasi input nomor telepon menjadi format internasional 628...
     */
    private function toCanonicalPhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone);

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        return $digits;
    }

    /**
     * Cari customer berdasarkan berbagai variasi penulisan nomor telepon (08..., 628..., +628..., 8...).
     */
    private function findCustomerByPhone(string $inputPhone): ?Customer
    {
        $canonical = $this->toCanonicalPhone($inputPhone);
        $local = str_starts_with($canonical, '62') ? '0' . substr($canonical, 2) : $canonical;
        $national = str_starts_with($canonical, '62') ? substr($canonical, 2) : ltrim($canonical, '0');

        $variants = array_values(array_unique(array_filter([
            trim($inputPhone),
            $canonical,
            '+' . $canonical,
            $local,
            $national,
        ])));

        $customer = Customer::whereIn('phone', $variants)->first();
        if ($customer) {
            return $customer;
        }

        // Fallback jika nomor di database disimpan dengan spasi atau tanda hubung (misal 0812-3456-7890)
        return Customer::whereNotNull('phone')
            ->get()
            ->first(function (Customer $item) use ($canonical) {
                return $this->toCanonicalPhone((string) $item->phone) === $canonical;
            });
    }

    /**
     * Format nomor 628... untuk tampilan ramah baca (+62 8xx-xxxx-xxxx).
     */
    private function formatDisplayPhone(string $canonicalPhone): string
    {
        if (str_starts_with($canonicalPhone, '62')) {
            $rest = substr($canonicalPhone, 2);
            return '+62 ' . preg_replace('/(\d{3})(\d{4})(\d+)/', '$1-$2-$3', $rest);
        }

        return $canonicalPhone;
    }
}
