<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Seller\OrderController;
use App\Http\Controllers\DiscussionController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\Buyer\OrderHistoryController;
use App\Http\Controllers\ProductController as ControllersProductController;
use App\Http\Controllers\ProfileController;

Route::get("/", function () {
    return view("index");
});

Route::get('/category', action: [ControllersProductController::class, 'index'])->name('category');

Route::get("/checkout", function () {
    return view("checkout");
});

Route::get("/product-details", function () {
    return view("single-product");
});

Route::get("/confirmation", function () {
    return view("confirmation");
});

Route::get("/cart-shopping", function () {
    return view("cart");
});


Route::get("/single-product", function () {
    return view("single-product");
});


Route::get("/register.html", function () {
    return view("register");
});

Route::get("/tracking-order", function () {
    return view("tracking-order");
});

Route::get("/contact", function () {
    return view("contact");
});
/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->get('/admin', function () {
    return view('dashboard.admin');
});

Route::middleware(['auth', 'role:penjual'])->get('/penjual', function () {
    return view('dashboard.penjual');
});

Route::middleware(['auth', 'role:pembeli'])->get('/pembeli', function () {
    return view('dashboard.pembeli');
});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('products', ProductController::class);
    });

/*
|--------------------------------------------------------------------------
| SELLER
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:penjual'])
    ->prefix('penjual')
    ->name('seller.')
    ->group(function () {
        Route::resource('products', ProductController::class);

        Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::put('orders/{order}', [OrderController::class, 'update'])->name('orders.update');
    });

/*
|--------------------------------------------------------------------------
| FORUM DISKUSI
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/produk/{product}/diskusi', [DiscussionController::class, 'index'])
        ->name('forum.index');

    Route::post('/produk/{product}/diskusi', [DiscussionController::class, 'store'])
        ->name('forum.store');

    Route::get('/diskusi/{discussion}', [DiscussionController::class, 'show'])
        ->name('forum.show');

    Route::delete('/diskusi/{discussion}', [DiscussionController::class, 'destroy'])
        ->name('forum.destroy');

    Route::post('/diskusi/{discussion}/komentar', [CommentController::class, 'store'])
        ->name('comment.store');

    Route::delete('/komentar/{comment}', [CommentController::class, 'destroy'])
        ->name('comment.destroy');

    // Lihat semua produk
    Route::get('/produk', [ProductController::class, 'index'])
        ->name('products.index');

    // Detail produk
    Route::get('/produk/{product}', [ProductController::class, 'show'])
        ->name('products.show');

    Route::get('/produk/{product}/diskusi', [DiscussionController::class, 'index']);
    Route::post('/produk/{product}/diskusi', [DiscussionController::class, 'store']);

    Route::get('/diskusi/{discussion}', [DiscussionController::class, 'show']);
    Route::delete('/diskusi/{discussion}', [DiscussionController::class, 'destroy']);

    Route::post('/diskusi/{discussion}/komentar', [CommentController::class, 'store']);
    Route::delete('/komentar/{comment}', [CommentController::class, 'destroy']);
});

Route::middleware(['auth', 'role:pembeli'])->group(function () {
    Route::get('/riwayat-pembelian', [OrderHistoryController::class, 'index'])
        ->name('pembeli.riwayat');
});

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'index'])->name('profil.index');
    Route::post('/profil', [ProfileController::class, 'update'])->name('profil.update');
});
