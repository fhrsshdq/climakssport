<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kendaraan;
use App\Models\Sparepart;
use App\Models\Customer;
use App\Models\Transaksi;
use App\Models\ReservasiTestDrive;
use App\Models\BookingService;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKendaraan = Kendaraan::count();
        $totalAssetValue = Kendaraan::sum('price') ?? 0;
        
        $kpi = [
            'total_kendaraan' => $totalKendaraan,
            'total_asset_value' => $totalAssetValue,
            'total_sparepart' => Sparepart::count(),
            'total_customer' => Customer::count(),
            'total_transaksi' => Transaksi::count(),
            'total_test_drive' => ReservasiTestDrive::count(),
            'total_booking' => BookingService::count(),
            'total_pendapatan' => Transaksi::where('status', 'Lunas')->sum('total_amount'),
            'ready_stock' => Kendaraan::where('status', 'LIKE', '%Ready%')->count(),
            'allocation_cbu' => Kendaraan::where(function($q) {
                $q->where('status', 'LIKE', '%Allocation%')
                  ->orWhere('status', 'LIKE', '%Koleksi%');
            })->count(),
        ];
        
        // Brand Distribution
        $brandDistribution = Kendaraan::select('brand', DB::raw('count(*) as total'))
            ->groupBy('brand')
            ->orderByDesc('total')
            ->get();

        // Category Distribution
        $categoryDistribution = Kendaraan::with('kategori')
            ->select('kategori_kendaraan_id', DB::raw('count(*) as total'))
            ->groupBy('kategori_kendaraan_id')
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->kategori->name ?? 'Other',
                    'total' => $item->total,
                ];
            });

        // Featured Supercars Showcase (4 unit terbaru)
        $featuredCars = Kendaraan::latest()->take(4)->get();

        $recent_transaksi = Transaksi::with('customer')->latest()->take(5)->get();
        $recent_test_drives = ReservasiTestDrive::with(['customer', 'kendaraan'])->latest()->take(5)->get();

        // Real Monthly Chart Data (12 bulan tahun berjalan)
        $year = date('Y');
        $monthlySales = [];
        $monthlyVisits = [];
        for ($m = 1; $m <= 12; $m++) {
            $sum = Transaksi::where('status', 'Lunas')
                ->whereYear('created_at', $year)
                ->whereMonth('created_at', $m)
                ->sum('total_amount');
            $monthlySales[] = round($sum / 1000000000, 2);

            $visits = BookingService::whereYear('created_at', $year)->whereMonth('created_at', $m)->count()
                + ReservasiTestDrive::whereYear('created_at', $year)->whereMonth('created_at', $m)->count();
            $monthlyVisits[] = $visits;
        }
        $recent_bookings = BookingService::with(['customer', 'kendaraan'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'kpi', 
            'brandDistribution', 
            'categoryDistribution', 
            'featuredCars',
            'recent_transaksi', 
            'recent_test_drives', 
            'recent_bookings',
            'monthlySales',
            'monthlyVisits'
        ));
    }
}
