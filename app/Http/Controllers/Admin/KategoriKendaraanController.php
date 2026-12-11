<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriKendaraan;
use Illuminate\Http\Request;

class KategoriKendaraanController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax() || $request->wantsJson()) {
            $categories = KategoriKendaraan::withCount('kendaraans')->orderBy('name')->get();
            return response()->json([
                'success' => true,
                'categories' => $categories,
            ]);
        }
        $kategori = KategoriKendaraan::withCount('kendaraans')->latest()->paginate(10);
        return view('admin.kategori_kendaraan.index', compact('kategori'));
    }

    public function create()
    {
        return view('admin.kategori_kendaraan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:kategori_kendaraans,name',
            'description' => 'nullable|string',
        ]);

        $kategori = KategoriKendaraan::create($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Kategori Kendaraan berhasil ditambahkan!',
                'category' => $kategori,
            ]);
        }

        return redirect()->route('admin.kategori-kendaraan.index')->with('success', 'Kategori Kendaraan berhasil ditambahkan!');
    }

    public function edit(KategoriKendaraan $kategoriKendaraan)
    {
        return view('admin.kategori_kendaraan.edit', compact('kategoriKendaraan'));
    }

    public function update(Request $request, KategoriKendaraan $kategoriKendaraan)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:kategori_kendaraans,name,' . $kategoriKendaraan->id,
            'description' => 'nullable|string',
        ]);

        $kategoriKendaraan->update($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Kategori Kendaraan berhasil diperbarui!',
                'category' => $kategoriKendaraan,
            ]);
        }

        return redirect()->route('admin.kategori-kendaraan.index')->with('success', 'Kategori Kendaraan berhasil diperbarui!');
    }

    public function destroy(Request $request, KategoriKendaraan $kategoriKendaraan)
    {
        $carsCount = $kategoriKendaraan->kendaraans()->count();
        $targetCategoryId = $request->input('target_category_id');

        // Jika ada mobil dan ada kategori tujuan pemindahan
        if ($carsCount > 0 && !empty($targetCategoryId)) {
            $targetCategory = KategoriKendaraan::find($targetCategoryId);
            if (!$targetCategory || $targetCategory->id == $kategoriKendaraan->id) {
                $err = 'Kategori tujuan pemindahan tidak valid.';
                return $request->ajax() || $request->wantsJson()
                    ? response()->json(['success' => false, 'message' => $err], 422)
                    : back()->with('error', $err);
            }

            \App\Models\Kendaraan::where('kategori_kendaraan_id', $kategoriKendaraan->id)
                ->update(['kategori_kendaraan_id' => $targetCategory->id]);

            $name = $kategoriKendaraan->name;
            $id = $kategoriKendaraan->id;
            $kategoriKendaraan->delete();

            $msg = "Kategori '{$name}' berhasil dihapus dan {$carsCount} unit mobil telah dipindahkan ke '{$targetCategory->name}'.";
            return $request->ajax() || $request->wantsJson()
                ? response()->json(['success' => true, 'message' => $msg, 'deleted_id' => $id, 'target_id' => $targetCategory->id])
                : redirect()->route('admin.kategori-kendaraan.index')->with('success', $msg);
        }

        // Jika memiliki mobil tapi tidak memilih pemindahan dan tidak force_delete
        if ($carsCount > 0 && !$request->boolean('force_delete')) {
            $msg = "Kategori '{$kategoriKendaraan->name}' memiliki {$carsCount} unit mobil. Pilih kategori pemindahan terlebih dahulu agar data mobil aman.";
            return $request->ajax() || $request->wantsJson()
                ? response()->json(['success' => false, 'message' => $msg, 'has_cars' => true, 'cars_count' => $carsCount], 422)
                : back()->with('error', $msg);
        }

        $name = $kategoriKendaraan->name;
        $id = $kategoriKendaraan->id;
        $kategoriKendaraan->delete();

        $msg = "Kategori '{$name}' berhasil dihapus!";
        return $request->ajax() || $request->wantsJson()
            ? response()->json(['success' => true, 'message' => $msg, 'deleted_id' => $id])
            : redirect()->route('admin.kategori-kendaraan.index')->with('success', $msg);
    }
}
