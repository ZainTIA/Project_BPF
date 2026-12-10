<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use App\Enums\ProductStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    // Menampilkan riwayat pesanan pelanggan
    public function index()
    {
        $orders = Order::with('items')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('shop.orders.index', compact('orders'));
    }

    // Menampilkan detail pesanan
    public function show(Order $order)
    {
        // Pastikan pesanan milik pelanggan yang sedang login
        if ($order->user_id !== Auth::id()) {
            abort(404);
        }

        $order->load('items');

        return view('shop.orders.show', compact('order'));
    }

    // Membatalkan pesanan
    public function cancel(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(404);
        }

        if ($order->status !== 'pending' || $order->paid_at !== null) {
            return redirect()
                ->route('shop.orders.show', $order->id)
                ->with('error', 'Pesanan yang sudah dibayar tidak dapat dibatalkan.');
        }

        DB::transaction(function () use ($order) {
            $order = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->status !== 'pending' || $order->paid_at !== null) {
                throw new \RuntimeException('Pesanan tidak dapat dibatalkan.');
            }

            $order->load('items');

            foreach ($order->items as $item) {
                $product = \App\Models\Product::whereKey($item->product_id)
                    ->lockForUpdate()
                    ->first();

                if ($product) {
                    $product->stock += $item->quantity;

                    if ($product->status === ProductStatus::SOLD) {
                        $product->status = ProductStatus::AVAILABLE;
                    }

                    $product->save();
                }
            }

            $order->status = 'cancelled';
            $order->cancelled_at = now();
            $order->save();
        });

        return redirect()
            ->route('shop.orders.show', $order->id)
            ->with('success', 'Pesanan berhasil dibatalkan.');
    }

    // Mengunggah bukti pembayaran
    public function uploadPaymentProof(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(404);
        }

        if ($order->status !== 'pending') {
            return back()->with('error', 'Pesanan ini tidak dapat dibayar.');
        }

        $validated = $request->validate([
            'payment_method' => ['required', 'in:transfer_bank,e_wallet'],
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        if ($order->payment_proof) {
            Storage::disk('public')->delete($order->payment_proof);
        }

        $path = $request->file('payment_proof')
            ->store('payment-proofs', 'public');

        $order->update([
            'payment_method' => $validated['payment_method'],
            'payment_proof' => $path,
            'payment_submitted_at' => now(),
        ]);

        return redirect()
            ->route('shop.orders.show', $order->id)
            ->with('success', 'Bukti pembayaran berhasil dikirim. Silakan tunggu konfirmasi admin.');
    }
}
