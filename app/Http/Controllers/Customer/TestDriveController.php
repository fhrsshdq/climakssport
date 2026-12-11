<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Kendaraan;
use App\Models\ReservasiTestDrive;
use App\Models\Sales;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TestDriveController extends Controller
{
    /**
     * Tampilkan halaman khusus VIP Test Drive Supercar.
     */
    public function index(Request $request)
    {
        $supercars = Kendaraan::with('kategori')->orderBy('brand')->orderBy('name')->get();
        $groupedCars = $supercars->groupBy('brand');
        $salesList = Sales::where('is_active', true)->get();
        $selectedCarId = $request->query('car_id');

        return view('customer.test_drive.index', compact('supercars', 'groupedCars', 'salesList', 'selectedCarId'));
    }

    /**
     * Simpan reservasi test drive dari customer/tamu ke database.
     */
    public function store(Request $request)
    {
        $customer = Auth::guard('customer')->user();
        if (!$customer) {
            return redirect()->route('login', ['redirect' => url()->previous()]);
        }

        // Aturan validasi (hanya untuk customer yang sudah login)
        $rules = [
            'kendaraan_id'        => 'required|exists:kendaraans,id',
            'sales_id'            => 'nullable|integer|exists:sales,id',
            'schedule_date'       => 'required|date|after_or_equal:today',
            'schedule_time'       => 'required',
            'test_drive_location' => 'nullable|string|max:120',
            'delivery_address'    => 'nullable|string|max:300',
            'notes'               => 'nullable|string|max:500',
        ];

        $messages = [
            'kendaraan_id.required'        => 'Pilih unit supercar terlebih dahulu.',
            'kendaraan_id.exists'          => 'Unit supercar tidak ditemukan di database.',
            'schedule_date.required'       => 'Tanggal reservasi wajib diisi.',
            'schedule_date.after_or_equal' => 'Tanggal reservasi harus hari ini atau yang akan datang.',
            'schedule_time.required'       => 'Pilih jam reservasi.',
        ];

        $request->validate($rules, $messages);

        // Kontrol akses VIP Client di sisi server (tidak bisa di-spoof dari frontend)
        $isVip = $customer->isVip();
        $location = 'Showroom PIK (Regular Viewing)';
        $notes = trim((string) ($request->notes ?? ''));

        if ($isVip) {
            $requestedLocation = trim((string) ($request->test_drive_location ?? 'Showroom PIK'));
            $location = in_array($requestedLocation, ['Showroom PIK', 'Private Delivery ke Alamat Klien'], true)
                ? $requestedLocation
                : 'Showroom PIK';

            if ($location === 'Private Delivery ke Alamat Klien' && $request->filled('delivery_address')) {
                $addr = trim((string) $request->delivery_address);
                $notes = '[Alamat Private Delivery: ' . $addr . ']' . ($notes !== '' ? ' ' . $notes : '');
            }
        }

        // Tentukan Sales Executive aktif: utamakan pilihan customer (selama berstatus aktif),
        // jika kosong atau sudah dinonaktifkan fallback otomatis ke Sales aktif pertama.
        $assignedSales = null;
        if ($request->filled('sales_id')) {
            $assignedSales = Sales::active()->find($request->sales_id);
        }
        if (!$assignedSales) {
            $assignedSales = Sales::active()->orderBy('id')->first();
        }

        // Buat reservasi
        ReservasiTestDrive::create([
            'customer_id'         => $customer->id,
            'kendaraan_id'        => $request->kendaraan_id,
            'sales_id'            => $assignedSales ? $assignedSales->id : null,
            'schedule_date'       => $request->schedule_date,
            'schedule_time'       => $request->schedule_time,
            'test_drive_location' => $location,
            'status'              => 'Pending',
            'is_vip_priority'     => $isVip,
            'notes'               => $notes !== '' ? $notes : null,
        ]);

        $carObj = Kendaraan::find($request->kendaraan_id);
        $carTitle = $carObj ? \App\Models\Transaksi::formatVehicleName($carObj) : 'Supercar Unit';
        \App\Models\UserNotification::notifyCustomer($customer, [
            'category' => 'test_drive',
            'title'    => $isVip ? 'VIP Test Drive Dijadwalkan' : 'Showroom Viewing Diajukan',
            'message'  => "{$carTitle} pada " . \Carbon\Carbon::parse($request->schedule_date)->translatedFormat('d M Y') . " ({$request->schedule_time}) — Menunggu konfirmasi Admin.",
            'url'      => route('customer.profile') . '#testdrive',
        ]);

        $salesNameText = $assignedSales ? ('Sales Executive ' . $assignedSales->name) : 'Senior Sales Executive Climax Sport';
        $successMsg = $isVip
            ? "Reservasi VIP Private Test Drive (Prioritas) berhasil dikirim! {$salesNameText} akan segera menghubungi Anda via WhatsApp."
            : "Permohonan Showroom Viewing berhasil dikirim! {$salesNameText} akan segera menghubungi Anda via WhatsApp untuk konfirmasi jadwal.";

        return redirect()->back()->with('success', $successMsg);
    }
}
