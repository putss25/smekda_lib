@extends('layouts.student')

@section('content')

    {{-- CSS FIX UNTUK RENDERING SMOOTH --}}
    <style>
        .smooth-clip { isolation: isolate; }
        .smooth-img {
            -webkit-backface-visibility: hidden;
            backface-visibility: hidden;
            transform: translateZ(0);
        }
        .fade-out-card {
            opacity: 0;
            transform: scale(0.9);
            transition: all 0.5s ease;
        }
        /* Style Pagination Agar Mewah */
        .pagination-container nav div:first-child { display: none; }
        .pagination-container nav span, .pagination-container nav a {
            border-radius: 1rem !important;
            margin: 0 4px;
            font-weight: 900;
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 0.1em;
        }
    </style>

    {{-- HEADER HALAMAN --}}
    <div class="mb-12 flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div class="flex items-center gap-5">
            <div class="w-2 h-14 bg-orange-600 rounded-full shadow-lg shadow-orange-600/20"></div>
            <div>
                <h1 class="text-4xl font-black text-slate-900 tracking-tighter italic uppercase">
                    Rak <span class="text-orange-600">Simpanan</span>
                </h1>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.3em] mt-1">
                    Koleksi buku pilihan yang Anda simpan untuk dibaca nanti
                </p>
            </div>
        </div>

        <div class="bg-white px-6 py-3 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-3">
            <span class="text-slate-400 font-bold text-xs uppercase tracking-widest">Total Simpanan:</span>
            <span id="total-count" class="bg-orange-600 text-white font-black text-xs px-3 py-1 rounded-lg shadow-md shadow-orange-600/20">
                {{ $wishlists->total() }} Buku {{-- Menggunakan total() untuk data terpaginasi --}}
            </span>
        </div>
    </div>

    {{-- KONTEN UTAMA --}}
    <div id="wishlist-container">
        @if($wishlists->isNotEmpty())
            {{-- FIX: GRID DIUBAH MENJADI 6 KOLOM --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-6 mb-16" id="wishlist-grid">
                @foreach($wishlists as $wish)
                    @php $book = $wish->book; @endphp
                    <div class="group relative h-full" id="book-card-{{ $book->id }}">
                        <div class="bg-white rounded-[2.5rem] p-4 sm:p-5 shadow-xl shadow-slate-200/50 border border-slate-100 flex flex-col h-full transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-orange-900/10 ring-1 ring-white">
                            
                            {{-- 3D BOOK COVER --}}
                            <div class="relative h-56 md:h-64 w-[80%] mx-auto mb-6 mt-4 rounded-[4px_12px_12px_4px] shadow-[8px_8px_15px_rgba(0,0,0,0.15),inset_4px_0_10px_rgba(0,0,0,0.05)] transition-transform duration-500 group-hover:-rotate-3 group-hover:scale-105 z-10 before:absolute before:inset-0 before:w-[15px] before:bg-gradient-to-r before:from-white/60 before:via-white/0 before:to-black/30 before:rounded-[4px_0_0_4px] before:z-20 after:absolute after:top-[1.5%] after:bottom-[1.5%] after:-right-[5px] after:w-[5px] after:bg-gradient-to-b after:from-[#e5e7eb] after:via-[#ffffff] after:to-[#e5e7eb] after:rounded-[0_3px_3px_0] after:-z-10 after:shadow-[inset_-1px_0_2px_rgba(0,0,0,0.1),1px_1px_3px_rgba(0,0,0,0.15)]">
                                
                                <button type="button"
                                        onclick="removeFromWishlist(this, {{ $book->id }})"
                                        class="absolute -top-3 -left-3 z-30 w-10 h-10 bg-orange-600 text-white rounded-full flex items-center justify-center transition-all shadow-xl shadow-orange-900/40 hover:bg-slate-900 active:scale-90 ring-2 ring-white"
                                        title="Hapus dari simpanan">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                                        <path fill-rule="evenodd" d="M16.5 4.478v.227a48.816 48.816 0 013.878.512.75.75 0 11-.256 1.478l-.209-.035-1.005 13.07a3 3 0 01-2.991 2.77H8.084a3 3 0 01-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 01-.256-1.478A48.567 48.567 0 017.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 013.369 0c1.603.051 2.815 1.387 2.815 2.951zm-6.136-1.452a51.196 51.196 0 013.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 00-6 0v-.113c0-.794.609-1.428 1.364-1.452zm-.355 5.945a.75.75 0 10-1.5.058l.347 9a.75.75 0 101.499-.058l-.346-9zm5.48.058a.75.75 0 10-1.498-.058l-.347 9a.75.75 0 001.5.058l.345-9z" clip-rule="evenodd" />
                                    </svg>
                                </button>

                                <a href="{{ route('books.detail', $book->id) }}" class="block w-full h-full rounded-[4px_12px_12px_4px] overflow-hidden bg-slate-100">
                                    <img src="{{ $book->cover ? asset('storage/' . $book->cover) : 'https://via.placeholder.com/300x400' }}"
                                         class="w-full h-full object-cover">
                                </a>

                                <span class="absolute -bottom-3 -right-3 bg-slate-900 text-white text-[8px] font-black px-3 py-1.5 rounded-xl border border-white/20 uppercase tracking-widest z-30 shadow-lg ring-2 ring-white">
                                    {{ $book->category->name ?? 'Umum' }}
                                </span>
                            </div>
                            
                            {{-- DETAILS --}}
                            <div class="px-2 flex-1 flex flex-col text-center">
                                <h3 class="font-black text-slate-800 text-sm leading-tight mb-2 uppercase">{{ $book->title }}</h3>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4 italic truncate">{{ $book->author }}</p>
                                
                                <div class="mt-auto flex flex-col pt-4 border-t border-dashed border-slate-100">
                                    <span class="text-[9px] font-black uppercase tracking-tighter mb-3 {{ $book->stock > 0 ? 'text-emerald-500' : 'text-red-500' }}">
                                        {{ $book->stock > 0 ? 'Tersedia: ' . $book->stock . ' Unit' : 'Stok Habis' }}
                                    </span>
                                    <a href="{{ route('books.detail', $book->id) }}" class="block w-full py-2.5 bg-orange-50 text-orange-600 hover:bg-orange-600 hover:text-white text-[10px] font-black uppercase tracking-[0.2em] rounded-xl hover:shadow-lg hover:shadow-orange-500/30 transition-all active:scale-95">Detail Buku</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- TOMBOL LOAD MORE --}}
            @if($wishlists instanceof \Illuminate\Pagination\LengthAwarePaginator && $wishlists->hasMorePages())
                <div id="load-more-container" class="flex justify-center pb-20">
                    <button type="button" id="load-more-btn" data-next-page="{{ $wishlists->nextPageUrl() }}" 
                            class="flex items-center gap-3 bg-slate-900 text-white px-10 py-4 rounded-[2rem] font-black text-[10px] uppercase tracking-[0.2em] shadow-xl hover:bg-orange-600 hover:shadow-orange-900/30 transition-all active:scale-95 group">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover:animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                        Tampilkan Lebih Banyak
                    </button>
                </div>
            @endif

        @else
            <div id="empty-state" class="py-32 text-center bg-white rounded-[4rem] border-4 border-dashed border-slate-100 shadow-inner">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" class="w-32 h-32 mb-8 mx-auto opacity-20 text-slate-900">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                </svg>
                <h3 class="text-2xl font-black text-slate-900 tracking-tighter uppercase italic mb-4">Rak Simpanan Anda Kosong</h3>
                <p class="text-slate-400 text-xs font-bold uppercase tracking-widest max-sm mx-auto leading-relaxed mb-10">Anda belum menyimpan buku apapun atau pencarian tidak ditemukan.</p>
                <a href="{{ route('dashboard') }}" class="inline-flex items-center px-10 py-4 bg-slate-900 text-white rounded-2xl font-black uppercase text-xs tracking-widest hover:bg-orange-600 transition-all shadow-xl active:scale-95">Cari Buku Sekarang</a>
            </div>
        @endif
    </div>

    {{-- Hidden Empty State Template --}}
    <div id="empty-state-template" class="hidden py-32 text-center bg-white rounded-[4rem] border-4 border-dashed border-slate-100 shadow-inner">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" class="w-32 h-32 mb-8 mx-auto opacity-20 text-slate-900">
          <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
        </svg>
        <h3 class="text-2xl font-black text-slate-900 tracking-tighter uppercase italic mb-4">Rak Simpanan Anda Kosong</h3>
        <p class="text-slate-400 text-xs font-bold uppercase tracking-widest max-w-sm mx-auto leading-relaxed mb-10">Anda baru saja mengosongkan rak Anda.</p>
        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-10 py-4 bg-slate-900 text-white rounded-2xl font-black uppercase text-xs tracking-widest hover:bg-orange-600 transition-all shadow-xl active:scale-95">Cari Buku Sekarang</a>
    </div>

