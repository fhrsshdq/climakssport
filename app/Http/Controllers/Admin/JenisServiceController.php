<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookingService;
use App\Models\JenisService;
use App\Models\Sparepart;
use Illuminate\Http\Request;

class JenisServiceController extends Controller
{
    public function index(Request $request)
    {
        $query = JenisService::query()->with('spareparts');

        // Filter Pencarian (Nama, Kategori, Deskripsi, Parts)
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function($q) use ($s) {
                $q->where('name', 'LIKE', "%{$s}%")
                  ->orWhere('category', 'LIKE', "%{$s}%")
                  ->orWhere('description', 'LIKE', "%{$s}%")
                  ->orWhere('parts_replaced', 'LIKE', "%{$s}%")
                  ->orWhere('inspection_points', 'LIKE', "%{$s}%")
                  ->orWhereHas('spareparts', function($sq) use ($s) {
                      $sq->where('name', 'LIKE', "%{$s}%")
                         ->orWhere('sku', 'LIKE', "%{$s}%");
                  });
            });
        }

        // Filter Kategori
        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        $jenisServices = $query->latest()->paginate(12)->withQueryString();

        // KPI Ringkasan Servis
        $stats = [
            'total_services'    => JenisService::count(),
            'active_services'   => JenisService::where('is_active', true)->count(),
            'avg_cost'          => (int) (JenisService::whereNotNull('estimated_cost')->avg('estimated_cost') ?? 0),
            'total_categories'  => JenisService::whereNotNull('category')->distinct()->count('category'),
        ];

        // Daftar kategori unik untuk filter dropdown
        $categoriesList = JenisService::whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->filter();

        // Mode tampilan: default 'grid', bisa 'table'
        $viewMode = $request->get('view', 'grid');

        // Kontrol Kuota Slot Jadwal Service
        $selectedDate = $request->query('date', date('Y-m-d'));
        $quotasPath = storage_path('app/service_slot_quotas.json');
        $defaultQuotas = ['09:00' => 3, '11:00' => 3, '14:00' => 3, '16:00' => 3];
        $slotQuotas = file_exists($quotasPath)
            ? array_merge($defaultQuotas, json_decode(file_get_contents($quotasPath), true) ?? [])
            : $defaultQuotas;

        $bookedCounts = BookingService::whereDate('schedule_date', $selectedDate)
            ->where('status', '!=', 'Dibatalkan')
            ->selectRaw('schedule_time, COUNT(*) as total')
            ->groupBy('schedule_time')
            ->pluck('total', 'schedule_time');

        $slotControls = collect(['09:00', '11:00', '14:00', '16:00'])->map(function ($time) use ($slotQuotas, $bookedCounts) {
            $quota = (int) ($slotQuotas[$time] ?? 3);
            $used = (int) ($bookedCounts[$time] ?? 0);
            return [
                'time'  => $time,
                'label' => "{$time} WIB",
                'quota' => $quota,
                'used'  => $used,
                'left'  => max(0, $quota - $used),
            ];
        });

        return view('admin.jenis_service.index', compact('jenisServices', 'stats', 'categoriesList', 'viewMode', 'selectedDate', 'slotControls'));
    }

    public function updateSlotQuotas(Request $request)
    {
        $validated = $request->validate([
            'quotas'       => 'required|array',
            'quotas.09:00' => 'required|integer|min:0|max:50',
            'quotas.11:00' => 'required|integer|min:0|max:50',
            'quotas.14:00' => 'required|integer|min:0|max:50',
            'quotas.16:00' => 'required|integer|min:0|max:50',
        ]);

        $quotas = array_map('intval', $validated['quotas']);
        file_put_contents(storage_path('app/service_slot_quotas.json'), json_encode($quotas, JSON_PRETTY_PRINT));

        return redirect()->route('admin.jenis-service.index', ['date' => $request->input('date', date('Y-m-d'))])
            ->with('success', 'Kuota slot jadwal service berhasil diperbarui!');
    }

    public function create()
    {
        $categoriesList = JenisService::whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->filter();

        // Ambil semua sparepart dari inventaris agar bisa dipilih
        $allSpareparts = Sparepart::with('kategori')
            ->orderBy('name')
            ->get();

        return view('admin.jenis_service.create', compact('categoriesList', 'allSpareparts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                  => 'required|string|max:255|unique:jenis_services,name',
            'category'              => 'nullable|string|max:100',
            'description'           => 'nullable|string',
            'inspection_points'     => 'nullable|string',
            'advantages'            => 'nullable|string',
            'estimated_cost'        => 'nullable|numeric|min:0',
            'estimated_duration'    => 'nullable|string|max:100',
            'warranty'              => 'nullable|string|max:150',
            'icon'                  => 'nullable|string|max:50',
            'spareparts'            => 'nullable|array',
            'spareparts.*'          => 'integer|exists:spareparts,id',
            'sparepart_quantities'  => 'nullable|array',
            'sparepart_notes'       => 'nullable|array',
            'parts_replaced'        => 'nullable|string',
        ]);

        $validated['is_active'] = $request->has('is_active');

        // Otomatis tentukan icon jika kosong
        if (empty($validated['icon'])) {
            $c = strtolower(($validated['category'] ?? '') . ' ' . $validated['name']);
            $validated['icon'] = match(true) {
                str_contains($c, 'diagnostic') || str_contains($c, 'komputer') || str_contains($c, 'ecu') => 'bi-cpu',
                str_contains($c, 'brake') || str_contains($c, 'rem') || str_contains($c, 'ceramic') => 'bi-disc',
                str_contains($c, 'transmission') || str_contains($c, 'transmisi') || str_contains($c, 'pdk') || str_contains($c, 'gear') => 'bi-gear-wide-connected',
                str_contains($c, 'cooling') || str_contains($c, 'pendingin') || str_contains($c, 'radiator') || str_contains($c, 'ac') => 'bi-wind',
                str_contains($c, 'paint') || str_contains($c, 'detailing') || str_contains($c, 'coating') || str_contains($c, 'ppf') => 'bi-shield-check',
                str_contains($c, 'oli') || str_contains($c, 'pelumas') || str_contains($c, 'fluida') => 'bi-droplet-half',
                default => 'bi-wrench-adjustable',
            };
        }

        $service = JenisService::create($validated);

        // Sinkronkan spareparts inventaris yang dipilih
        $this->syncSpareparts($service, $request);

        return redirect()->route('admin.jenis-service.index')->with('success', 'Paket Jenis Service berhasil ditambahkan!');
    }

    public function edit(JenisService $jenisService)
    {
        $jenisService->load('spareparts');

        $categoriesList = JenisService::whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->filter();

        // Ambil semua sparepart inventaris
        $allSpareparts = Sparepart::with('kategori')
            ->orderBy('name')
            ->get();

        return view('admin.jenis_service.edit', compact('jenisService', 'categoriesList', 'allSpareparts'));
    }

    public function update(Request $request, JenisService $jenisService)
    {
        $validated = $request->validate([
            'name'                  => 'required|string|max:255|unique:jenis_services,name,' . $jenisService->id,
            'category'              => 'nullable|string|max:100',
            'description'           => 'nullable|string',
            'inspection_points'     => 'nullable|string',
            'advantages'            => 'nullable|string',
            'estimated_cost'        => 'nullable|numeric|min:0',
            'estimated_duration'    => 'nullable|string|max:100',
            'warranty'              => 'nullable|string|max:150',
            'icon'                  => 'nullable|string|max:50',
            'spareparts'            => 'nullable|array',
            'spareparts.*'          => 'integer|exists:spareparts,id',
            'sparepart_quantities'  => 'nullable|array',
            'sparepart_notes'       => 'nullable|array',
            'parts_replaced'        => 'nullable|string',
        ]);

        $validated['is_active'] = $request->has('is_active');

        // Otomatis tentukan icon jika kosong
        if (empty($validated['icon'])) {
            $c = strtolower(($validated['category'] ?? '') . ' ' . $validated['name']);
            $validated['icon'] = match(true) {
                str_contains($c, 'diagnostic') || str_contains($c, 'komputer') || str_contains($c, 'ecu') => 'bi-cpu',
                str_contains($c, 'brake') || str_contains($c, 'rem') || str_contains($c, 'ceramic') => 'bi-disc',
                str_contains($c, 'transmission') || str_contains($c, 'transmisi') || str_contains($c, 'pdk') || str_contains($c, 'gear') => 'bi-gear-wide-connected',
                str_contains($c, 'cooling') || str_contains($c, 'pendingin') || str_contains($c, 'radiator') || str_contains($c, 'ac') => 'bi-wind',
                str_contains($c, 'paint') || str_contains($c, 'detailing') || str_contains($c, 'coating') || str_contains($c, 'ppf') => 'bi-shield-check',
                str_contains($c, 'oli') || str_contains($c, 'pelumas') || str_contains($c, 'fluida') => 'bi-droplet-half',
                default => 'bi-wrench-adjustable',
            };
        }

        $jenisService->update($validated);

        // Sinkronkan spareparts inventaris yang dipilih
        $this->syncSpareparts($jenisService, $request);

        return redirect()->route('admin.jenis-service.index')->with('success', 'Paket Jenis Service berhasil diperbarui!');
    }

    public function destroy(JenisService $jenisService)
    {
        $jenisService->spareparts()->detach();
        $jenisService->delete();
        return redirect()->route('admin.jenis-service.index')->with('success', 'Paket Jenis Service berhasil dihapus!');
    }

    /**
     * Helper sinkronisasi pivot spareparts & pembuatan teks ringkasan parts_replaced
     */
    private function syncSpareparts(JenisService $service, Request $request): void
    {
        $selectedPartIds = $request->input('spareparts', []);
        $quantities = $request->input('sparepart_quantities', []);
        $notes = $request->input('sparepart_notes', []);

        $syncData = [];
        $partsSummary = [];

        if (is_array($selectedPartIds) && !empty($selectedPartIds)) {
            $parts = Sparepart::whereIn('id', $selectedPartIds)->get()->keyBy('id');

            foreach ($selectedPartIds as $partId) {
                if (isset($parts[$partId])) {
                    $qty = max(1, (int) ($quantities[$partId] ?? 1));
                    $note = $notes[$partId] ?? null;

                    $syncData[$partId] = [
                        'quantity' => $qty,
                        'notes'    => $note,
                    ];

                    $qtyText = $qty > 1 ? " ({$qty}x)" : "";
                    $partsSummary[] = $parts[$partId]->name . $qtyText;
                }
            }
        }

        $service->spareparts()->sync($syncData);

        // Update parts_replaced ringkasan agar jika ada tampilan fallback teks tetap rapi
        if (!empty($partsSummary)) {
            $service->update(['parts_replaced' => implode("\n", $partsSummary)]);
        } elseif ($request->filled('parts_replaced')) {
            $service->update(['parts_replaced' => $request->input('parts_replaced')]);
        }
    }
}
