<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\BookingService;
use App\Models\Customer;
use App\Models\DetailTransaksi;
use App\Models\JenisService;
use App\Models\Kendaraan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ServicePageController extends Controller
{
    /**
     * Tampilkan halaman khusus booking service clinic supercar.
     */
    public function index()
    {
        $services = JenisService::with('spareparts')->where('is_active', true)->orderBy('id', 'asc')->get();
        if ($services->isEmpty()) {
            $services = JenisService::with('spareparts')->orderBy('id', 'asc')->get();
        }
        $supercars = Kendaraan::with('kategori')->orderBy('brand')->orderBy('name')->get();
        $groupedCars = $supercars->groupBy('brand');

        return view('customer.service.index', compact('services', 'supercars', 'groupedCars'));
    }

    /**
     * Cek ketersediaan slot jam servis berdasarkan tanggal (untuk UI inline /servis).
     */
    public function checkSlots(Request $request)
    {
        $date = $request->query('date', date('Y-m-d'));
        $maxPerSlot = 3;
        $times = [
            ['time' => '09:00', 'label' => '09:00 WIB', 'bay' => 'Service Bay 1 - 3'],
            ['time' => '11:00', 'label' => '11:00 WIB', 'bay' => 'Service Bay 1 - 3'],
            ['time' => '14:00', 'label' => '14:00 WIB', 'bay' => 'Service Bay 1 - 3'],
            ['time' => '16:00', 'label' => '16:00 WIB', 'bay' => 'Service Bay 1 - 3'],
        ];

        $bookedCounts = BookingService::whereDate('schedule_date', $date)
            ->where('status', '!=', 'Dibatalkan')
            ->selectRaw('schedule_time, COUNT(*) as total')
            ->groupBy('schedule_time')
            ->pluck('total', 'schedule_time');

        $quotasPath = storage_path('app/service_slot_quotas.json');
        $defaultQuotas = ['09:00' => 3, '11:00' => 3, '14:00' => 3, '16:00' => 3];
        $slotQuotas = file_exists($quotasPath)
            ? array_merge($defaultQuotas, json_decode(file_get_contents($quotasPath), true) ?? [])
            : $defaultQuotas;

        $slots = collect($times)->map(function ($slot) use ($bookedCounts, $slotQuotas) {
            $quota = (int) ($slotQuotas[$slot['time']] ?? 3);
            $used = (int) ($bookedCounts[$slot['time']] ?? 0);
            $left = max(0, $quota - $used);
            return [
                'time'  => $slot['time'],
                'label' => $slot['label'],
                'bay'   => $slot['bay'],
                'used'  => $used,
                'max'   => $quota,
                'left'  => $left,
            ];
        });

        return response()->json([
            'status' => 'success',
            'date'   => $date,
            'slots'  => $slots,
        ]);
    }

    /**
     * Simpan booking servis inline langsung ke database agar masuk ke Admin & Profil.
     */
    public function storeInline(Request $request)
    {
        if (!Auth::guard('customer')->check()) {
            return response()->json([
                'status'    => 'unauthenticated',
                'message'   => 'Silakan login terlebih dahulu untuk melakukan booking servis.',
                'login_url' => route('login'),
            ], 401);
        }

        $validated = $request->validate([
            'service_id'       => 'required',
            'kendaraan_id'     => 'nullable|integer|exists:kendaraans,id',
            'car_model'        => 'required_without:kendaraan_id|nullable|string|max:120',
            'police_number'    => 'required|string|max:25',
            'schedule_date'    => 'required|date|after_or_equal:today',
            'schedule_time'    => 'required|in:09:00,11:00,14:00,16:00',
            'service_location' => 'nullable|string|max:120',
            'complaint'        => 'nullable|string|max:1000',
        ]);

        $quotasPath = storage_path('app/service_slot_quotas.json');
        $defaultQuotas = ['09:00' => 3, '11:00' => 3, '14:00' => 3, '16:00' => 3];
        $slotQuotas = file_exists($quotasPath)
            ? array_merge($defaultQuotas, json_decode(file_get_contents($quotasPath), true) ?? [])
            : $defaultQuotas;
        $maxPerSlot = (int) ($slotQuotas[$validated['schedule_time']] ?? 3);

        $used = BookingService::whereDate('schedule_date', $validated['schedule_date'])
            ->where('schedule_time', $validated['schedule_time'])
            ->where('status', '!=', 'Dibatalkan')
            ->count();

        if ($used >= $maxPerSlot) {
            return response()->json([
                'status'  => 'full',
                'message' => 'Maaf, slot pada jam tersebut sudah penuh. Silakan pilih jam lain.',
            ], 422);
        }

        $jenisServiceId = ($validated['service_id'] === 'custom' || !is_numeric($validated['service_id']))
            ? null
            : (int) $validated['service_id'];

        $kendaraanId = !empty($validated['kendaraan_id']) ? (int) $validated['kendaraan_id'] : null;
        $customVehicleName = trim((string) ($validated['car_model'] ?? ''));
        if ($kendaraanId && $customVehicleName === '') {
            $car = Kendaraan::find($kendaraanId);
            if ($car) {
                $customVehicleName = trim($car->brand . ' ' . $car->name);
            }
        }

        $booking = BookingService::create([
            'customer_id'         => Auth::guard('customer')->id(),
            'kendaraan_id'        => $kendaraanId,
            'jenis_service_id'    => $jenisServiceId,
            'custom_vehicle_name' => $customVehicleName !== '' ? $customVehicleName : 'Supercar Client',
            'police_number'       => strtoupper(trim($validated['police_number'])),
            'schedule_date'       => $validated['schedule_date'],
            'schedule_time'       => $validated['schedule_time'],
            'service_location'    => $validated['service_location'] ?? 'Climax Flagship BSD',
            'complaint'           => trim((string) ($validated['complaint'] ?? '')) ?: 'Pemeriksaan rutin & diagnosa standar.',
            'status'              => 'Menunggu',
        ]);

        \App\Models\UserNotification::notifyCustomer(Auth::guard('customer')->user(), [
            'category' => 'service',
            'title'    => 'Booking Service Clinic Diajukan',
            'message'  => ($booking->jenisService->name ?? 'Konsultasi / Custom Service') . " — {$booking->vehicle_display_name} pada " . \Carbon\Carbon::parse($booking->schedule_date)->translatedFormat('d M Y') . ' (Menunggu konfirmasi).',
            'url'      => route('customer.profile') . '#service',
        ]);

        return response()->json([
            'status'     => 'success',
            'message'    => 'Reservasi berhasil disimpan! Data sudah masuk ke sistem Admin.',
            'booking_id' => $booking->id,
        ]);
    }

    /**
     * Proses pembuatan reservasi servis, kalkulasi biaya, dan terbitkan invoice transaksi.
     */
    public function store(Request $request)
    {
        $customer = Auth::guard('customer')->user();
        if (!$customer) {
            return redirect()->route('login', ['redirect' => route('service.index')]);
        }

        $rules = [
            'service_ids'       => 'required|array|min:1',
            'service_ids.*'     => 'exists:jenis_services,id',
            'vehicle_source'    => 'required|in:inventory,custom',
            'police_number'     => 'required|string|max:25',
            'schedule_date'     => 'required|date|after_or_equal:today',
            'schedule_time'     => 'required|string',
            'service_location'  => 'required|string',
            'complaint'         => 'nullable|string|max:1000',
            'payment_method'    => 'required|in:transfer_bca,transfer_mandiri,qris,credit_card,pay_at_clinic',
        ];

        if ($request->vehicle_source === 'inventory') {
            $rules['kendaraan_id'] = 'required|exists:kendaraans,id';
        } else {
            $rules['custom_brand'] = 'required|string|max:100';
            $rules['custom_model'] = 'required|string|max:100';
            $rules['custom_year']  = 'nullable|integer|min:1970|max:' . (date('Y') + 1);
        }

        $messages = [
            'service_ids.required'         => 'Pilih minimal salah satu paket servis / perawatan supercar.',
            'vehicle_source.required'      => 'Pilih sumber kendaraan Anda.',
            'kendaraan_id.required'        => 'Pilih model unit supercar dari daftar katalog.',
            'custom_brand.required'        => 'Tuliskan brand supercar Anda (contoh: Ferrari, Porsche, McLaren).',
            'custom_model.required'        => 'Tuliskan tipe / model supercar Anda.',
            'police_number.required'       => 'Nomor plat polisi kendaraan wajib diisi.',
            'schedule_date.required'       => 'Tanggal kedatangan ke bengkel wajib ditentukan.',
            'schedule_date.after_or_equal' => 'Tanggal harus hari ini atau hari mendatang.',
            'schedule_time.required'       => 'Pilih jam sesi masuk servis bengkel.',
            'service_location.required'    => 'Pilih lokasi bengkel / showroom Climax Sport.',
            'payment_method.required'      => 'Pilih metode pembayaran yang Anda kehendaki.',
        ];

        $request->validate($rules, $messages);

        // 2. Ambil data paket servis yang dipilih & hitung total biaya
        $selectedServices = JenisService::whereIn('id', $request->service_ids)->get();
        $subtotal = $selectedServices->sum('estimated_cost');
        
        // PPN 11% untuk perawatan resmi bengkel CBU
        $ppn = round($subtotal * 0.11);
        $totalAmount = $subtotal + $ppn;

        // 3. Tentukan kendaraan
        if ($request->vehicle_source === 'inventory') {
            $kendaraan = Kendaraan::find($request->kendaraan_id);
            $kendaraanId = $kendaraan->id;
            $customVehicleName = $kendaraan->brand . ' ' . $kendaraan->name;
        } else {
            $kendaraanId = null;
            $customVehicleName = trim($request->custom_brand . ' ' . $request->custom_model . ($request->custom_year ? " ({$request->custom_year})" : ''));
        }

        // 4. Generate Nomor Invoice Resmi Unik
        // Format: INV-SRV-YYYYMMDD-XXXXX
        $dateCode = date('Ymd');
        $randomCode = strtoupper(Str::random(4));
        $invoiceNumber = "INV-SRV-{$dateCode}-{$randomCode}";

        // 5. Buat Transaksi
        $transaksi = Transaksi::create([
            'invoice_number' => $invoiceNumber,
            'customer_id'    => $customer->id,
            'total_amount'   => $totalAmount,
            'payment_method' => $this->getPaymentMethodLabel($request->payment_method),
            'status'         => 'Pending',
            'notes'          => "Booking Servis: {$customVehicleName} ({$request->police_number}) - " . ($request->complaint ?: 'Servis berkala & check-up'),
        ]);

        // 6. Buat Booking Service
        $booking = BookingService::create([
            'customer_id'         => $customer->id,
            'transaksi_id'        => $transaksi->id,
            'kendaraan_id'        => $kendaraanId,
            'custom_vehicle_name' => $customVehicleName,
            'jenis_service_id'    => $selectedServices->first()->id,
            'schedule_date'       => $request->schedule_date,
            'schedule_time'       => $request->schedule_time,
            'service_location'    => $request->service_location,
            'police_number'       => strtoupper(trim($request->police_number)),
            'complaint'           => trim((string) $request->complaint) ?: 'Pemeriksaan rutin & diagnosa standar.',
            'status'              => 'Menunggu',
        ]);

        // Update relasi balik transaksi ke booking
        $transaksi->update(['booking_service_id' => $booking->id]);

        // 7. Simpan detail item transaksi
        foreach ($selectedServices as $srv) {
            DetailTransaksi::create([
                'transaksi_id'     => $transaksi->id,
                'sparepart_id'     => null,
                'jenis_service_id' => $srv->id,
                'item_name'        => $srv->name,
                'quantity'         => 1,
                'unit_price'       => $srv->estimated_cost,
                'subtotal'         => $srv->estimated_cost,
            ]);
        }

        // Tambahkan baris PPN di detail transaksi agar transparan
        DetailTransaksi::create([
            'transaksi_id'     => $transaksi->id,
            'sparepart_id'     => null,
            'jenis_service_id' => null,
            'item_name'        => 'PPN 11% (Pajak Pertambahan Nilai Bengkel CBU)',
            'quantity'         => 1,
            'unit_price'       => $ppn,
            'subtotal'         => $ppn,
        ]);

        return redirect()->route('service.invoice', $invoiceNumber)->with('success', 'Reservasi Servis Supercar berhasil dibuat! Invoice resmi dan instruksi pembayaran telah diterbitkan.');
    }

    /**
     * Tampilkan halaman rincian detail paket servis supercar.
     */
    public function show($id)
    {
        $service = JenisService::with('spareparts')->findOrFail($id);
        $otherServices = JenisService::with('spareparts')
            ->where('id', '!=', $service->id)
            ->where('is_active', true)
            ->orderBy('id', 'asc')
            ->get();

        if ($otherServices->isEmpty()) {
            $otherServices = JenisService::with('spareparts')
                ->where('id', '!=', $service->id)
                ->orderBy('id', 'asc')
                ->get();
        }

        return view('customer.service.show', compact('service', 'otherServices'));
    }

    /**
     * Tampilkan invoice resmi pembayaran servis.
     */
    public function invoice($invoice_number)
    {
        $transaksi = Transaksi::where('invoice_number', $invoice_number)
            ->with(['customer', 'bookingService.kendaraan', 'bookingService.jenisService', 'details.jenisService'])
            ->firstOrFail();

        $booking = $transaksi->bookingService;
        $details = $transaksi->details;

        return view('customer.service.invoice', compact('transaksi', 'booking', 'details'));
    }

    /**
     * Label representasi metode pembayaran.
     */
    private function getPaymentMethodLabel($key)
    {
        return match ($key) {
            'transfer_bca'     => 'Transfer Bank BCA (Virtual Account)',
            'transfer_mandiri' => 'Transfer Bank Mandiri (Virtual Account)',
            'qris'             => 'QRIS Instant Payment (M-Banking & e-Wallet)',
            'credit_card'      => 'Kartu Kredit / Debit (Visa & MasterCard)',
            'pay_at_clinic'    => 'Bayar di Bengkel (Pay on Arrival / Cashier)',
            default            => 'Transfer Bank',
        };
    }
}
