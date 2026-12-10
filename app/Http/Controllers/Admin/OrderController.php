<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\Notification;

class OrderController extends Controller
{
    // Menampilkan semua pesanan

    public function index(Request $request)
    {
        $query = Order::with('user');

        // Pencarian nomor pesanan dan nama customer
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter berdasarkan status pesanan
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal pesanan
        if ($request->filled('tanggal')) {
            $query->whereDate('created_at', $request->tanggal);
        }

        $orders = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }


    // Menampilkan detail pesanan
    public function show(Order $order)
    {
        $order->load(['user', 'items']);

        return view('admin.orders.show', compact('order'));
    }

    // Konfirmasi pembayaran
    public function confirmPayment(Order $order)
    {
        if ($order->status !== 'pending') {
            return back()->with('error', 'Pesanan ini tidak dapat dikonfirmasi.');
        }

        if (!$order->payment_proof) {
            return back()->with('error', 'Customer belum mengirim bukti pembayaran.');
        }

        if ($order->paid_at) {
            return back()->with('error', 'Pembayaran sudah dikonfirmasi sebelumnya.');
        }

        $order->update([
            'paid_at' => now(),
        ]);
        Notification::create([
            'user_id' => $order->user_id,
            'order_id' => $order->id,
            'title' => 'Pembayaran Dikonfirmasi',
            'message' => 'Pembayaran pesanan ' . $order->order_number . ' berhasil dikonfirmasi oleh admin.',
        ]);

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }

    // Mengubah status pesanan
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:packed,shipped,completed'],
        ]);

        // Pembayaran harus dikonfirmasi terlebih dahulu
        if (!$order->paid_at) {
            return back()->with('error', 'Pembayaran belum dikonfirmasi.');
        }

        // Urutan perubahan status
        $nextStatus = [
            'pending' => 'packed',
            'packed' => 'shipped',
            'shipped' => 'completed',
        ];

        $expectedStatus = $nextStatus[$order->status] ?? null;

        if ($validated['status'] !== $expectedStatus) {
            return back()->with('error', 'Perubahan status pesanan tidak sesuai urutan.');
        }

        $order->update([
            'status' => $validated['status'],
        ]);
        $statusMessages = [
            'packed' => [
                'title' => 'Pesanan Sedang Dikemas',
                'message' => 'Pesanan ' . $order->order_number . ' sedang dikemas oleh admin.',
            ],
            'shipped' => [
                'title' => 'Pesanan Sedang Dikirim',
                'message' => 'Pesanan ' . $order->order_number . ' sudah dikirim. Ekspedisi: ' . ($order->courier ?? 'Belum tersedia') . '. Resi: ' . ($order->tracking_number ?? 'Belum tersedia'),
            ],
            'completed' => [
                'title' => 'Pesanan Selesai',
                'message' => 'Pesanan ' . $order->order_number . ' telah selesai.',
            ],
        ];

        Notification::create([
            'user_id' => $order->user_id,
            'order_id' => $order->id,
            'title' => $statusMessages[$validated['status']]['title'],
            'message' => $statusMessages[$validated['status']]['message'],
        ]);

        return back()->with('success', 'Status pesanan berhasil diperbarui!');
    }

    // Menyimpan informasi pengiriman
    public function updateShipping(Request $request, Order $order)
    {
        $validated = $request->validate([
            'courier' => ['required', 'string', 'max:100'],
            'tracking_number' => ['required', 'string', 'max:100'],
        ]);

        if (!$order->paid_at || !in_array($order->status, ['packed', 'shipped'])) {
            return back()->with('error', 'Pesanan belum siap untuk diproses pengirimannya.');
        }

        $order->update([
            'courier' => $validated['courier'],
            'tracking_number' => $validated['tracking_number'],
        ]);

        return back()->with('success', 'Informasi pengiriman berhasil disimpan!');
    }
}
