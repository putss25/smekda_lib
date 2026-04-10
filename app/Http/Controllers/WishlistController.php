<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    // Menampilkan Rak Buku Pribadi (Wishlist)
    public function index(Request $request)
    {
        $search = $request->query('search');

        $wishlists = Wishlist::where('user_id', Auth::id())
            ->with('book')
            ->when($search, function($query, $search) {
                return $query->whereHas('book', function($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%");
                });
            })
            ->latest()
            // FIX: Ubah jadi kelipatan 6 (misal 12 agar jadi 2 baris penuh)
            ->paginate(12) 
            ->withQueryString();

        return view('student.wishlist', compact('wishlists'));
    }

    // Tambah atau Hapus dari Wishlist (Toggle)
    public function toggle($bookId)
    {
        $userId = Auth::id();
        $wishlist = Wishlist::where('user_id', $userId)->where('book_id', $bookId)->first();

        if ($wishlist) {
            $wishlist->delete();
            // Mengembalikan JSON untuk AJAX
            return response()->json([
                'status' => 'removed',
                'message' => 'Buku dihapus dari daftar simpan.'
            ]);
        } else {
            Wishlist::create(['user_id' => $userId, 'book_id' => $bookId]);
            // Mengembalikan JSON untuk AJAX
            return response()->json([
                'status' => 'added',
                'message' => 'Buku berhasil ditambahkan ke daftar simpan.'
            ]);
        }
    }
}