@endsection

<script>
// --- LOGIKA REMOVE WISHLIST (TETAP SAMA) ---
function removeFromWishlist(btn, bookId) {
    fetch(`/wishlist/${bookId}/toggle`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'removed') {
            const card = document.getElementById(`book-card-${bookId}`);
            card.classList.add('fade-out-card');

            setTimeout(() => {
                card.remove();

                // Update Angka Total di Header (Pakai teks total dari database)
                const totalSpan = document.getElementById('total-count');
                if (totalSpan) {
                    let currentTotal = parseInt(totalSpan.innerText);
                    totalSpan.innerText = (currentTotal - 1) + " Buku";
                }

                const grid = document.getElementById('wishlist-grid');
                if (grid && grid.children.length === 0) {
                    // Jika halaman ini kosong, refresh untuk memuat data dari halaman sebelumnya/empty state
                    location.reload();
                }
            }, 500);

            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'info',
                title: 'Buku dihapus dari rak',
                showConfirmButton: false,
                timer: 2000,
                background: '#1e293b',
                color: '#fff'
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire('Error', 'Gagal memproses penghapusan.', 'error');
    });
}

// --- LOGIKA LOAD MORE AJAX ---
document.addEventListener('click', function (e) {
    const loadMoreBtn = e.target.closest('#load-more-btn');
    if (loadMoreBtn) {
        e.preventDefault();
        const url = loadMoreBtn.getAttribute('data-next-page');
        if (!url) return;

        // Ubah tampilan tombol jadi loading
        const originalText = loadMoreBtn.innerHTML;
        loadMoreBtn.innerHTML = `
            <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Sedang Memuat...
        `;
        loadMoreBtn.disabled = true;
        loadMoreBtn.classList.add('cursor-not-allowed', 'opacity-80');

        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                
                // Ambil buku-buku baru dari respon HTML
                const newBooks = doc.querySelectorAll('#wishlist-grid > .group');
                const bookGrid = document.getElementById('wishlist-grid');
                
                // Masukkan buku baru ke dalam grid
                newBooks.forEach(book => {
                    book.classList.add('animate-fade-in-down');
                    bookGrid.appendChild(book);
                });

                // Update tombol Load More jika masih ada halaman berikutnya
                const newLoadMore = doc.getElementById('load-more-btn');
                if (newLoadMore && newLoadMore.getAttribute('data-next-page')) {
                    loadMoreBtn.setAttribute('data-next-page', newLoadMore.getAttribute('data-next-page'));
                    loadMoreBtn.innerHTML = originalText;
                    loadMoreBtn.disabled = false;
                    loadMoreBtn.classList.remove('cursor-not-allowed', 'opacity-80');
                } else {
                    document.getElementById('load-more-container').style.display = 'none';
                }
            })
            .catch(error => {
                console.error('Error Load More:', error);
                loadMoreBtn.innerHTML = originalText;
                loadMoreBtn.disabled = false;
                loadMoreBtn.classList.remove('cursor-not-allowed', 'opacity-80');
            });
    }
});
</script>