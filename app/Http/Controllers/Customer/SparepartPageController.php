<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\DetailTransaksi;
use App\Models\KategoriSparepart;
use App\Models\Sparepart;
use App\Models\Transaksi;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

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

    public function show(int $id)
    {
        $sparepart = Sparepart::with('kategori')->findOrFail($id);

        $specs = [
            ['label' => 'Kategori', 'value' => strtoupper($sparepart->kategori->name ?? 'SPAREPART')],
            ['label' => 'Kode SKU', 'value' => $sparepart->sku ?: '-'],
            ['label' => 'Ketersediaan Stok', 'value' => ((int) ($sparepart->stock ?? 0)) > 0 ? ($sparepart->stock . ' pcs (Ready)') : 'Stok Habis'],
        ];

        // Deteksi otomatis ukuran ban (misal 245/45R19 atau 245/25/19) bila ada di nama/deskripsi
        $haystack = ($sparepart->name ?? '') . ' ' . ($sparepart->description ?? '');
        if (preg_match('/\b(\d{3})\s*\/\s*(\d{2})\s*[Rr\/-]?\s*(\d{2})\b/', $haystack, $m)) {
            $specs[] = ['label' => 'Ukuran', 'value' => "{$m[1]}/{$m[2]} R{$m[3]}"];
            $specs[] = ['label' => 'Lebar (mm)', 'value' => $m[1]];
            $specs[] = ['label' => 'Rasio', 'value' => $m[2]];
            $specs[] = ['label' => 'Pelek (inci)', 'value' => $m[3]];
        }

        $specs[] = ['label' => 'Pemenuhan', 'value' => 'Pasang di Bengkel CLIMAX SPORT / Kirim ke Alamat'];
        $specs[] = ['label' => 'Jaminan', 'value' => '100% Original OEM / Resmi CLIMAX SPORT'];

        $relatedSpareparts = Sparepart::with('kategori')
            ->where('id', '!=', $sparepart->id)
            ->when($sparepart->kategori_sparepart_id, fn ($q) => $q->where('kategori_sparepart_id', $sparepart->kategori_sparepart_id))
            ->latest()
            ->take(4)
            ->get();

        return view('customer.sparepart.show', compact('sparepart', 'specs', 'relatedSpareparts'));
    }

    public function buy(Request $request)
    {
        $customer = auth('customer')->user();
        if (!$customer) {
            return redirect()->route('login', ['redirect' => url()->previous()]);
        }

        $validated = $request->validate([
            'sparepart_id'       => 'required|exists:spareparts,id',
            'qty'                => 'required|integer|min:1',
            'fulfillment_method' => 'required|in:workshop_install,delivery',
            'schedule_date'      => 'nullable|required_if:fulfillment_method,workshop_install|date|after_or_equal:today',
            'shipping_address'   => 'nullable|required_if:fulfillment_method,delivery|string|max:500',
            'vehicle_info'       => 'nullable|string|max:120',
            'police_number'      => 'nullable|string|max:25',
            'notes'              => 'nullable|string|max:500',
            'payment_method'     => 'required|string|max:100',
            'payment_proof'      => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:10240',
        ], [
            'fulfillment_method.required' => 'Pilih metode pengambilan atau pemasangan sparepart.',
            'schedule_date.required_if'   => 'Pilih tanggal kedatangan untuk pemasangan di bengkel.',
            'shipping_address.required_if'=> 'Masukkan alamat pengiriman lengkap.',
            'payment_method.required'     => 'Pilih metode pembayaran terlebih dahulu.',
            'payment_proof.required'      => 'Unggah bukti pembayaran (JPG/PNG/WebP/PDF) terlebih dahulu.',
            'payment_proof.mimes'         => 'Format bukti pembayaran harus berupa JPG, PNG, WebP, atau PDF.',
            'payment_proof.max'           => 'Ukuran file bukti pembayaran maksimal 10 MB.',
        ]);

        $paymentProofPath = $request->file('payment_proof')->store('payment_proofs', 'public');

        try {
            $invoiceNumber = DB::transaction(function () use ($validated, $customer, $paymentProofPath) {
                $sparepart = Sparepart::with('kategori')->lockForUpdate()->findOrFail($validated['sparepart_id']);
                $availableStock = (int) ($sparepart->stock ?? 0);
                $qty = (int) $validated['qty'];

                if ($availableStock < $qty) {
                    throw new \RuntimeException("Stok {$sparepart->name} tidak mencukupi (tersisa {$availableStock} unit).");
                }

                $unitPrice = (float) ($sparepart->price ?? 0);
                $totalAmount = $unitPrice * $qty;
                $invoiceNumber = 'INV-SP-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

                $categoryLabel = strtoupper($sparepart->kategori->name ?? 'SPAREPART');
                $fulfillmentText = $validated['fulfillment_method'] === 'workshop_install'
                    ? 'Pasang di Bengkel CLIMAX SPORT (Jadwal: ' . \Carbon\Carbon::parse($validated['schedule_date'])->translatedFormat('d M Y') . ')'
                    : 'Kirim ke Alamat: ' . trim($validated['shipping_address']);

                $summaryParts = [
                    "Pembelian {$qty}x {$sparepart->name} [{$categoryLabel}] (SKU: " . ($sparepart->sku ?: '-') . ')',
                    'Pemenuhan: ' . $fulfillmentText,
                ];

                if (!empty($validated['vehicle_info']) || !empty($validated['police_number'])) {
                    $veh = trim(($validated['vehicle_info'] ?? '') . (!empty($validated['police_number']) ? ' (' . strtoupper(trim($validated['police_number'])) . ')' : ''));
                    if ($veh !== '') {
                        $summaryParts[] = 'Kendaraan: ' . $veh;
                    }
                }

                if (!empty($validated['notes'])) {
                    $summaryParts[] = 'Catatan: ' . trim($validated['notes']);
                }

                $transaksi = Transaksi::create([
                    'invoice_number' => $invoiceNumber,
                    'customer_id'    => $customer->id,
                    'total_amount'   => $totalAmount,
                    'payment_method' => $validated['payment_method'],
                    'payment_proof'  => $paymentProofPath,
                    'status'         => 'Menunggu Verifikasi Admin',
                    'notes'          => implode(' | ', $summaryParts),
                ]);

                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'sparepart_id' => $sparepart->id,
                    'item_name'    => $sparepart->name,
                    'quantity'     => $qty,
                    'unit_price'   => $unitPrice,
                    'subtotal'     => $totalAmount,
                ]);

                $sparepart->decrement('stock', $qty);

                UserNotification::notifyCustomer($customer, [
                    'category' => 'transaction',
                    'title'    => 'Pesanan Sparepart Diajukan',
                    'message'  => "{$qty}x {$sparepart->name} — Invoice #{$invoiceNumber} (Rp " . number_format($totalAmount, 0, ',', '.') . ') sedang Menunggu Verifikasi Admin.',
                    'url'      => route('sparepart.invoice', $invoiceNumber),
                ]);

                return $invoiceNumber;
            });
        } catch (\RuntimeException $e) {
            if (Storage::disk('public')->exists($paymentProofPath)) {
                Storage::disk('public')->delete($paymentProofPath);
            }
            return redirect()->back()->withErrors(['qty' => $e->getMessage()])->withInput();
        }

        return redirect()
            ->route('sparepart.invoice', $invoiceNumber)
            ->with('success', 'Bukti pembayaran berhasil dikirim & invoice digital sparepart terbit! Status saat ini Menunggu Verifikasi Admin.');
    }

    public function uploadProof(Request $request, string $invoice_number)
    {
        $customer = auth('customer')->user();
        if (!$customer) {
            return redirect()->route('login');
        }

        $transaksi = Transaksi::where('invoice_number', $invoice_number)
            ->where('customer_id', $customer->id)
            ->firstOrFail();

        if (in_array($transaksi->status, ['Lunas', 'Dibatalkan'], true)) {
            return redirect()->route('sparepart.invoice', $invoice_number)
                ->withErrors(['payment_proof' => 'Transaksi ini tidak dapat diubah lagi.']);
        }

        $request->validate([
            'payment_proof' => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:10240',
        ], [
            'payment_proof.required' => 'Pilih file bukti pembayaran terlebih dahulu.',
            'payment_proof.mimes'    => 'Format bukti pembayaran harus berupa JPG, PNG, WebP, atau PDF.',
            'payment_proof.max'      => 'Ukuran file maksimal 10 MB.',
        ]);

        if ($transaksi->payment_proof && Storage::disk('public')->exists($transaksi->payment_proof)) {
            Storage::disk('public')->delete($transaksi->payment_proof);
        }

        $path = $request->file('payment_proof')->store('payment_proofs', 'public');
        $transaksi->update([
            'payment_proof' => $path,
            'status'        => 'Menunggu Verifikasi Admin',
        ]);

        UserNotification::notifyCustomer($customer, [
            'category' => 'transaction',
            'title'    => 'Bukti Pembayaran Sparepart Diperbarui',
            'message'  => "Bukti transfer untuk Invoice #{$invoice_number} berhasil dikirim dan sedang Menunggu Verifikasi Admin.",
            'url'      => route('sparepart.invoice', $invoice_number),
        ]);

        return redirect()->route('sparepart.invoice', $invoice_number)
            ->with('success', 'Bukti pembayaran berhasil diunggah! Status transaksi kini Menunggu Verifikasi Admin.');
    }

    public function invoice($invoice_number)
    {
        $transaksi = Transaksi::with(['customer', 'details.sparepart.kategori'])
            ->where('invoice_number', $invoice_number)
            ->firstOrFail();

        return view('customer.sparepart.invoice', compact('transaksi'));
    }
}
