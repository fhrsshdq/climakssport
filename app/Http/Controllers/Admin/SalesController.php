<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sales;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    public function index()
    {
        $salesList = Sales::latest()->paginate(10);
        return view('admin.sales.index', compact('salesList'));
    }

    public function create()
    {
        return view('admin.sales.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        Sales::create($validated);

        return redirect()->route('admin.sales.index')->with('success', 'Data Sales berhasil ditambahkan!');
    }

    public function edit(Sales $sale)
    {
        return view('admin.sales.edit', compact('sale'));
    }

    public function update(Request $request, Sales $sale)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $sale->update($validated);

        return redirect()->route('admin.sales.index')->with('success', 'Data Sales berhasil diperbarui!');
    }

    public function destroy(Sales $sale)
    {
        $sale->delete();
        return redirect()->route('admin.sales.index')->with('success', 'Data Sales berhasil dihapus!');
    }
}
