<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Menampilkan isi keranjang
    public function index()
    {
        $cartItems = CartItem::with(['product.primaryImage', 'product.category'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $total = $cartItems->sum('subtotal');

        return view('shop.cart', compact('cartItems', 'total'));
    }

    // Menambahkan produk ke keranjang
    public function store(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);

        if (!$product->isAvailable()) {
            return back()->with('error', 'Produk sudah tidak tersedia.');
        }

        $cartItem = CartItem::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        $currentQuantity = $cartItem ? $cartItem->quantity : 0;

        if ($currentQuantity + 1 > $product->stock) {
            return back()->with('error', 'Jumlah produk melebihi stok yang tersedia.');
        }

        if ($cartItem) {
            $cartItem->increment('quantity');
        } else {
            CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => 1,
            ]);
        }

        return redirect()
            ->route('shop.cart')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    // Mengubah jumlah produk
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cartItem = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        if ($request->quantity > $cartItem->product->stock) {
            return back()->with('error', 'Jumlah melebihi stok yang tersedia.');
        }

        $cartItem->update([
            'quantity' => $request->quantity,
        ]);

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    // Menghapus produk dari keranjang
    public function destroy($id)
    {
        $cartItem = CartItem::where('user_id', Auth::id())
            ->findOrFail($id);

        $cartItem->delete();

        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}
