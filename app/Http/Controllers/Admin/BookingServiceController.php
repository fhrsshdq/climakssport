<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookingService;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class BookingServiceController extends Controller
{
    public function index()
    {
        $bookings = BookingService::with(['customer', 'kendaraan', 'jenisService'])->latest()->paginate(10);
        return view('admin.booking_service.index', compact('bookings'));
    }

    public function updateStatus(Request $request, BookingService $bookingService)
    {
        $validated = $request->validate([
            'status' => 'required|in:Menunggu,Dikonfirmasi,Diproses,Selesai,Dibatalkan',
            'estimated_cost' => 'nullable|numeric|min:0|max:99999999999',
            'technician_notes' => 'nullable|string|max:2000',
        ]);

        $bookingService->update($validated);

        // Sinkronkan nominal ke nota/transaksi yang sudah ada bila admin mengisi biaya hasil diagnosa
        if (!empty($validated['estimated_cost']) && (float) $validated['estimated_cost'] > 0) {
            Transaksi::where('booking_service_id', $bookingService->id)
                ->update(['total_amount' => $validated['estimated_cost']]);
        }

        if ($validated['status'] === 'Selesai' && Transaksi::where('booking_service_id', $bookingService->id)->doesntExist()) {
            $bookingService->load('jenisService');
            Transaksi::create([
                'invoice_number'     => 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4)),
                'customer_id'        => $bookingService->customer_id,
                'booking_service_id' => $bookingService->id,
                'total_amount'       => $bookingService->effective_cost ?? 0,
                'payment_method'     => 'Transfer / Tunai',
                'status'             => 'Lunas',
                'notes'              => 'Otomatis dibuat dari Booking Service #' . $bookingService->id,
            ]);
        }

        $bookingService->loadMissing(['customer', 'jenisService', 'kendaraan']);
        if ($bookingService->customer) {
            \App\Models\UserNotification::notifyCustomer($bookingService->customer, [
                'category' => 'service',
                'title'    => 'Update Status Service Clinic',
                'message'  => ($bookingService->jenisService->name ?? 'Service Clinic') . " ({$bookingService->vehicle_display_name}) kini berstatus {$validated['status']}.",
                'url'      => route('customer.profile') . '#service',
            ]);
        }

        return redirect()->route('admin.booking-service.index')->with('success', 'Status Booking Service berhasil diperbarui!');
    }

    public function destroy(BookingService $bookingService)
    {
        $bookingService->delete();
        return redirect()->route('admin.booking-service.index')->with('success', 'Data Booking Service berhasil dihapus!');
    }
}
