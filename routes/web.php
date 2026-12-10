
<?php

use App\Enums\UserRole;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\CheckoutController;
use App\Http\Controllers\Shop\NotificationController;
use App\Http\Controllers\Shop\OrderController;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SalesReportController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Shop\ProfileController;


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

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/reports/sales', [SalesReportController::class, 'index'])
            ->name('reports.sales');

        Route::get('/customers', [CustomerController::class, 'index'])
            ->name('customers.index');

        Route::get('/customers/{customer}/orders', [CustomerController::class, 'orders'])
            ->name('customers.orders');

        // CRUD Produk
        Route::resource('products', ProductController::class);

        // Manajemen Pesanan
        Route::get('/orders', [AdminOrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])
            ->name('orders.show');

        // Konfirmasi pembayaran
        Route::post('/orders/{order}/confirm-payment', [AdminOrderController::class, 'confirmPayment'])
            ->name('orders.confirm-payment');

        Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])
            ->name('orders.update-status');

        Route::patch('/orders/{order}/shipping', [AdminOrderController::class, 'updateShipping'])
            ->name('orders.update-shipping');
    });

// Route Customer / Shop
Route::middleware(['auth', 'customer'])
    ->prefix('shop')
    ->name('shop.')
    ->group(function () {

        // Halaman katalog produk

        Route::get('/', function (\Illuminate\Http\Request $request) {

            $query = Product::with(['category', 'primaryImage'])
                ->where('status', 'available');

            // Filter berdasarkan kategori
            if ($request->filled('category')) {
                $query->where('category_id', $request->category);
            }

            // Sorting produk
            switch ($request->sort) {
                case 'price_low':
                    $query->orderBy('price', 'asc');
                    break;

                case 'price_high':
                    $query->orderBy('price', 'desc');
                    break;

                case 'oldest':
                    $query->oldest();
                    break;

                default:
                    $query->latest();
                    break;
            }

            $products = $query->take(8)->get();

            // Mengambil kategori
            $categories = \App\Models\Category::all();

            // Menghitung jumlah barang di keranjang
            $cartCount = CartItem::where('user_id', Auth::id())
                ->sum('quantity');

            return view('shop.index', compact(
                'products',
                'categories',
                'cartCount'
            ));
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

        // Halaman konfirmasi pesanan
        Route::get('/orders/{order}', [OrderController::class, 'show'])
            ->name('orders.show');

        // Riwayat pesanan pelanggan
        Route::get('/orders', [OrderController::class, 'index'])
            ->name('orders.index');

        // Proses pembatalan pesanan
        Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])
            ->name('orders.cancel');

        // Upload bukti pembayaran
        Route::post('/orders/{order}/payment-proof', [OrderController::class, 'uploadPaymentProof'])
            ->name('orders.payment-proof');


        // Profil pelanggan
        Route::get('/profile', [ProfileController::class, 'index'])
            ->name('profile');

        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');

        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
            ->name('profile.password');

        //notifikasi
        Route::get('/notifications', [NotificationController::class, 'index'])
            ->name('notifications.index');

        Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])
            ->name('notifications.read');
    });
