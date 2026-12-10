<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    // Ongkir regular
    private const REGULAR_SHIPPING_COST = 10000;

    // Menampilkan halaman checkout
    public function create()
    {
        $cartItems = CartItem::with([
            'product.primaryImage',
            'product.category',
        ])
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()
                ->route('shop.cart')
                ->with('error', 'Keranjang kamu masih kosong.');
        }

        $subtotal = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('shop.checkout', compact(
            'cartItems',
            'subtotal'
        ));
    }

    // Menampilkan konfirmasi pesanan
    public function show(Order $order)
    {
        // Memastikan pelanggan hanya melihat pesanan miliknya
        if ($order->user_id !== Auth::id()) {
            abort(404);
        }

        $order->load('items');

        return view('shop.order-success', compact('order'));
    }

    // Memproses checkout
    public function store(Request $request)
    {
        $validated = $request->validate([
            'recipient_name'   => ['required', 'string', 'max:255'],
            'phone'            => ['required', 'string', 'max:20'],
            'shipping_address' => ['required', 'string', 'max:2000'],
            'shipping_method'  => ['required', 'in:regular,pickup'],
            'notes'            => ['nullable', 'string', 'max:1000'],
        ]);

        $order = DB::transaction(function () use ($validated) {

            $cartItems = CartItem::where('user_id', Auth::id())
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang kamu masih kosong.',
                ]);
            }

            $subtotal   = 0;
            $orderItems = [];

            foreach ($cartItems as $cartItem) {
                $product = Product::whereKey($cartItem->product_id)
                    ->lockForUpdate()
                    ->first();

                if (
                    ! $product ||
                    ! $product->isAvailable() ||
                    $product->stock < $cartItem->quantity
                ) {
                    throw ValidationException::withMessages([
                        'cart' => 'Stok produk ' .
                            ($product?->name ?? 'yang dipilih') .
                            ' tidak mencukupi atau sudah tidak tersedia.',
                    ]);
                }

                $price        = (float) $product->price;
                $quantity     = (int) $cartItem->quantity;
                $itemSubtotal = $price * $quantity;

                $subtotal += $itemSubtotal;

                $orderItems[] = [
                    'product'      => $product,
                    'product_name' => $product->name,
                    'product_sku'  => $product->sku,
                    'product_size' => $product->size,
                    'price'        => $price,
                    'quantity'     => $quantity,
                    'subtotal'     => $itemSubtotal,
                ];
            }

            $shippingCost = $validated['shipping_method'] === 'regular'
                ? self::REGULAR_SHIPPING_COST
                : 0;

            do {
                $orderNumber = 'SL-' . Str::upper(Str::random(10));
            } while (Order::where('order_number', $orderNumber)->exists());

            $order = Order::create([
                'order_number'     => $orderNumber,
                'user_id'          => Auth::id(),
                'recipient_name'   => $validated['recipient_name'],
                'phone'            => $validated['phone'],
                'shipping_address' => $validated['shipping_address'],
                'shipping_method'  => $validated['shipping_method'],
                'subtotal'         => $subtotal,
                'shipping_cost'    => $shippingCost,
                'total_amount'     => $subtotal + $shippingCost,
                'status'           => 'pending',
                'notes'            => $validated['notes'] ?? null,
            ]);

            foreach ($orderItems as $item) {
                $order->items()->create([
                    'product_id'   => $item['product']->id,
                    'product_name' => $item['product_name'],
                    'product_sku'  => $item['product_sku'],
                    'product_size' => $item['product_size'],
                    'price'        => $item['price'],
                    'quantity'     => $item['quantity'],
                    'subtotal'     => $item['subtotal'],
                ]);

                $product         = $item['product'];
                $product->stock -= $item['quantity'];

                if ($product->stock <= 0) {
                    $product->stock  = 0;
                    $product->status = 'sold';
                }

                $product->save();
            }

            CartItem::where('user_id', Auth::id())->delete();

            return $order;
        });

        return redirect()
            ->route('shop.orders.show', $order->id)
            ->with('success', 'Pesanan berhasil dibuat!');
    }
}
