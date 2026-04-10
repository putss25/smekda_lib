<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BorrowingController extends Controller
{
    public function store(Request $request, $id)
    {
        $book = Book::findOrFail($id);
        $userId = Auth::id();

        // 1. Cek stok buku
        if ($book->stock <= 0) {
            return back()->with('error', 'Maaf, stok buku ini sedang habis.');
        }

        // 2. Cek apakah user sudah meminjam buku ini (status dipinjam atau pending)
        $alreadyBorrowed = Borrowing::where('user_id', $userId)
            ->where('book_id', $id)
            ->whereIn('status', ['borrowed', 'pending'])
            ->exists();

        if ($alreadyBorrowed) {
            return back()->with('error', 'Kamu sudah meminjam buku ini. Selesaikan peminjaman sebelumnya terlebih dahulu.');
        }

        // 3. Simpan data peminjaman (Status: PENDING)
        Borrowing::create([
            'user_id' => $userId,
            'book_id' => $id,
            'borrow_date' => now(),
            'return_date' => now()->addDays(7),
            'status' => 'pending',
        ]);

        // 4. BAGIAN PENGURANGAN STOK DIHAPUS DARI SINI
        // Stok akan dikurangi di AdminController@approveRental saat disetujui

        return redirect()->route('my.books')->with('success', 'Permintaan pinjam berhasil diajukan! Tunggu konfirmasi Admin untuk mengambil buku.');
    }

    public function history(Request $request)
{
    $search = $request->query('search');

    $borrowings = Borrowing::where('user_id', Auth::id())
        ->with('book')
        ->when($search, function($query, $search) {
            return $query->whereHas('book', function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");
            });
        })
        ->orderByDesc('created_at')
        ->paginate(5) // GANTI DISINI (Tampil 10 baris per halaman)
        ->withQueryString();

    return view('student.history', compact('borrowings'));
}

public function extend($id)
    {
        $borrowing = \App\Models\Borrowing::findOrFail($id);

        // 1. Pastikan itu pinjaman miliknya
        if ($borrowing->user_id !== \Illuminate\Support\Facades\Auth::id()) {
            abort(403);
        }

        // 2. Pastikan statusnya sedang dipinjam (bukan dikembalikan/pending)
        if ($borrowing->status !== 'borrowed') {
            return back()->with('error', 'Buku tidak sedang dipinjam.');
        }

        // 3. Pastikan belum terlewat batas waktu (telat)
        $today = \Carbon\Carbon::now()->startOfDay();
        $returnDate = \Carbon\Carbon::parse($borrowing->return_date)->startOfDay();
        if ($today->gt($returnDate)) {
            return back()->with('error', 'Gagal: Kamu sudah terlambat mengembalikan buku ini.');
        }

        // 4. Pastikan belum pernah diperpanjang
        if ($borrowing->is_extended) {
            return back()->with('error', 'Gagal: Buku ini sudah pernah diperpanjang 1 kali.');
        }

        // 5. Eksekusi perpanjang +3 Hari
        $borrowing->update([
            'return_date' => \Carbon\Carbon::parse($borrowing->return_date)->addDays(3),
            'is_extended' => true
        ]);

        return back()->with('success', 'Berhasil! Masa pinjam diperpanjang 3 hari.');
    }
    
}
