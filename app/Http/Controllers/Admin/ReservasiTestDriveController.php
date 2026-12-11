<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReservasiTestDrive;
use App\Models\Sales;
use Illuminate\Http\Request;

class ReservasiTestDriveController extends Controller
{
    public function index(Request $request)
    {
        $query = ReservasiTestDrive::with(['customer', 'kendaraan', 'sales']);

        $statusFilter = $request->query('status');
        if ($statusFilter && $statusFilter !== 'all') {
            if ($statusFilter === 'pending') {
                $query->whereIn('status', ['Pending', 'Menunggu']);
            } elseif ($statusFilter === 'approved') {
                $query->whereIn('status', ['Approved', 'Dijadwalkan', 'Dikonfirmasi']);
            } elseif ($statusFilter === 'selesai') {
                $query->where('status', 'Selesai');
            } elseif ($statusFilter === 'dibatalkan') {
                $query->where('status', 'Dibatalkan');
            }
        }

        if ($request->filled('search')) {
            $s = trim($request->query('search'));
            $query->where(function ($q) use ($s) {
                $q->where('notes', 'LIKE', "%{$s}%")
                  ->orWhereHas('customer', function ($cq) use ($s) {
                      $cq->where('name', 'LIKE', "%{$s}%")
                         ->orWhere('phone', 'LIKE', "%{$s}%")
                         ->orWhere('email', 'LIKE', "%{$s}%");
                  })
                  ->orWhereHas('kendaraan', function ($kq) use ($s) {
                      $kq->where('name', 'LIKE', "%{$s}%")
                         ->orWhere('brand', 'LIKE', "%{$s}%");
                  });
            });
        }

        $testDrives = $query->latest()->paginate(10)->withQueryString();
        $salesList = Sales::where('is_active', true)->orderBy('name')->get();

        $stats = [
            'total'      => ReservasiTestDrive::count(),
            'pending'    => ReservasiTestDrive::whereIn('status', ['Pending', 'Menunggu'])->count(),
            'approved'   => ReservasiTestDrive::whereIn('status', ['Approved', 'Dijadwalkan', 'Dikonfirmasi'])->count(),
            'selesai'    => ReservasiTestDrive::where('status', 'Selesai')->count(),
            'dibatalkan' => ReservasiTestDrive::where('status', 'Dibatalkan')->count(),
        ];

        return view('admin.test_drive.index', compact('testDrives', 'salesList', 'stats', 'statusFilter'));
    }

    public function updateStatus(Request $request, ReservasiTestDrive $reservasiTestDrive)
    {
        $validated = $request->validate([
            'status'   => 'required|in:Pending,Menunggu,Approved,Dijadwalkan,Dikonfirmasi,Selesai,Dibatalkan',
            'sales_id' => 'nullable|exists:sales,id',
            'notes'    => 'nullable|string|max:1000',
        ]);

        // Jangan timpa sales_id / notes jika tidak dikirim dari quick-status dropdown
        $payload = ['status' => $validated['status']];
        if ($request->has('sales_id')) {
            $payload['sales_id'] = $validated['sales_id'];
        }
        if ($request->has('notes')) {
            $payload['notes'] = $validated['notes'];
        }

        $reservasiTestDrive->update($payload);

        $reservasiTestDrive->loadMissing(['customer', 'kendaraan']);
        if ($reservasiTestDrive->customer) {
            $carTitle = $reservasiTestDrive->kendaraan
                ? \App\Models\Transaksi::formatVehicleName($reservasiTestDrive->kendaraan)
                : 'Supercar Unit';
            \App\Models\UserNotification::notifyCustomer($reservasiTestDrive->customer, [
                'category' => 'test_drive',
                'title'    => 'Update Jadwal Test Drive / Viewing',
                'message'  => "Jadwal {$carTitle} pada " . \Carbon\Carbon::parse($reservasiTestDrive->schedule_date)->translatedFormat('d M Y') . " kini berstatus {$validated['status']}.",
                'url'      => route('customer.profile') . '#testdrive',
            ]);
        }

        return redirect()->back()->with('success', 'Status pengajuan VIP Test Drive berhasil diperbarui menjadi "' . $validated['status'] . '"!');
    }

    public function destroy(ReservasiTestDrive $reservasiTestDrive)
    {
        $reservasiTestDrive->delete();
        return redirect()->route('admin.test-drive.index')->with('success', 'Data pengajuan VIP Test Drive berhasil dihapus!');
    }
}
