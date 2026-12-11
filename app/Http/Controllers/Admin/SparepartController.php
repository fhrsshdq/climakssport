<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sparepart;
use App\Models\KategoriSparepart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SparepartController extends Controller
{
    public function index(Request $request)
    {
        $query = Sparepart::with('kategori');

        // Filter by Category
        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('kategori_sparepart_id', $request->category);
        }

        // Filter by Search (name, sku, description)
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function($q) use ($s) {
                $q->where('name', 'LIKE', "%{$s}%")
                  ->orWhere('sku', 'LIKE', "%{$s}%")
                  ->orWhere('description', 'LIKE', "%{$s}%");
            });
        }

        $spareparts = $query->latest()->paginate(12)->withQueryString();
        $kategoriList = KategoriSparepart::withCount('spareparts')->get();
        $activeCategory = $request->filled('category') && $request->category !== 'all' 
            ? KategoriSparepart::find($request->category) 
            : null;

        // KPI statistics
        $stats = [
            'total_items' => Sparepart::count(),
            'total_stock' => Sparepart::sum('stock'),
            'total_value' => Sparepart::selectRaw('SUM(price * stock) as total')->value('total') ?? 0,
            'total_kategori' => $kategoriList->count(),
        ];

        return view('admin.sparepart.index', compact('spareparts', 'kategoriList', 'activeCategory', 'stats'));
    }

    public function create(Request $request)
    {
        $kategoriList = KategoriSparepart::all();
        $selectedCategory = $request->query('category');
        return view('admin.sparepart.create', compact('kategoriList', 'selectedCategory'));
    }

    public function store(Request $request)
    {
        // 0. Auto-create or resolve category if new category input is provided
        if ($request->filled('kategori_baru')) {
            $katName = trim($request->kategori_baru);
            $kategori = KategoriSparepart::whereRaw('LOWER(name) = ?', [strtolower($katName)])->first();
            if (!$kategori) {
                $kategori = KategoriSparepart::create([
                    'name' => ucwords(strtolower($katName)),
                ]);
            }
            $request->merge(['kategori_sparepart_id' => $kategori->id]);
        }

        $validated = $request->validate([
            'kategori_sparepart_id' => 'required|exists:kategori_spareparts,id',
            'name'                  => 'required|string|max:255',
            'sku'                   => 'required|string|max:100|unique:spareparts,sku',
            'price'                 => 'required|numeric|min:0',
            'stock'                 => 'required|integer|min:0',
            'description'           => 'nullable|string',
            'image'                 => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'image_url'             => 'nullable|string',
            'image_url_input'       => 'nullable|string',
        ]);

        $imgUrl = $request->filled('image_url_input') ? $request->image_url_input : $request->image_url;
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('spareparts', 'public');
        } elseif (!empty($imgUrl)) {
            $validated['image'] = trim($imgUrl);
        }

        unset($validated['image_url'], $validated['image_url_input']);

        Sparepart::create($validated);

        return redirect()->route('admin.sparepart.index', $request->filled('category') ? ['category' => $request->category] : [])
            ->with('success', 'Data Sparepart ' . $validated['name'] . ' berhasil ditambahkan!');
    }

    public function edit(Sparepart $sparepart)
    {
        $kategoriList = KategoriSparepart::all();
        return view('admin.sparepart.edit', compact('sparepart', 'kategoriList'));
    }

    public function update(Request $request, Sparepart $sparepart)
    {
        // 0. Auto-create or resolve category if new category input is provided
        if ($request->filled('kategori_baru')) {
            $katName = trim($request->kategori_baru);
            $kategori = KategoriSparepart::whereRaw('LOWER(name) = ?', [strtolower($katName)])->first();
            if (!$kategori) {
                $kategori = KategoriSparepart::create([
                    'name' => ucwords(strtolower($katName)),
                ]);
            }
            $request->merge(['kategori_sparepart_id' => $kategori->id]);
        }

        $validated = $request->validate([
            'kategori_sparepart_id' => 'required|exists:kategori_spareparts,id',
            'name'                  => 'required|string|max:255',
            'sku'                   => 'required|string|max:100|unique:spareparts,sku,' . $sparepart->id,
            'price'                 => 'required|numeric|min:0',
            'stock'                 => 'required|integer|min:0',
            'description'           => 'nullable|string',
            'image'                 => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'image_url'             => 'nullable|string',
            'image_url_input'       => 'nullable|string',
        ]);

        $imgUrl = $request->filled('image_url_input') ? $request->image_url_input : $request->image_url;
        if ($request->hasFile('image')) {
            if ($sparepart->image && !str_starts_with($sparepart->image, 'http') && Storage::disk('public')->exists($sparepart->image)) {
                Storage::disk('public')->delete($sparepart->image);
            }
            $validated['image'] = $request->file('image')->store('spareparts', 'public');
        } elseif (!empty($imgUrl)) {
            $validated['image'] = trim($imgUrl);
        }

        unset($validated['image_url'], $validated['image_url_input']);

        $sparepart->update($validated);

        return redirect()->route('admin.sparepart.index')->with('success', 'Data Sparepart ' . $sparepart->name . ' berhasil diperbarui!');
    }

    public function destroy(Sparepart $sparepart)
    {
        if ($sparepart->image && !str_starts_with($sparepart->image, 'http') && Storage::disk('public')->exists($sparepart->image)) {
            Storage::disk('public')->delete($sparepart->image);
        }

        $sparepart->delete();
        return redirect()->route('admin.sparepart.index')->with('success', 'Data Sparepart berhasil dihapus!');
    }
}
