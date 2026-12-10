<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class SalesReportController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->input('tahun', now()->year);

        // Mengambil pesanan yang sudah dibayar dan tidak dibatalkan
        $orders = Order::whereNotNull('paid_at')
            ->where('status', '!=', 'cancelled')
            ->whereYear('paid_at', $tahun)
            ->latest('paid_at')
            ->get();

        // Total pendapatan
        $totalPendapatan = $orders->sum('total_amount');

        // Jumlah pesanan berhasil dibayar
        $totalPesanan = $orders->count();

        // Pendapatan setiap bulan
        $laporanBulanan = [];

        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $laporanBulanan[] = [
                'bulan' => $bulan,
                'nama_bulan' => \Carbon\Carbon::create()
                    ->month($bulan)
                    ->translatedFormat('F'),
                'total' => $orders
                    ->filter(function ($order) use ($bulan) {
                        return (int) $order->paid_at->format('m') === $bulan;
                    })
                    ->sum('total_amount'),
            ];
        }

        return view('admin.reports.sales', compact(
            'tahun',
            'orders',
            'totalPendapatan',
            'totalPesanan',
            'laporanBulanan'
        ));
    }
}
