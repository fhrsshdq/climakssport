<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::latest()->paginate(10);
        $vipCount = Customer::where('membership_tier', 'vip')->count();
        $totalCount = Customer::count();

        return view('admin.customer.index', compact('customers', 'vipCount', 'totalCount'));
    }

    public function toggleVip(Customer $customer)
    {
        $newTier = $customer->isVip() ? 'regular' : 'vip';
        $customer->update(['membership_tier' => $newTier]);

        // Sinkronkan juga ke tabel users bila email yang sama terdaftar
        if (!empty($customer->email)) {
            User::where('email', $customer->email)->update(['membership_tier' => $newTier]);
        }

        $label = $newTier === 'vip' ? 'VIP Client' : 'Regular';
        return redirect()
            ->route('admin.customer.index')
            ->with('success', "Tier membership {$customer->name} berhasil diubah menjadi {$label}!");
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('admin.customer.index')->with('success', 'Data Customer berhasil dihapus!');
    }
}
