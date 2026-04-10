<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\User;
use App\Models\Category;

class LandingController extends Controller
{
  public function index(Request $request)
    {
        $search = $request->input('search');
        $categoryName = $request->input('category'); // Mengambil data dari klik tombol filter

        // 1. Ambil data statistik untuk ditampilkan di layar
        $totalBooks = Book::count();
        $totalUsers = User::where('role', 'user')->count();

        // TAMBAHAN: Ambil semua data kategori untuk dirender sebagai tombol filter
        $categories = Category::all();

        // 2. Mulai query pencarian buku
        $query = Book::with('category')->latest();

        // 3. Logika JIKA user mengetik di kolom pencarian
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
            });
        }

        // 4. Logika JIKA user menekan tombol Filter Kategori
        if ($categoryName) {
            $query->whereHas('category', function($catQuery) use ($categoryName) {
                // Mencari buku yang kategori name-nya cocok dengan tombol
                $catQuery->where('name', 'like', "%{$categoryName}%"); 
            });
        }

        // 5. Eksekusi query, ambil maksimal 8 buku terbaru
        $latestBooks = $query->take(8)->get();

        // 6. Kirim data ke tampilan landing.blade.php (Pastikan 'categories' ada di sini)
        return view('landing', compact('latestBooks', 'totalBooks', 'totalUsers', 'search', 'categories'));
    }
}