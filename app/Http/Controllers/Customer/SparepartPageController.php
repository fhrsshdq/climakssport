<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\KategoriSparepart;
use App\Models\Sparepart;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class SparepartPageController extends Controller
{
    /**
     * Tampilkan katalog suku cadang dan aksesori resmi supercar.
     */
    public function index(Request $request)
    {
        $categories = KategoriSparepart::withCount('spareparts')->get();

        $query = Sparepart::with('kategori');

        // Filter by Category
        if ($request->filled('category')) {
            $catId = $request->category;
            $query->where('kategori_sparepart_id', $catId);
        }

        // Search query
        if ($request->filled('q')) {
            $search = trim($request->q);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sort = $request->get('sort', 'latest');
        if ($sort === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('price', 'desc');
        } elseif ($sort === 'name') {
            $query->orderBy('name', 'asc');
        } else {
            $query->latest();
        }

        $spareparts = $query->paginate(12)->withQueryString();

        return view('customer.sparepart.index', compact('categories', 'spareparts'));
    }

    public function search(Request $request)
    {
        $category = strtolower($request->query('category', 'ban'));
        $categoryMap = [
            'ban'   => ['title' => 'Ban',   'keywords' => ['ban', 'tire', 'michelin', 'pirelli', 'bridgestone', 'dunlop', 'hankook']],
            'oli'   => ['title' => 'Oli',   'keywords' => ['oli', 'pelumas', 'oil', 'motul', 'shell', 'mobil', 'kixx', 'castrol']],
            'shock' => ['title' => 'Shock', 'keywords' => ['shock', 'suspensi', 'damper', 'coilover', 'ohlins', 'bilstein']],
            'rem'   => ['title' => 'Rem',   'keywords' => ['rem', 'brake', 'brembo', 'kampas', 'disc', 'caliper']],
            'aki'   => ['title' => 'Aki',   'keywords' => ['aki', 'battery', 'baterai', 'bosch', 'varta', 'amp']],
        ];
        $catInfo = $categoryMap[$category] ?? $categoryMap['ban'];

        $query = Sparepart::with('kategori')->where(function ($q) use ($catInfo) {
            foreach ($catInfo['keywords'] as $kw) {
                $q->orWhere('name', 'like', "%{$kw}%")
                  ->orWhere('description', 'like', "%{$kw}%")
                  ->orWhereHas('kategori', fn($kq) => $kq->where('name', 'like', "%{$kw}%"));
            }
        });

        // Filter spesifikasi / pencarian teks
        if ($request->filled('q')) {
            $search = preg_replace('/\/R(\d+)/i', '/$1', trim($request->q));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        // Filter harga
        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float) preg_replace('/\D/', '', $request->min_price));
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float) preg_replace('/\D/', '', $request->max_price));
        }

        // Filter merek
        if ($request->filled('brands') && is_array($request->brands)) {
            $brands = array_filter($request->brands);
            if (!empty($brands)) {
                $query->where(function ($q) use ($brands) {
                    foreach ($brands as $b) {
                        $q->orWhere('name', 'like', "%{$b}%");
                    }
                });
            }
        }

        // Sorting
        $sort = $request->get('sort', 'latest');
        if ($sort === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->latest();
        }

        $spareparts = $query->paginate(12)->withQueryString();

        // Kumpulkan merek yang tersedia untuk filter sidebar
        $brandDefaults = [
            'ban'   => ['MICHELIN', 'PIRELLI', 'BRIDGESTONE', 'DUNLOP', 'HANKOOK'],
            'oli'   => ['SHELL', 'MOTUL', 'KIXX', 'MOBIL 1', 'CASTROL'],
            'shock' => ['OHLINS', 'BILSTEIN', 'KW SUSPENSION'],
            'rem'   => ['BREMBO', 'AP RACING', 'PAGID'],
            'aki'   => ['BOSCH', 'VARTA', 'AMARON'],
        ];
        $availableBrands = $brandDefaults[$category] ?? $brandDefaults['ban'];

        // Label pencarian saat ini
        $searchSummary = $request->query('summary') ?: ($catInfo['title'] . ($request->filled('q') ? ' ' . $request->q : ''));

        return view('customer.sparepart.search', compact(
            'category',
            'catInfo',
            'spareparts',
            'availableBrands',
            'searchSummary',
            'sort'
        ));
    }

    public function buy(Request $request)
    {
        $customer = auth('customer')->user();
        if (!$customer) {
            return redirect()->route('login', ['redirect' => url()->previous()]);
        }

        $validated = $request->validate([
            'sparepart_id'   => 'required|exists:spareparts,id',
            'qty'            => 'required|integer|min:1',
            'customer_name'  => 'nullable|string|max:120',
            'customer_phone' => 'nullable|string|max:30',
            'customer_email' => 'nullable|email|max:120',
            'payment_method' => 'required|string|max:60',
        ]);

        $sparepart = Sparepart::findOrFail($validated['sparepart_id']);
        $qty = min((int) $validated['qty'], max(1, (int) $sparepart->stock));

        $invoiceNumber = 'INV-SP-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
        $totalAmount = ($sparepart->price ?? 0) * $qty;

        Transaksi::create([
            'invoice_number' => $invoiceNumber,
            'customer_id'    => $customer->id,
            'total_amount'   => $totalAmount,
            'payment_method' => $validated['payment_method'],
            'status'         => 'Pending',
            'notes'          => "Pembelian {$qty}x {$sparepart->name} (SKU: {$sparepart->sku})",
        ]);

        if ($sparepart->stock >= $qty) {
            $sparepart->decrement('stock', $qty);
        }

        return redirect()->route('sparepart.invoice', $invoiceNumber);
    }

    public function invoice($invoice_number)
    {
        $transaksi = Transaksi::with('customer')->where('invoice_number', $invoice_number)->firstOrFail();
        return view('customer.sparepart.invoice', compact('transaksi'));
    }
}
