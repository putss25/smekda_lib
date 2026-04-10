<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\admin\BookController;
use App\Http\Controllers\ReportController; // Tambahkan ini agar rapi
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes (E-Library SMKN 2 Purwakarta)
|--------------------------------------------------------------------------
*/

// 1. GUEST: Landing Page
Route::get('/', [LandingController::class, 'index'])->name('landing');

// 2. AUTH: Profile & Password
Route::middleware('auth')->group(function () {
    // Hapus ->middleware(['password.confirm']) dari baris ini
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::put('password', [PasswordController::class, 'update'])->name('password.update');
});

// 3. STUDENT ZONE
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [StudentController::class, 'index'])->name('dashboard');
    Route::get('/books/{id}/detail', [StudentController::class, 'show'])->name('books.detail');
    Route::get('/my-books', [StudentController::class, 'history'])->name('my.books');

    // Fitur Peminjaman
    Route::post('/books/{id}/borrow', [BorrowingController::class, 'store'])->name('books.borrow');
    // Fitur Perpanjang Pinjaman
    Route::patch('/borrowings/{id}/extend', [App\Http\Controllers\BorrowingController::class, 'extend'])->name('borrowings.extend');

    // Fitur Review/Ulasan
    Route::post('/books/{id}/review', [ReviewController::class, 'store'])->name('books.review.store');

    // Fitur Wishlist / Rak Simpanan
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{id}/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    // Fitur Laporan (Kirim Keluhan/Sistem) -> Dipindah ke zona siswa!
    Route::post('/report', [ReportController::class, 'store'])->name('report.store');
});

// 4. ADMIN ZONE
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Manajemen Kategori
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories.index');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::patch('/categories/{id}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{id}', [AdminController::class, 'destroyCategory'])->name('categories.destroy');

    // Manajemen Buku
    Route::get('/books/print', [BookController::class, 'print'])->name('books.print');
    Route::resource('books', BookController::class);

    // Manajemen Transaksi & Verifikasi
    Route::get('/rentals', [AdminController::class, 'rentals'])->name('rentals.index');
    Route::get('/rentals/print', [AdminController::class, 'printRentals'])->name('rentals.print');
    Route::patch('/rentals/{id}/return', [AdminController::class, 'returnBook'])->name('rentals.return');
    Route::post('/rentals/{id}/approve', [AdminController::class, 'approveRental'])->name('rentals.approve');
    Route::post('/rentals/{id}/reject', [AdminController::class, 'rejectRental'])->name('rentals.reject');

    // Manajemen User & Moderasi Ulasan
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::delete('/users/{id}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    Route::get('/reviews', [AdminController::class, 'reviews'])->name('reviews.index');
    Route::delete('/reviews/{id}', [AdminController::class, 'destroyReview'])->name('reviews.destroy');

    // Manajemen Laporan User (Hapus awalan 'admin' agar tidak dobel)
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::patch('/reports/{id}/resolve', [ReportController::class, 'resolve'])->name('reports.resolve');
    
    // Route untuk menghapus laporan permanen (Sudah dipindah ke sini)
    Route::delete('/reports/{id}', [ReportController::class, 'destroy'])->name('reports.destroy');

    Route::put('/users/{id}/class', [App\Http\Controllers\AdminController::class, 'updateUserClass'])->name('admin.users.updateClass');
});

require __DIR__.'/auth.php';