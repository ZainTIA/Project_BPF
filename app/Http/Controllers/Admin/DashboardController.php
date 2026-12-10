<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik utama
        $totalProduk = Product::count();

        $totalKategori = Category::count();

        $totalPesanan = Order::count();

        $totalPelanggan = User::where('role', 'customer')->count();

        // Total pendapatan
        $totalPendapatan = Order::whereIn('status', [
            'paid',
            'processing',
            'shipped',
            'completed'
        ])->sum('total_amount');

        // Lima pesanan terbaru
        $latestOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalKategori',
            'totalPesanan',
            'totalPelanggan',
            'totalPendapatan',
            'latestOrders'
        ));
    }
}
