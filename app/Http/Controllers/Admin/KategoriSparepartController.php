<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriSparepart;
use App\Models\Sparepart;
use Illuminate\Http\Request;

class KategoriSparepartController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax() || $request->wantsJson()) {
            $categories = KategoriSparepart::withCount('spareparts')->orderBy('name')->get();
            return response()->json([
                'success' => true,
                'categories' => $categories,
            ]);
        }

        $kategori = KategoriSparepart::withCount('spareparts')->latest()->paginate(10);
        return view('admin.kategori_sparepart.index', compact('kategori'));
    }

    public function create()
    {
        return view('admin.kategori_sparepart.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:kategori_spareparts,name',
        ]);

        $category = KategoriSparepart::create($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Kategori Sparepart berhasil ditambahkan!',
                'category' => $category,
            ]);
        }

        return redirect()->route('admin.kategori-sparepart.index')->with('success', 'Kategori Sparepart berhasil ditambahkan!');
    }

    public function edit(KategoriSparepart $kategoriSparepart)
    {
        return view('admin.kategori_sparepart.edit', compact('kategoriSparepart'));
    }

    public function update(Request $request, KategoriSparepart $kategoriSparepart)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:kategori_spareparts,name,' . $kategoriSparepart->id,
        ]);

        $kategoriSparepart->update($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Kategori Sparepart berhasil diperbarui!',
                'category' => $kategoriSparepart,
            ]);
        }

        return redirect()->route('admin.kategori-sparepart.index')->with('success', 'Kategori Sparepart berhasil diperbarui!');
    }

    public function destroy(Request $request, KategoriSparepart $kategoriSparepart)
    {
        $sparepartsCount = $kategoriSparepart->spareparts()->count();
        $targetCategoryId = $request->input('target_category_id');

        // Jika ada produk di kategori ini dan user memilih kategori pemindahan
        if ($sparepartsCount > 0 && !empty($targetCategoryId)) {
            $targetCategory = KategoriSparepart::find($targetCategoryId);
            if (!$targetCategory || $targetCategory->id == $kategoriSparepart->id) {
                $err = 'Kategori tujuan pemindahan tidak valid.';
                return $request->ajax() || $request->wantsJson()
                    ? response()->json(['success' => false, 'message' => $err], 422)
                    : back()->with('error', $err);
            }

            Sparepart::where('kategori_sparepart_id', $kategoriSparepart->id)
                ->update(['kategori_sparepart_id' => $targetCategory->id]);

            $name = $kategoriSparepart->name;
            $id = $kategoriSparepart->id;
            $kategoriSparepart->delete();

            $msg = "Kategori '{$name}' berhasil dihapus dan {$sparepartsCount} produk telah dipindahkan ke '{$targetCategory->name}'.";
            return $request->ajax() || $request->wantsJson()
                ? response()->json(['success' => true, 'message' => $msg, 'deleted_id' => $id, 'target_id' => $targetCategory->id])
                : redirect()->route('admin.kategori-sparepart.index')->with('success', $msg);
        }

        // Jika ada produk tapi tidak ada target_category_id dan bukan konfirmasi force delete
        if ($sparepartsCount > 0 && !$request->boolean('force_delete')) {
            $err = "Kategori '{$kategoriSparepart->name}' masih memiliki {$sparepartsCount} produk aktif. Silakan pilih kategori pemindahan.";
            return $request->ajax() || $request->wantsJson()
                ? response()->json(['success' => false, 'message' => $err, 'has_items' => true, 'count' => $sparepartsCount], 422)
                : back()->with('error', $err);
        }

        $name = $kategoriSparepart->name;
        $id = $kategoriSparepart->id;
        $kategoriSparepart->delete();

        $msg = "Kategori '{$name}' berhasil dihapus!";
        return $request->ajax() || $request->wantsJson()
            ? response()->json(['success' => true, 'message' => $msg, 'deleted_id' => $id])
            : redirect()->route('admin.kategori-sparepart.index')->with('success', $msg);
    }
}
