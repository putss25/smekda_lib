<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Book;
use App\Models\Borrowing; // WAJIB DIIMPORT AGAR TIDAK ERROR
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Menyimpan ulasan baru atau memperbarui ulasan yang sudah ada.
     */
    public function store(Request $request, $bookId)
    {
        // 1. Validasi Input (Keamanan Data)
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:500',
        ]);

        // 2. Cek apakah user benar-benar pernah meminjam buku ini
        $hasBorrowed = Borrowing::where('user_id', Auth::id())
                        ->where('book_id', $bookId)
                        ->exists();

        if (!$hasBorrowed) {
            return back()->with('error', 'Akses ditolak! Anda belum pernah meminjam buku ini.');
        }

        // 3. Simpan atau Update Data
        // Jika user sudah pernah mengulas buku ini, ulasan lama akan diupdate.
        // Jika belum, ulasan baru akan dibuat otomatis.
        Review::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'book_id' => $bookId
            ],
            [
                'rating' => $request->rating,
                'comment' => $request->comment
            ]
        );

        // 4. Kembali dengan Pesan Sukses
        return back()->with('success', 'Ulasan kamu berhasil disimpan! Terima kasih sudah berbagi.');
    }
}
