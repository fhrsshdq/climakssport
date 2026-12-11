<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\BookingService;
use App\Models\Customer;
use App\Models\JenisService;
use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BookingServiceController extends Controller
{
    /**
     * Simpan permohonan booking service clinic dari customer/tamu ke database.
     */
    public function store(Request $request)
    {
        $customer = Auth::guard('customer')->user();
        if (!$customer) {
            return redirect()->route('login', ['redirect' => url()->previous()]);
        }

        $rules = [
            'kendaraan_id'        => 'nullable|exists:kendaraans,id',
            'custom_vehicle_name' => 'required_without:kendaraan_id|nullable|string|max:150',
            'jenis_service_id'    => 'required|exists:jenis_services,id',
            'police_number'       => 'required|string|max:20',
            'schedule_date'       => 'required|date|after_or_equal:today',
            'schedule_time'       => 'required',
            'complaint'           => 'nullable|string|max:1000',
        ];

        $messages = [
            'kendaraan_id.exists'       => 'Model kendaraan tidak ditemukan.',
            'jenis_service_id.required' => 'Pilih paket perawatan / servis.',
            'jenis_service_id.exists'   => 'Paket servis tidak valid.',
            'police_number.required'    => 'Nomor plat kendaraan (polisi) wajib diisi.',
            'schedule_date.required'    => 'Tanggal kedatangan servis wajib ditentukan.',
            'schedule_date.after_or_equal' => 'Tanggal harus hari ini atau setelahnya.',
            'schedule_time.required'    => 'Pilih jam kedatangan ke bengkel.',
        ];

        $request->validate($rules, $messages);

        // Tentukan kendaraan (dari katalog atau input manual custom_vehicle_name)
        $kendaraanId = $request->filled('kendaraan_id') ? (int) $request->kendaraan_id : null;
        $customVehicleName = trim((string) ($request->custom_vehicle_name ?? ''));
        if ($kendaraanId && $customVehicleName === '') {
            $car = Kendaraan::find($kendaraanId);
            if ($car) {
                $customVehicleName = trim($car->brand . ' ' . $car->name);
            }
        }

        // Buat data booking service
        $booking = BookingService::create([
            'customer_id'         => $customer->id,
            'kendaraan_id'        => $kendaraanId,
            'custom_vehicle_name' => $customVehicleName !== '' ? $customVehicleName : null,
            'jenis_service_id'    => $request->jenis_service_id,
            'schedule_date'       => $request->schedule_date,
            'schedule_time'       => $request->schedule_time,
            'police_number'       => strtoupper(trim($request->police_number)),
            'complaint'           => trim((string) $request->complaint) ?: 'Pemeriksaan rutin & diagnosa standar.',
            'status'              => 'Menunggu',
        ]);

        \App\Models\UserNotification::notifyCustomer($customer, [
            'category' => 'service',
            'title'    => 'Booking Service Clinic Diajukan',
            'message'  => ($booking->jenisService->name ?? 'Service Clinic') . " — {$booking->vehicle_display_name} pada " . \Carbon\Carbon::parse($booking->schedule_date)->translatedFormat('d M Y') . ' (Menunggu konfirmasi).',
            'url'      => route('customer.profile') . '#service',
        ]);

        return redirect()->back()->with('success', 'Permohonan Booking Service Clinic berhasil dikirim! Tim Master Technician Climax Sport akan segera menghubungi Anda via WhatsApp untuk konfirmasi penerimaan unit.');
    }
}
