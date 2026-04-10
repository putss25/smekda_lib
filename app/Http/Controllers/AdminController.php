<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB; // Tambahkan ini untuk query $topBooks

class AdminController extends Controller
{
    /**
     * 1. DASHBOARD ADMIN
     */
    public function dashboard(Request $request)
    {
        // 1. Data Statistik Atas
        $totalBooks = Book::count();
        $totalUsers = User::where('usertype', 'user')->count();
        $totalRentals = Borrowing::count();
        $activeRentals = Borrowing::where('status', 'borrowed')->count();

        // 2. Data Grafik Garis (Tren Peminjaman)
        // Ambil bulan dari request AJAX, jika tidak ada pakai bulan ini
        $selectedMonth = $request->input('month', now()->format('Y-m'));
        $monthParts = explode('-', $selectedMonth);
        $year = $monthParts[0] ?? now()->format('Y');
        $month = $monthParts[1] ?? now()->format('m');

        $chartLabels = [];
        $chartData = [];
        
        // Buat data untuk 7 hari ke belakang (berdasarkan bulan yang dipilih)
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::create($year, $month, 1)->endOfMonth()->subDays($i); // Ambil akhir bulan yang dipilih lalu mundur
            // Jika bulan yang dipilih adalah bulan saat ini, gunakan perhitungan mundur dari HARI INI
            if ($selectedMonth == now()->format('Y-m')) {
                 $date = Carbon::now()->subDays($i);
            }
            
            $chartLabels[] = $date->translatedFormat('d M');
            $chartData[] = Borrowing::whereDate('created_at', $date->format('Y-m-d'))->count();
        }

        // Jika request dari AJAX (Filter Grafik Bulan), kembalikan format JSON
        if ($request->ajax()) {
            return response()->json([
                'labels' => $chartLabels,
                'data' => $chartData
            ]);
        }

        // 3. Data Grafik Donat (Kategori Populer)
        $categories = Category::withCount('books')->get();
        $catLabels = $categories->pluck('name');
        $catTotals = $categories->pluck('books_count');

        // 4. Data untuk Kolom Antrian Baru (Pending)
        $pendingRentals = Borrowing::with(['user', 'book'])
                            ->where('status', 'pending')
                            ->latest()
                            ->take(5)
                            ->get();

        // 5. Data untuk Kolom Siswa Terlambat
        $lateReturns = Borrowing::with(['user', 'book'])
                            ->where('status', 'borrowed')
                            ->where('return_date', '<', now()) // Jika tanggal kembali lebih kecil dari HARI INI (berarti telat)
                            ->latest()
                            ->take(5)
                            ->get();

        // 6. Data untuk Kolom Buku Terpopuler (Berdasarkan jumlah dipinjam)
        $topBooks = Book::with('category')
                        ->withCount('borrowings') // Menghitung relasi ke tabel borrowings
                        ->orderBy('borrowings_count', 'desc')
                        ->take(5)
                        ->get();

