<?php

namespace App\Http\Controllers\admin; // Sesuaikan dengan nama folder 'admin' kamu

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookController extends Controller
{
    /**
     * TAMPILKAN SEMUA BUKU (+ LOGIKA SEARCH)
     */
 public function index(Request $request)
{
    // 1. Ambil kata kunci dari input name="search" di form
    $search = $request->input('search');

    // 2. Mulai query buku dengan relasi kategori
    $query = Book::with('category');

    // 3. Jika ada input pencarian, lakukan filter
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('author', 'like', "%{$search}%")
              ->orWhere('publisher', 'like', "%{$search}%");
        });
    }

    // 4. UBAH DI SINI: Gunakan paginate() dan withQueryString()
    // Angka 10 berarti akan menampilkan 10 buku per halaman
    $books = $query->latest()->paginate(10)->withQueryString();

    // 5. Kirim data ke view
    return view('admin.books.index', compact('books'));
}
    /**
     * FORM TAMBAH BUKU
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.books.create', compact('categories'));
    }

    /**
     * SIMPAN BUKU BARU
     */
   public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'year' => 'nullable|integer|min:1900|max:'.date('Y'),
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer|min:0',
            'cover' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'description' => 'nullable|string',
        ]);

        $data = $request->all();

        // --- TAMBAHAN KODE UNTUK SLUG ---
        // Membuat slug otomatis dari judul buku (contoh: "Buku Pintar" menjadi "buku-pintar")
        $data['slug'] = \Illuminate\Support\Str::slug($request->title);

        // Handle Upload Cover
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Book::create($data);

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil ditambahkan ke koleksi!');
    }
    /**
     * FORM EDIT BUKU
     */
    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $categories = Category::all();
        return view('admin.books.edit', compact('book', 'categories'));
    }

    /**
     * UPDATE DATA BUKU
     */
    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255', // <-- Tambahan
            'publisher' => 'required|string|max:255', // <-- Tambahan
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer|min:0',
            'cover' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'year' => 'nullable|integer|min:1900|max:'.date('Y'),
        ]);

        $data = $request->all();

        if ($request->hasFile('cover')) {
            // Hapus cover lama jika ada
            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $book->update($data);

        return redirect()->route('admin.books.index')->with('success', 'Data buku berhasil diperbarui!');
    }

    /**
     * HAPUS BUKU
     */
    public function destroy($id)
    {
        $book = Book::findOrFail($id);

        // Hapus file cover dari storage
        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }

        $book->delete();

        return redirect()->route('admin.books.index')->with('success', 'Buku telah dihapus secara permanen.');
    }

    /**
     * CETAK LAPORAN (OPSIONAL)
     */
    public function print()
    {
        $books = Book::with('category')->get();
        return view('admin.books.print', compact('books'));
    }
}
