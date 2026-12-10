<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'customer');

        // Pencarian berdasarkan nama atau email
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $customers = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }


    public function orders(User $customer)
    {
        // Pastikan akun yang dibuka adalah customer
        if (!$customer->isCustomer()) {
            abort(404);
        }

        // Ambil seluruh pesanan milik customer
        $orders = $customer->orders()
            ->latest()
            ->paginate(10);

        return view('admin.customers.orders', compact(
            'customer',
            'orders'
        ));
    }
}
