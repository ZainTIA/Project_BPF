
<?php

use App\Enums\UserRole;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\CheckoutController;
use App\Models\Product;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    if (! Auth::check()) {
        return redirect()->route('login');
    }

    if (Auth::user()->role === UserRole::ADMIN) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('shop.index');
});

// Login dan Register
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.process');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Route Admin
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', function () {
            $totalProduk    = \App\Models\Product::count();
            $totalKategori  = \App\Models\Category::count();
            $totalPesanan   = \Illuminate\Support\Facades\DB::table('orders')->count();
            $totalPelanggan = \App\Models\User::where('role', 'customer')->count();

            return view('admin.dashboard', compact(
                'totalProduk',
                'totalKategori',
                'totalPesanan',
                'totalPelanggan'
            ));
        })->name('dashboard');

        // CRUD Produk
        Route::resource('products', ProductController::class);
    });

// Route Customer / Shop
Route::middleware(['auth', 'customer'])
    ->prefix('shop')
    ->name('shop.')
    ->group(function () {

        // Halaman katalog produk
        Route::get('/', function () {
            $products = Product::with(['category', 'primaryImage'])
                ->where('status', 'available')
                ->latest()
                ->take(8)
                ->get();

            // Menghitung jumlah barang di keranjang
            $cartCount = CartItem::where('user_id', Auth::id())
                ->sum('quantity');

            return view('shop.index', compact('products', 'cartCount'));
        })->name('index');

        // Halaman detail produk
        Route::get('/product/{slug}', function ($slug) {
            $product = Product::with(['category', 'primaryImage'])
                ->where('slug', $slug)
                ->where('status', 'available')
                ->firstOrFail();

            $cartCount = CartItem::where('user_id', Auth::id())
                ->sum('quantity');

            return view('shop.detail', compact('product', 'cartCount'));
        })->name('detail');

        // Halaman keranjang
        Route::get('/cart', [CartController::class, 'index'])
            ->name('cart');

        // Tambah produk ke keranjang
        Route::post('/cart/add/{productId}', [CartController::class, 'store'])
            ->name('cart.store');

        // Ubah jumlah produk
        Route::patch('/cart/{id}', [CartController::class, 'update'])
            ->name('cart.update');

        // Hapus produk dari keranjang
        Route::delete('/cart/{id}', [CartController::class, 'destroy'])
            ->name('cart.destroy');

        // Halaman checkout
        Route::get('/checkout', [CheckoutController::class, 'create'])
            ->name('checkout');

        // Proses checkout
        Route::post('/checkout', [CheckoutController::class, 'store'])
            ->name('checkout.store');
    });