        return view('admin.dashboard', compact(
            'totalBooks', 'totalUsers', 'totalRentals', 'activeRentals',
            'chartLabels', 'chartData', 'selectedMonth',
            'catLabels', 'catTotals', 
            'pendingRentals', 'lateReturns', 'topBooks' // Data baru dikirim ke view
        ));
    }

    /**
     * 2. MANAJEMEN KATEGORI
     */
    public function categories(Request $request)
    {
        $search = $request->query('search');

        $categories = Category::withCount('books')
            ->when($search, function($query, $search) {
                return $query->where('name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(8) 
            ->withQueryString(); 

        return view('admin.categories.index', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories,name|max:50'
        ], [
            'name.unique' => 'Gagal! Kategori "' . $request->name . '" sudah ada.'
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return back()->with('success', 'Kategori baru berhasil ditambahkan!');
    }

    public function updateCategory(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $id
        ], [
            'name.unique' => 'Gagal! Nama kategori ini sudah digunakan.'
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return redirect()->back()->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroyCategory($id)
    {
        $category = Category::findOrFail($id);
        if ($category->books()->count() > 0) {
            return back()->with('error', 'Gagal: Kategori ini masih digunakan oleh beberapa buku.');
        }
        $category->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    /**
     * 3. MANAJEMEN DATA BUKU (CRUD + SEARCH)
     */
    public function index(Request $request) {
        $search = $request->input('search');
        $query = Book::with('category');

        if ($search) {
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
        }

        $books = $query->latest()->get();
        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.books.create', compact('categories'));
    }

   public function store(Request $request) {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'author' => 'required',
            'publisher' => 'required',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'year' => 'required|integer', // Jika ada
            'rack' => 'required|string|max:50', // <--- TAMBAHKAN INI
            'stock' => 'required|integer|min:0',
            'cover' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $validated['slug'] = Str::slug($request->title);
        Book::create($validated);
        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $categories = Category::all();
        return view('admin.books.edit', compact('book', 'categories'));
    }

   public function update(Request $request, $id) {
        $book = Book::findOrFail($id);
        
        $validated = $request->validate([
            'title' => 'required|max:255', 
            'author' => 'required', 
            'publisher' => 'required',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'year' => 'required|integer|min:1900|max:' . date('Y'), // Validasi Tahun
            'rack' => 'required|string|max:50', // Validasi Rak
            'stock' => 'required|integer|min:0',
            'cover' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Kalau Admin upload cover baru, hapus cover lama di storage
        if ($request->hasFile('cover')) {
            if ($book->cover) Storage::disk('public')->delete($book->cover);
            $validated['cover'] = $request->file('cover')->store('covers', 'public');
        }

        // Simpan semua perubahan
        $book->update($validated);
        return redirect()->route('admin.books.index')->with('success', 'Data buku berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        if ($book->cover) Storage::disk('public')->delete($book->cover);
        $book->delete();
        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil dihapus!');
    }

    /**
     * 4. MANAJEMEN TRANSAKSI (Sirkulasi)
     */
    public function rentals(Request $request)
    {
        $search = $request->input('search');

        // Untuk tabel kecil Pending
        $pendingRentals = Borrowing::with(['user', 'book'])
                            ->where('status', 'pending')
                            ->latest()
                            ->get();

        // Untuk tabel besar Active/Returned
        $query = Borrowing::with(['user', 'book'])->where('status', 'borrowed');

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('book', function($bookQuery) use ($search) {
                    $bookQuery->where('title', 'like', "%{$search}%");
                });
            });
        }

        $activeBorrowings = $query->latest()
                            ->paginate(10, ['*'], 'active_page')
                            ->withQueryString();

        return view('admin.rentals.index', compact('pendingRentals', 'activeBorrowings'));
    }

    public function approveRental($id) {
        $borrow = Borrowing::findOrFail($id);
        $book = $borrow->book;

        if ($book->stock < 1) {
            return back()->with('error', 'Gagal: Stok buku tidak mencukupi.');
        }

        $borrow->update([
            'status' => 'borrowed',
            'borrow_date' => now(),
            'return_date' => now()->addDays(7)
        ]);

        $book->decrement('stock');
        return redirect()->back()->with('success', 'Peminjaman disetujui!');
    }

    public function rejectRental($id) {
        Borrowing::findOrFail($id)->update(['status' => 'rejected']);
        return redirect()->back()->with('success', 'Permintaan peminjaman ditolak.');
    }

    public function returnBook($id)
    {
        $borrowing = Borrowing::findOrFail($id);
        if ($borrowing->status === 'returned') {
            return back()->with('error', 'Buku ini sudah dikembalikan.');
        }

        $finePerDay = 1000;
        $actualReturn = now();
        $dueDate = Carbon::parse($borrowing->return_date);
        $fine = 0;

        if ($actualReturn->gt($dueDate)) {
            $daysLate = $actualReturn->diffInDays($dueDate);
            $fine = $daysLate * $finePerDay;
        }

        $borrowing->update([
            'status' => 'returned',
            'actual_return_date' => $actualReturn,
            'fine' => $fine
        ]);

        $borrowing->book->increment('stock');
        return back()->with('success', "Buku kembali! " . ($fine > 0 ? "Denda: Rp " . number_format($fine) : "Tepat waktu."));
    }

    /**
     * 5. KELOLA ANGGOTA & ULASAN
     */
    public function users(Request $request)
    {
        $search = $request->input('search');
        $query = User::where('usertype', 'user');

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(10)->withQueryString();
        return view('admin.users.index', compact('users'));
    }

    public function destroyUser($id)
    {
        User::findOrFail($id)->delete();
        return back()->with('success', 'Data anggota berhasil dihapus.');
    }

    public function reviews(Request $request) {
        $search = $request->input('search');
        $query = Review::with(['user', 'book']);

        if ($search) {
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhere('comment', 'like', "%{$search}%");
        }

        $reviews = $query->latest()->paginate(10)->withQueryString();
        return view('admin.reviews', compact('reviews'));
    }

    public function destroyReview($id) {
        Review::findOrFail($id)->delete();
        return back()->with('success', 'Ulasan pembaca berhasil dihapus.');
    }

    /**
     * 6. FITUR CETAK LAPORAN
     */
    public function printBooks()
    {
        $books = Book::with('category')->get();
        return view('admin.books.print', compact('books'));
    }

    public function printRentals()
    {
        $rentals = Borrowing::with(['user', 'book'])
                    ->whereIn('status', ['borrowed', 'returned'])
                    ->latest()->get();
        return view('admin.rentals.print', compact('rentals'));
    }

    public function updateUserClass(Request $request, $id)
    {
        $request->validate([
            'class' => 'required|string|max:50'
        ]);

        $user = User::findOrFail($id);
        $user->update([
            'class' => $request->class
        ]);

        return back()->with('success', 'Kelas siswa berhasil diperbarui!');
    }
    
}