<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookingService;
use App\Models\Brand;
use App\Models\Customer;
use App\Models\JenisService;
use App\Models\Kendaraan;
use App\Models\ReservasiTestDrive;
use App\Models\Sales;
use App\Models\Sparepart;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $adminRole = Auth::guard('web')->user()?->admin_role ?? 'superadmin';
        $year = date('Y');

        $txPendingStatuses = [
            'Menunggu Verifikasi Admin', 'Menunggu Verifikasi', 'Pending',
            'pending', 'menunggu', 'menunggu verifikasi', 'menunggu verifikasi admin',
        ];
        $activeServiceStatuses = [
            'Pending', 'Menunggu', 'Menunggu Konfirmasi', 'Dikonfirmasi', 'Diproses',
            'pending', 'menunggu', 'dikonfirmasi', 'diproses', 'proses', 'in_progress',
        ];

        $totalKendaraan = Kendaraan::count();
        $readyStock = Kendaraan::where(function ($q) {
            $q->where('status', 'LIKE', '%Ready%')
              ->orWhere('status', 'LIKE', '%Available%');
        })->count();
        $allocationCbu = Kendaraan::where(function ($q) {
            $q->where('status', 'LIKE', '%Allocation%')
              ->orWhere('status', 'LIKE', '%Koleksi%');
        })->count();

        $totalBrands = Schema::hasTable('brands')
            ? Brand::count()
            : Kendaraan::whereNotNull('brand')->distinct('brand')->count('brand');

        $kpi = [
            'total_kendaraan'      => $totalKendaraan,
            'total_asset_value'    => Kendaraan::sum('price') ?? 0,
            'ready_stock'          => $readyStock,
            'allocation_cbu'       => $allocationCbu,
            'total_brands'         => $totalBrands,
            'total_sparepart'      => Sparepart::count(),
            'low_stock_sparepart'  => Sparepart::where('stock', '<=', 5)->count(),
            'total_paket_service'  => JenisService::count(),
            'total_booking'        => BookingService::count(),
            'active_booking'       => BookingService::whereIn('status', $activeServiceStatuses)->count(),
            'total_test_drive'     => ReservasiTestDrive::count(),
            'pending_test_drive'   => ReservasiTestDrive::whereIn('status', ['Pending', 'Menunggu', 'Menunggu Konfirmasi', 'pending', 'menunggu'])->count(),
            'completed_test_drive' => ReservasiTestDrive::whereIn('status', ['Selesai', 'Completed', 'Approved', 'Disetujui', 'Dikonfirmasi', 'selesai', 'completed', 'approved'])->count(),
            'total_customer'       => Customer::count(),
            'vip_customer'         => Customer::whereRaw('LOWER(membership_tier) = ?', ['vip'])->count(),
            'active_sales'         => Schema::hasTable('sales') ? Sales::where('is_active', true)->count() : 0,
            'total_transaksi'      => Transaksi::count(),
            'pending_transaksi'    => Transaksi::whereIn('status', $txPendingStatuses)->count(),
            'total_pendapatan'     => Transaksi::where('status', 'Lunas')->sum('total_amount'),
        ];

        $brandDistribution = Kendaraan::select('brand', DB::raw('count(*) as total'))
            ->groupBy('brand')
            ->orderByDesc('total')
            ->get();

        $categoryDistribution = Kendaraan::with('kategori')
            ->select('kategori_kendaraan_id', DB::raw('count(*) as total'))
            ->groupBy('kategori_kendaraan_id')
            ->get()
            ->map(fn ($item) => [
                'name'  => $item->kategori->name ?? 'Other',
                'total' => $item->total,
            ]);

        $featuredCars = Kendaraan::with('kategori')->orderBy('sort_order', 'asc')->orderBy('id', 'desc')->take(6)->get();
        $recent_transaksi = Transaksi::with(['customer', 'kendaraan'])->latest()->take(6)->get();
        $recent_test_drives = ReservasiTestDrive::with(['customer', 'kendaraan'])->latest()->take(6)->get();
        $recent_bookings = BookingService::with(['customer', 'kendaraan', 'jenisService'])->latest()->take(6)->get();
        $recent_spareparts = Sparepart::with('kategori')->latest()->take(6)->get();

        $monthlySales = [];
        $monthlyVisits = [];
        $monthlyCarSales = [];
        $monthlyPartsServiceSales = [];
        $monthlySparepartSalesJuta = [];
        $monthlyServiceSalesJuta = [];
        $ownerRevenue = [
            'total_revenue'     => 0,
            'total_paid_count'  => 0,
            'car_revenue'       => 0,
            'car_count'         => 0,
            'sparepart_revenue' => 0,
            'sparepart_count'   => 0,
            'service_revenue'   => 0,
            'service_count'     => 0,
        ];
        $recent_paid_transaksi = collect();

        if ($adminRole === 'owner') {
            $paidTxs = Transaksi::with(['customer', 'kendaraan', 'bookingService.jenisService', 'details.sparepart'])
                ->where('status', 'Lunas')
                ->latest()
                ->get();

            $classifyTx = function (Transaksi $tx): string {
                $inv = (string) ($tx->invoice_number ?? '');
                $notesLower = strtolower((string) ($tx->notes ?? ''));
                if ($tx->isCarTransaction()) {
                    return 'car';
                }
                if (str_starts_with($inv, 'INV-SP-') || ($tx->relationLoaded('details') && $tx->details->whereNotNull('sparepart_id')->isNotEmpty())) {
                    return 'sparepart';
                }
                if (!is_null($tx->booking_service_id) || str_starts_with($inv, 'INV-SRV-') || str_contains($notesLower, 'servis') || str_contains($notesLower, 'service')) {
                    return 'service';
                }
                return 'other';
            };

            $carMonthTotals = array_fill(1, 12, 0.0);
            $spMonthTotals = array_fill(1, 12, 0.0);
            $srvMonthTotals = array_fill(1, 12, 0.0);
            $allMonthTotals = array_fill(1, 12, 0.0);

            foreach ($paidTxs as $tx) {
                $amt = (float) ($tx->total_amount ?? 0);
                $cat = $classifyTx($tx);
                $tx->revenue_category = $cat;

                $ownerRevenue['total_revenue'] += $amt;
                $ownerRevenue['total_paid_count']++;

                if ($cat === 'car') {
                    $ownerRevenue['car_revenue'] += $amt;
                    $ownerRevenue['car_count']++;
                } elseif ($cat === 'sparepart') {
                    $ownerRevenue['sparepart_revenue'] += $amt;
                    $ownerRevenue['sparepart_count']++;
                } elseif ($cat === 'service') {
                    $ownerRevenue['service_revenue'] += $amt;
                    $ownerRevenue['service_count']++;
                }

                if ($tx->created_at && (string) $tx->created_at->format('Y') === (string) $year) {
                    $m = (int) $tx->created_at->format('n');
                    $allMonthTotals[$m] += $amt;
                    if ($cat === 'car') {
                        $carMonthTotals[$m] += $amt;
                    } elseif ($cat === 'sparepart') {
                        $spMonthTotals[$m] += $amt;
                    } elseif ($cat === 'service') {
                        $srvMonthTotals[$m] += $amt;
                    }
                }
            }

            for ($m = 1; $m <= 12; $m++) {
                $monthlySales[] = round($allMonthTotals[$m] / 1000000000, 3);
                $monthlyCarSales[] = round($carMonthTotals[$m] / 1000000000, 3);
                $monthlyPartsServiceSales[] = round(($spMonthTotals[$m] + $srvMonthTotals[$m]) / 1000000000, 3);
                $monthlySparepartSalesJuta[] = round($spMonthTotals[$m] / 1000000, 2);
                $monthlyServiceSalesJuta[] = round($srvMonthTotals[$m] / 1000000, 2);
            }

            $recent_paid_transaksi = $paidTxs->values();
        } elseif (in_array($adminRole, ['superadmin', 'administrasi'], true)) {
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
        }

        return view('admin.dashboard', compact(
            'adminRole',
            'kpi',
            'ownerRevenue',
            'brandDistribution',
            'categoryDistribution',
            'featuredCars',
            'recent_transaksi',
            'recent_paid_transaksi',
            'recent_test_drives',
            'recent_bookings',
            'recent_spareparts',
            'monthlySales',
            'monthlyCarSales',
            'monthlyPartsServiceSales',
            'monthlySparepartSalesJuta',
            'monthlyServiceSalesJuta',
            'monthlyVisits'
        ));
    }
}
