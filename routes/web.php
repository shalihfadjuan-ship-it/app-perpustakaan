
<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

// Public Routes: Login dan Logout
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


// Protected Routes: Hanya pengguna yang sudah login
Route::middleware(['auth'])->group(function () {

    Route::get('/profil', [ProfileController::class, 'show'])
        ->name('profile.show');
    // Redirect halaman utama ke daftar buku
    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    // CRUD Buku
    Route::resource('books', BookController::class);

    // CRUD Anggota
    Route::resource('members', MemberController::class);
    Route::get('/loans/report', [LoanController::class, 'report'])
        ->name('loans.report');

    // CRUD Peminjaman
    Route::resource('loans', LoanController::class);

    // Pengembalian buku
    Route::put('/loans/{id}/kembalikan', [LoanController::class, 'kembalikan'])
        ->name('loans.kembalikan');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password.update');


    // Protected Routes: Hanya admin yang sudah login
    Route::middleware(['admin'])->group(function () {

        // CRUD Kategori khusus admin
        Route::resource('categories', CategoryController::class)
            ->except(['show']);
    });
});
