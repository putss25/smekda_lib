<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Category;

class StudentController extends Controller
{
    /**
     * 1. DASHBOARD SISWA
     */
    public function index(Request $request)
    {
        $search = $request->query('search');
        $categoryId = $request->query('category');
        $now = Carbon::now();
        $userId = Auth::id();

        // A. LOGIKA CEK KETERLAMBATAN & DENDA
        $lateBorrowings = Borrowing::where('user_id', $userId)
            ->where('status', 'borrowed')
            ->with('book')
            ->get()
            ->map(function ($rental) use ($now) {
                $deadline = Carbon::parse($rental->return_date);
                if ($now->gt($deadline)) {
                    $rental->is_late = true;
                    $rental->late_days = (int) $now->diffInDays($deadline);
                    $rental->total_fine = $rental->late_days * 1000;
                } else {
                    $rental->is_late = false;
                }
                return $rental;
            });

        // B. DAFTAR BUKU TERBARU (DIUBAH MENJADI 6 BUKU)
        $recentBooks = Book::when($search, function($query, $search) {
                return $query->where('title', 'like', "%{$search}%")
                             ->orWhere('author', 'like', "%{$search}%");
            })
            ->when($categoryId, function($query, $categoryId) {
                return $query->where('category_id', $categoryId);
            })
            ->latest()
            ->take(6) // <--- DIUBAH MENJADI 6
            ->get();

        // C. DAFTAR BUKU TERPOPULER (DIUBAH MENJADI 6 BUKU)
        $popularBooks = Book::withCount('borrowings')
            ->orderBy('borrowings_count', 'desc')
            ->take(6) // <--- DIUBAH MENJADI 6
            ->get();

        // D. DAFTAR BUKU RATING TERTINGGI (DIUBAH MENJADI 6 BUKU)
        $topRatedBooks = Book::with(['reviews'])
            ->get()
            ->sortByDesc(fn($book) => $book->averageRating())
            ->take(6); // <--- DIUBAH MENJADI 6

        // [BARU] E. SELURUH KOLEKSI BUKU DENGAN PAGINATION (DIUBAH MENJADI 6)
        // Diambil 6 per halaman agar simetris dengan grid 6 kolom di dashboard
        $allBooks = Book::with('category')->latest()->paginate(12); // <--- DIUBAH MENJADI 6

        $categories = Category::all();

        return view('student.dashboard', compact(
            'recentBooks',
            'popularBooks',
            'topRatedBooks',
            'lateBorrowings',
            'categories',
            'allBooks'
        ));
    }

    /**
     * 2. PROSES PINJAM BUKU (TETAP SAMA)
     */
    public function borrow(Request $request, $id)
    {
        $book = Book::findOrFail($id);
        $userId = (int) Auth::id();

        if ($book->stock < 1) {
            return back()->with('error', 'Maaf, stok buku ini sedang habis.');
        }

        $existingRequest = Borrowing::where('user_id', $userId)
                            ->where('book_id', $id)
                            ->whereIn('status', ['pending', 'borrowed'])
                            ->exists();

        if ($existingRequest) {
            return back()->with('error', 'Kamu sudah mengajukan atau sedang meminjam buku ini.');
        }

        Borrowing::create([
            'user_id'     => $userId,
            'book_id'     => $id,
            'borrow_date' => null,
            'return_date' => null,
            'status'      => 'pending',
        ]);

        return back()->with('success', 'Permintaan pinjam berhasil dikirim! Silakan tunggu konfirmasi Admin.');
    }

    /**
     * 3. RIWAYAT PEMINJAMAN (DIPERBAIKI UNTUK PAGINATION)
     */
    public function history(Request $request)
    {
        // 1. Ambil input search dari navbar
        $search = $request->query('search');

        // 2. Query data (WAJIB pakai paginate agar total() di Blade tidak error)
        $borrowings = Borrowing::where('user_id', Auth::id())
            ->with('book')
            ->when($search, function($query, $search) {
                return $query->whereHas('book', function($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('created_at')
            ->paginate(10) // <--- INI KUNCINYA: Mengubah get() menjadi paginate()
            ->withQueryString();

        // 3. Kirim ke view
        return view('student.history', compact('borrowings'));
    }

    /**
     * 4. DETAIL BUKU & REKOMENDASI (TETAP SAMA)
     */
    public function show($id)
    {
        $book = Book::with(['reviews.user'])->findOrFail($id);
        $userId = Auth::id();

        $recommendations = Book::where('id', '!=', $id)
                            ->inRandomOrder()
                            ->take(8)
                            ->get();

        $hasBorrowed = Borrowing::where('user_id', $userId)
                        ->where('book_id', $id)
                        ->whereIn('status', ['borrowed', 'returned'])
                        ->exists();

        return view('student.books.show', compact('book', 'recommendations', 'hasBorrowed'));
    }
}