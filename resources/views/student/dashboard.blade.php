@extends('layouts.student')

@section('content')

    {{-- CSS FIX UNTUK RENDERING SMOOTH & SLIDE KATEGORI --}}
    <style>
        .smooth-clip { isolation: isolate; }
        .smooth-img {
            -webkit-backface-visibility: hidden;
            backface-visibility: hidden;
            transform: translateZ(0);
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
            scroll-snap-type: x mandatory;
            user-select: none;
        }
        .category-pill { scroll-snap-align: start; }
        .ajax-loading {
            opacity: 0.4;
            pointer-events: none;
            transition: all 0.3s ease;
        }
    </style>

    {{-- 2. HERO BANNER (AUTO-SLIDE) --}}
    <div class="relative h-[350px] rounded-[3rem] overflow-hidden mb-16 shadow-2xl bg-slate-950 group">
        <div class="hero-slide absolute inset-0 transition-opacity duration-1000 opacity-100">
            <div class="absolute inset-0 z-0">
                <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&q=80&w=2000"
                     class="w-full h-full object-cover opacity-40 transition-transform duration-1000 group-hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-r from-black via-black/40 to-transparent"></div>
            </div>
            <div class="relative z-10 h-full flex flex-col justify-center px-12 md:px-16">
                <span class="text-orange-500 font-black text-xs uppercase tracking-[0.4em] mb-4">E-Library SMKN 2</span>
                <h1 class="text-4xl md:text-6xl font-black text-white mb-4 tracking-tighter leading-tight italic uppercase">
                    DISCOVER <br> <span class="text-orange-500">KNOWLEDGE</span>
                </h1>
                <p class="text-slate-300 mb-10 max-w-md text-xs md:text-sm leading-relaxed font-medium">
                    Temukan ribuan koleksi literasi digital terbaik untuk mengasah keterampilanmu di era industri 4.0.
                </p>
                <div class="flex gap-4">
                    <a href="#all-collection" class="inline-flex items-center gap-2 bg-orange-600 text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-orange-500 transition-all shadow-xl shadow-orange-900/40 group/btn active:scale-95">
                        <span>Mulai Menjelajah</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="hero-slide absolute inset-0 transition-opacity duration-1000 opacity-0">
            <div class="absolute inset-0 z-0">
                <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&q=80&w=2000"
                     class="w-full h-full object-cover opacity-40">
                <div class="absolute inset-0 bg-gradient-to-r from-black via-black/40 to-transparent"></div>
            </div>
            <div class="relative z-10 h-full flex flex-col justify-center px-12 md:px-16">
                <span class="text-blue-500 font-black text-xs uppercase tracking-[0.4em] mb-4">Trending Now</span>
                <h1 class="text-4xl md:text-6xl font-black text-white mb-4 tracking-tighter leading-tight italic uppercase">
                    BUKU <br> <span class="text-blue-500">TERPOPULER</span>
                </h1>
                <p class="text-slate-300 mb-10 max-w-md text-xs md:text-sm leading-relaxed font-medium">
                    Temukan deretan buku yang paling banyak dipinjam dan dibaca oleh siswa SMEKDA. Jangan sampai ketinggalan tren literasi saat ini!
                </p>
                <div class="flex gap-4">
                    <a href="#most-read" class="inline-flex items-center gap-2 bg-blue-600 text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-blue-500 transition-all shadow-xl shadow-blue-900/40 group/btn active:scale-95">
                        <span>Jelajahi Most Read</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="hero-slide absolute inset-0 transition-opacity duration-1000 opacity-0">
            <div class="absolute inset-0 z-0">
                <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&q=80&w=2000"
                     class="w-full h-full object-cover opacity-40">
                <div class="absolute inset-0 bg-gradient-to-r from-black via-black/40 to-transparent"></div>
            </div>
            <div class="relative z-10 h-full flex flex-col justify-center px-12 md:px-16">
                <span class="text-emerald-500 font-black text-xs uppercase tracking-[0.4em] mb-4">Fresh Collection</span>
                <h1 class="text-4xl md:text-6xl font-black text-white mb-4 tracking-tighter leading-tight italic uppercase">
                    KOLEKSI <br> <span class="text-emerald-500">TERBARU</span>
                </h1>
                <p class="text-slate-300 mb-10 max-w-md text-xs md:text-sm leading-relaxed font-medium">
                    Buku-buku baru saja mendarat di rak digital SMEKDA! Jadilah yang pertama mengeksplorasi ilmu dan cerita paling segar minggu ini.
                </p>
                <div class="flex gap-4">
                    <a href="#new-arrival" class="inline-flex items-center gap-2 bg-emerald-600 text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-emerald-500 transition-all shadow-xl shadow-emerald-900/40 group/btn active:scale-95">
                        <span>Lihat New Arrival</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-20 flex gap-2">
            <div class="hero-dot w-8 h-1.5 rounded-full bg-white transition-all duration-500"></div>
            <div class="hero-dot w-3 h-1.5 rounded-full bg-white/30 transition-all duration-500"></div>
            <div class="hero-dot w-3 h-1.5 rounded-full bg-white/30 transition-all duration-500"></div>
        </div>
    </div>

    {{-- SECTION: PREMIUM CATEGORY FILTER --}}
    <div class="mb-14">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center gap-4">
                <div class="w-2 h-10 bg-orange-600 rounded-full shadow-lg shadow-orange-600/30"></div>
                <div>
                    <h2 class="text-2xl font-black text-slate-900 tracking-tighter uppercase italic">Eksplorasi <span class="text-orange-600">Genre</span></h2>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em]">Klik dan geser untuk melihat kategori lainnya</p>
                </div>
            </div>
            @if(request('category') || request('search'))
                <button onclick="filterCategory(this, '')" class="bg-slate-100 text-slate-600 px-5 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-orange-600 hover:text-white transition-all shadow-sm">
                    Reset Filter
                </button>
            @endif
        </div>

        <div id="category-container" class="flex overflow-x-auto gap-5 pb-6 no-scrollbar -mx-2 px-2 cursor-grab active:cursor-grabbing">
            <button onclick="filterCategory(this, '')"
                    class="category-pill flex-shrink-0 min-w-[140px] p-5 rounded-[2rem] transition-all duration-300 active:scale-95 border-2
                    {{ !request('category') ? 'bg-slate-900 border-slate-900 text-white shadow-2xl shadow-slate-900/40 translate-y-[-4px]' : 'bg-white border-slate-100 text-slate-400 hover:border-orange-500 hover:text-orange-600 shadow-sm' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8 mb-3 mx-auto opacity-90"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 7.125C2.25 6.504 2.754 6 3.375 6h6c.621 0 1.125.504 1.125 1.125v3.75c0 .621-.504 1.125-1.125 1.125h-6a1.125 1.125 0 0 1-1.125-1.125v-3.75ZM14.25 8.625c0-.621.504-1.125 1.125-1.125h5.25c.621 0 1.125.504 1.125 1.125v8.25c0 .621-.504 1.125-1.125 1.125h-5.25a1.125 1.125 0 0 1-1.125-1.125v-8.25ZM3.75 16.125c0-.621.504-1.125 1.125-1.125h5.25c.621 0 1.125.504 1.125 1.125v2.25c0 .621-.504 1.125-1.125 1.125h-5.25a1.125 1.125 0 0 1-1.125-1.125v-2.25Z" /></svg>
                <span class="text-[11px] font-black uppercase tracking-widest block">Semua</span>
            </button>

            @foreach($categories as $cat)
            <button onclick="filterCategory(this, '{{ $cat->id }}')"
                    class="category-pill flex-shrink-0 min-w-[140px] p-5 rounded-[2rem] transition-all duration-300 active:scale-95 border-2
                    {{ request('category') == $cat->id ? 'bg-orange-600 border-orange-600 text-white shadow-2xl shadow-orange-600/40 translate-y-[-4px]' : 'bg-white border-slate-100 text-slate-400 hover:border-orange-500 hover:text-orange-600 shadow-sm' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8 mb-3 mx-auto opacity-90"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581a2.25 2.25 0 0 0 3.182 0l4.318-4.318a2.25 2.25 0 0 0 0-3.182L11.159 3.659A2.25 2.25 0 0 0 9.568 3Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" /></svg>
                <span class="text-[11px] font-black uppercase tracking-widest block">{{ $cat->name }}</span>
            </button>
            @endforeach
        </div>
    </div>

    {{-- 3. TOP RATED SECTION --}}
    @if(!request('search') && !request('category') && $topRatedBooks->isNotEmpty())
    <div id="top-rated" class="mb-20 scroll-mt-24">
        <div class="flex items-center gap-4 mb-10">
            <div class="w-1.5 h-10 bg-amber-400 rounded-full shadow-lg shadow-amber-400/20"></div>
            <div>
                <h2 class="text-3xl font-black text-slate-800 tracking-tight italic uppercase">Top <span class="text-amber-500">Rated</span></h2>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Koleksi buku dengan ulasan terbaik</p>
            </div>
        </div>
        
        {{-- GRID 6 KOLOM --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-6">
            @foreach($topRatedBooks as $book)
                <div class="group relative h-full">
                    <div class="bg-white rounded-[2.5rem] p-4 sm:p-5 shadow-xl shadow-slate-200/50 border border-slate-100 flex flex-col h-full transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-amber-900/10 ring-1 ring-white">
                        
                        {{-- 3D BOOK COVER --}}
                        <div class="relative h-48 sm:h-56 w-[80%] mx-auto mb-6 mt-4 rounded-[4px_12px_12px_4px] shadow-[8px_8px_15px_rgba(0,0,0,0.15),inset_4px_0_10px_rgba(0,0,0,0.05)] transition-transform duration-500 group-hover:-rotate-3 group-hover:scale-105 z-10 before:absolute before:inset-0 before:w-[15px] before:bg-gradient-to-r before:from-white/60 before:via-white/0 before:to-black/30 before:rounded-[4px_0_0_4px] before:z-20 after:absolute after:top-[1.5%] after:bottom-[1.5%] after:-right-[5px] after:w-[5px] after:bg-gradient-to-b after:from-[#e5e7eb] after:via-[#ffffff] after:to-[#e5e7eb] after:rounded-[0_3px_3px_0] after:-z-10 after:shadow-[inset_-1px_0_2px_rgba(0,0,0,0.1),1px_1px_3px_rgba(0,0,0,0.15)]">
                            
                            {{-- Rating Badge --}}
                            <div class="absolute -top-3 -right-3 z-30 bg-amber-400 text-slate-900 px-3 py-1.5 rounded-xl text-[10px] font-black flex items-center gap-1 shadow-lg ring-2 ring-white">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5"><path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" /></svg>
                                {{ $book->averageRating() }}
                            </div>

                            <a href="{{ route('books.detail', $book->id) }}" class="block w-full h-full rounded-[4px_12px_12px_4px] overflow-hidden bg-slate-100">
                                <img src="{{ $book->cover ? asset('storage/' . $book->cover) : 'https://via.placeholder.com/300x400' }}"
                                     class="w-full h-full object-cover">
                            </a>
                        </div>
                        
                        {{-- DETAILS --}}
                        <div class="px-2 flex-1 flex flex-col text-center">
                            <span class="text-[9px] font-black text-amber-600 uppercase tracking-widest mb-2 block italic">{{ $book->category->name ?? 'Umum' }}</span>
                            <h3 class="font-black text-slate-800 text-sm leading-tight mb-2 uppercase">{{ $book->title }}</h3>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-5 italic truncate">{{ $book->author }}</p>
                            
                            <div class="mt-auto pt-4 border-t border-dashed border-slate-100">
                                <a href="{{ route('books.detail', $book->id) }}" class="block w-full py-3 bg-slate-900 text-white text-[10px] font-black uppercase tracking-[0.2em] rounded-xl hover:bg-amber-500 hover:shadow-lg hover:shadow-amber-500/30 transition-all active:scale-95">Lihat Ulasan</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- 4. MOST READ SECTION --}}
    @if(!request('search') && !request('category'))
    <div id="most-read" class="mb-20 scroll-mt-24">
        <div class="flex items-center gap-4 mb-10">
            <div class="w-1.5 h-10 bg-blue-500 rounded-full"></div>
            <div>
                <h2 class="text-3xl font-black text-slate-800 tracking-tight italic uppercase">Most <span class="text-blue-600">Read</span></h2>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Koleksi Terpopuler Bulan Ini</p>
            </div>
        </div>
        
        {{-- GRID 6 KOLOM --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-6">
            @forelse($popularBooks as $book)
                <div class="group relative h-full">
                    <div class="bg-white rounded-[2.5rem] p-4 sm:p-5 shadow-xl shadow-slate-200/50 border border-slate-100 flex flex-col h-full transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-blue-900/10 ring-1 ring-white">
                        
                        {{-- 3D BOOK COVER --}}
                        <div class="relative h-48 sm:h-56 w-[80%] mx-auto mb-6 mt-4 rounded-[4px_12px_12px_4px] shadow-[8px_8px_15px_rgba(0,0,0,0.15),inset_4px_0_10px_rgba(0,0,0,0.05)] transition-transform duration-500 group-hover:-rotate-3 group-hover:scale-105 z-10 before:absolute before:inset-0 before:w-[15px] before:bg-gradient-to-r before:from-white/60 before:via-white/0 before:to-black/30 before:rounded-[4px_0_0_4px] before:z-20 after:absolute after:top-[1.5%] after:bottom-[1.5%] after:-right-[5px] after:w-[5px] after:bg-gradient-to-b after:from-[#e5e7eb] after:via-[#ffffff] after:to-[#e5e7eb] after:rounded-[0_3px_3px_0] after:-z-10 after:shadow-[inset_-1px_0_2px_rgba(0,0,0,0.1),1px_1px_3px_rgba(0,0,0,0.15)]">
                            
                            {{-- Wishlist Button --}}
                            <button type="button" onclick="toggleWishlist(this, {{ $book->id }})"
                                    class="absolute -top-3 -left-3 z-30 w-9 h-9 rounded-full flex items-center justify-center transition-all shadow-lg ring-2 ring-white {{ $book->isWishlistedBy(Auth::user()) ? 'bg-orange-600 text-white' : 'bg-white text-slate-400 hover:text-orange-600' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="{{ $book->isWishlistedBy(Auth::user()) ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                </svg>
                            </button>

                            <a href="{{ route('books.detail', $book->id) }}" class="block w-full h-full rounded-[4px_12px_12px_4px] overflow-hidden bg-slate-100">
                                <img src="{{ $book->cover ? asset('storage/' . $book->cover) : 'https://via.placeholder.com/300x400' }}"
                                     class="w-full h-full object-cover">
                            </a>

                            {{-- Rating Badge --}}
                            <div class="absolute -bottom-3 -right-3 z-30 bg-amber-400 text-slate-900 px-3 py-1.5 rounded-xl text-[10px] font-black flex items-center gap-1 shadow-lg ring-2 ring-white">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5"><path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" /></svg>
                                {{ $book->averageRating() }}
                            </div>
                        </div>

                        {{-- DETAILS --}}
                        <div class="px-2 flex-1 flex flex-col text-center">
                            <span class="text-[9px] font-black text-blue-600 uppercase tracking-widest mb-2 block italic">{{ $book->category->name ?? 'Umum' }}</span>
                            <h3 class="font-black text-slate-800 text-sm leading-tight mb-2 uppercase">{{ $book->title }}</h3>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4 italic truncate">{{ $book->author }}</p>
                            
                            <div class="mt-auto flex flex-col pt-4 border-t border-dashed border-slate-100">
                                <span class="text-[9px] font-black uppercase tracking-tighter mb-3 {{ $book->stock > 0 ? 'text-emerald-500' : 'text-red-500' }}">
                                    {{ $book->stock > 0 ? 'Tersedia: ' . $book->stock . ' Unit' : 'Stok Habis' }}
                                </span>
                                <a href="{{ route('books.detail', $book->id) }}" class="block w-full py-2.5 bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white text-[10px] font-black uppercase tracking-[0.2em] rounded-xl hover:shadow-lg hover:shadow-blue-500/30 transition-all active:scale-95">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 bg-slate-50 rounded-[2rem] border border-dashed border-slate-200 text-center text-slate-400 font-black uppercase tracking-widest text-[10px]">Belum ada rekomendasi populer</div>
            @endforelse
        </div>
    </div>
    @endif

    {{-- 5. NEW ARRIVALS SECTION (Filter Results) --}}
    <div id="new-arrival" class="mb-20 scroll-mt-24">
        <div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-4">
            <div class="flex items-center gap-4">
                <div class="w-1.5 h-10 bg-emerald-600 rounded-full shadow-lg shadow-emerald-400/20"></div>
                <div>
                    <h2 class="text-3xl font-black tracking-tight italic uppercase">
                        @if(request('search') || request('category'))
                            <span class="text-slate-900">Hasil</span> <span class="text-emerald-600">Filter</span>
                        @else
                            <span class="text-slate-900">New</span> <span class="text-emerald-600">Arrivals</span>
                        @endif
                    </h2>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">
                        @if(request('search')) Hasil pencarian: "{{ request('search') }}"
                        @elseif(request('category')) Menampilkan genre pilihan Anda
                        @else Koleksi terbaru siap menemani hari-harimu @endif
                    </p>
                </div>
            </div>
        </div>

        {{-- GRID 6 KOLOM --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-6">
            @forelse($recentBooks as $book)
                <div class="group relative h-full">
                    <div class="bg-white rounded-[2.5rem] p-4 sm:p-5 shadow-xl shadow-slate-200/50 border border-slate-100 flex flex-col h-full transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-emerald-900/10 ring-1 ring-white">
                        
                        {{-- 3D BOOK COVER --}}
                        <div class="relative h-48 sm:h-56 w-[80%] mx-auto mb-6 mt-4 rounded-[4px_12px_12px_4px] shadow-[8px_8px_15px_rgba(0,0,0,0.15),inset_4px_0_10px_rgba(0,0,0,0.05)] transition-transform duration-500 group-hover:-rotate-3 group-hover:scale-105 z-10 before:absolute before:inset-0 before:w-[15px] before:bg-gradient-to-r before:from-white/60 before:via-white/0 before:to-black/30 before:rounded-[4px_0_0_4px] before:z-20 after:absolute after:top-[1.5%] after:bottom-[1.5%] after:-right-[5px] after:w-[5px] after:bg-gradient-to-b after:from-[#e5e7eb] after:via-[#ffffff] after:to-[#e5e7eb] after:rounded-[0_3px_3px_0] after:-z-10 after:shadow-[inset_-1px_0_2px_rgba(0,0,0,0.1),1px_1px_3px_rgba(0,0,0,0.15)]">
                            
                            {{-- Wishlist Button --}}
                            <button type="button" onclick="toggleWishlist(this, {{ $book->id }})"
                                    class="absolute -top-3 -left-3 z-30 w-9 h-9 rounded-full flex items-center justify-center transition-all shadow-lg ring-2 ring-white {{ $book->isWishlistedBy(Auth::user()) ? 'bg-orange-600 text-white' : 'bg-white text-slate-400 hover:text-orange-600' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="{{ $book->isWishlistedBy(Auth::user()) ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                </svg>
                            </button>

                            <a href="{{ route('books.detail', $book->id) }}" class="block w-full h-full rounded-[4px_12px_12px_4px] overflow-hidden bg-slate-100">
                                <img src="{{ $book->cover ? asset('storage/' . $book->cover) : 'https://via.placeholder.com/300x400' }}"
                                     class="w-full h-full object-cover">
                            </a>

                            {{-- Rating Badge --}}
                            <div class="absolute -bottom-3 -right-3 z-30 bg-amber-400 text-slate-900 px-3 py-1.5 rounded-xl text-[10px] font-black flex items-center gap-1 shadow-lg ring-2 ring-white">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5"><path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" /></svg>
                                {{ $book->averageRating() }}
                            </div>
                        </div>

                        {{-- DETAILS --}}
                        <div class="px-2 flex-1 flex flex-col text-center">
                            <span class="text-[9px] font-black text-emerald-600 uppercase tracking-widest mb-2 block italic">{{ $book->category->name ?? 'Umum' }}</span>
                            <h3 class="font-black text-slate-800 text-sm leading-tight mb-2 uppercase">{{ $book->title }}</h3>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4 italic truncate">{{ $book->author }}</p>
                            
                            <div class="mt-auto flex flex-col pt-4 border-t border-dashed border-slate-100">
                                <span class="text-[9px] font-black uppercase tracking-tighter mb-3 {{ $book->stock > 0 ? 'text-emerald-500' : 'text-red-500' }}">
                                    {{ $book->stock > 0 ? 'Tersedia: ' . $book->stock . ' Unit' : 'Stok Habis' }}
                                </span>
                                <a href="{{ route('books.detail', $book->id) }}" class="block w-full py-2.5 bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white text-[10px] font-black uppercase tracking-[0.2em] rounded-xl hover:shadow-lg hover:shadow-emerald-500/30 transition-all active:scale-95">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-24 text-center bg-white rounded-[3rem] border-4 border-dashed border-slate-100 shadow-inner">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" class="w-20 h-20 mb-6 mx-auto opacity-20 text-slate-900"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18c-2.305 0-4.408.867-6 2.292m0-14.25v14.25" /></svg>
                    <h3 class="text-xl font-black text-slate-900 uppercase italic mb-2">Buku Tidak Ditemukan</h3>
                    <p class="text-slate-400 text-xs font-bold uppercase tracking-widest max-w-xs mx-auto leading-relaxed">Pilih kategori lain atau reset filter untuk melihat koleksi kami kembali.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- 6. EXPLORE COLLECTION SECTION (TARGET LOAD MORE) --}}
    @if(!request('search') && !request('category'))
    <div id="all-collection" class="scroll-mt-24 pt-10 border-t border-slate-100 mb-20">
        <div class="flex items-center gap-4 mb-10">
            <div class="w-1.5 h-10 bg-orange-500 rounded-full shadow-lg shadow-slate-400/20"></div>
            <div>
                <h2 class="text-3xl font-black text-slate-800 tracking-tight italic uppercase">Explore <span class="text-orange-600">Collection</span></h2>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Katalog lengkap pilar ilmu pengetahuan SMEKDA</p>
            </div>
        </div>

        {{-- GRID 6 KOLOM --}}
        <div id="book-grid-container" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-6 mb-16">
            @foreach($allBooks as $book)
                <div class="group relative h-full">
                    <div class="bg-white rounded-[2.5rem] p-4 sm:p-5 shadow-xl shadow-slate-200/50 border border-slate-100 flex flex-col h-full transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-orange-900/10 ring-1 ring-white">
                        
                        {{-- 3D BOOK COVER --}}
                        <div class="relative h-48 sm:h-56 w-[80%] mx-auto mb-6 mt-4 rounded-[4px_12px_12px_4px] shadow-[8px_8px_15px_rgba(0,0,0,0.15),inset_4px_0_10px_rgba(0,0,0,0.05)] transition-transform duration-500 group-hover:-rotate-3 group-hover:scale-105 z-10 before:absolute before:inset-0 before:w-[15px] before:bg-gradient-to-r before:from-white/60 before:via-white/0 before:to-black/30 before:rounded-[4px_0_0_4px] before:z-20 after:absolute after:top-[1.5%] after:bottom-[1.5%] after:-right-[5px] after:w-[5px] after:bg-gradient-to-b after:from-[#e5e7eb] after:via-[#ffffff] after:to-[#e5e7eb] after:rounded-[0_3px_3px_0] after:-z-10 after:shadow-[inset_-1px_0_2px_rgba(0,0,0,0.1),1px_1px_3px_rgba(0,0,0,0.15)]">
                            
                            {{-- Wishlist Button --}}
                            <button type="button" onclick="toggleWishlist(this, {{ $book->id }})"
                                    class="absolute -top-3 -left-3 z-30 w-9 h-9 rounded-full flex items-center justify-center transition-all shadow-lg ring-2 ring-white {{ $book->isWishlistedBy(Auth::user()) ? 'bg-orange-600 text-white' : 'bg-white text-slate-400 hover:text-orange-600' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="{{ $book->isWishlistedBy(Auth::user()) ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                </svg>
                            </button>

                            <a href="{{ route('books.detail', $book->id) }}" class="block w-full h-full rounded-[4px_12px_12px_4px] overflow-hidden bg-slate-100">
                                <img src="{{ $book->cover ? asset('storage/' . $book->cover) : 'https://via.placeholder.com/300x400' }}"
                                     class="w-full h-full object-cover">
                            </a>

                            {{-- Rating Badge --}}
                            <div class="absolute -bottom-3 -right-3 z-30 bg-amber-400 text-slate-900 px-3 py-1.5 rounded-xl text-[10px] font-black flex items-center gap-1 shadow-lg ring-2 ring-white">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5"><path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" /></svg>
                                {{ $book->averageRating() }}
                            </div>
                        </div>

                        {{-- DETAILS --}}
                        <div class="px-2 flex-1 flex flex-col text-center">
                            <span class="text-[9px] font-black text-indigo-600 uppercase tracking-widest mb-2 block italic">{{ $book->category->name ?? 'Umum' }}</span>
                            <h3 class="font-black text-slate-800 text-sm leading-tight mb-2 uppercase">{{ $book->title }}</h3>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4 italic truncate">{{ $book->author }}</p>
                            
                            <div class="mt-auto flex flex-col pt-4 border-t border-dashed border-slate-100">
                                <span class="text-[9px] font-black uppercase tracking-tighter mb-3 {{ $book->stock > 0 ? 'text-emerald-500' : 'text-red-500' }}">
                                    {{ $book->stock > 0 ? 'Tersedia: ' . $book->stock . ' Unit' : 'Stok Habis' }}
                                </span>
                                <a href="{{ route('books.detail', $book->id) }}" class="block w-full py-2.5 bg-indigo-50 text-indigo-600 hover:bg-orange-600 hover:text-white text-[10px] font-black uppercase tracking-[0.2em] rounded-xl hover:shadow-lg hover:shadow-orange-500/30 transition-all active:scale-95">Detail Buku</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- TOMBOL LOAD MORE --}}
        @if($allBooks instanceof \Illuminate\Pagination\LengthAwarePaginator && $allBooks->hasMorePages())
            <div id="load-more-container" class="flex justify-center pb-10">
                <button type="button" id="load-more-btn" data-next-page="{{ $allBooks->nextPageUrl() }}" 
                        class="flex items-center gap-3 bg-slate-900 text-white px-10 py-4 rounded-[2rem] font-black text-[10px] uppercase tracking-[0.2em] shadow-xl hover:bg-orange-600 hover:shadow-orange-900/30 transition-all active:scale-95 group">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover:animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                    Tampilkan Lebih Banyak
                </button>
            </div>
        @endif
    </div>
    @endif

    {{-- SCRIPTS JAVASCRIPT LENGKAP --}}
    <script>
        // 1. AJAX WISHLIST
        function toggleWishlist(btn, bookId) {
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
                const svg = btn.querySelector('svg');
                if (data.status === 'added') {
                    btn.classList.remove('bg-white', 'text-slate-400', 'hover:text-orange-600', 'bg-white/80');
                    btn.classList.add('bg-orange-600', 'text-white');
                    svg.setAttribute('fill', 'currentColor');
                    Swal.fire({
                        toast: true, position: 'top-end', icon: 'success',
                        title: 'Tersimpan ke Favorit!', showConfirmButton: false,
                        timer: 2000, background: '#111827', color: '#fff'
                    });
                } else {
                    btn.classList.remove('bg-orange-600', 'text-white');
                    btn.classList.add('bg-white', 'text-slate-400', 'hover:text-orange-600');
                    svg.setAttribute('fill', 'none');
                    Swal.fire({
                        toast: true, position: 'top-end', icon: 'info',
                        title: 'Dihapus dari Favorit', showConfirmButton: false, timer: 2000
                    });
                }
            })
            .catch(error => console.error('Error Wishlist:', error));
        }

        // 2. AJAX CATEGORY FILTER
        function filterCategory(btn, catId) {
            document.querySelectorAll('.category-pill').forEach(p => p.style.pointerEvents = 'none');
            const mainArea = document.getElementById('main-content-area');
            mainArea.classList.add('opacity-30', 'blur-[2px]', 'transition-all', 'duration-500');

            const url = new URL(window.location.origin + window.location.pathname);
            if (catId) url.searchParams.set('category', catId);
            else url.searchParams.delete('category');
            url.searchParams.delete('search');

            window.history.pushState({}, '', url);

            fetch(url)
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');

                    const newFilter = doc.querySelector('#category-container');
                    if(newFilter) document.querySelector('#category-container').innerHTML = newFilter.innerHTML;

                    const newContent = doc.getElementById('main-content-area');
                    if (newContent) {
                        mainArea.innerHTML = newContent.innerHTML;
                        setTimeout(() => {
                            mainArea.classList.remove('opacity-30', 'blur-[2px]');
                            document.getElementById('new-arrival').scrollIntoView({ behavior: 'smooth', block: 'start' });
                            initDragScroll();
                        }, 100);
                    }
                })
                .finally(() => {
                    document.querySelectorAll('.category-pill').forEach(p => p.style.pointerEvents = 'auto');
                });
        }

        // 3. SMOOTH LOAD MORE HANDLER
        document.addEventListener('click', function (e) {
            const loadMoreBtn = e.target.closest('#load-more-btn');
            if (loadMoreBtn) {
                e.preventDefault();
                const url = loadMoreBtn.getAttribute('data-next-page');
                if (!url) return;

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
                        
                        const newBooks = doc.querySelectorAll('#book-grid-container > .group');
                        const bookGrid = document.getElementById('book-grid-container');
                        
                        newBooks.forEach(book => {
                            book.classList.add('animate-fade-in-down');
                            bookGrid.appendChild(book);
                        });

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

        // 4. AUTO-SLIDE HERO BANNER
        document.addEventListener('DOMContentLoaded', () => {
            const slides = document.querySelectorAll('.hero-slide');
            const dots = document.querySelectorAll('.hero-dot');
            if(slides.length === 0) return;
            
            let currentSlide = 0;

            function showSlide(index) {
                slides.forEach((slide, i) => {
                    slide.classList.replace('opacity-100', 'opacity-0');
                    slide.classList.add('pointer-events-none');
                    if(dots[i]) {
                        dots[i].classList.replace('bg-white', 'bg-white/30');
                        dots[i].classList.replace('w-8', 'w-3');
                    }
                });
                slides[index].classList.replace('opacity-0', 'opacity-100');
                slides[index].classList.remove('pointer-events-none');
                if(dots[index]) {
                    dots[index].classList.replace('bg-white/30', 'bg-white');
                    dots[index].classList.replace('w-3', 'w-8');
                }
            }

            function nextSlide() {
                currentSlide = (currentSlide + 1) % slides.length;
                showSlide(currentSlide);
            }

            setInterval(nextSlide, 4000);
            initDragScroll();
        });

        // 5. LOGIKA DRAG TO SCROLL
        function initDragScroll() {
            const slider = document.querySelector('#category-container');
            if (!slider) return;
            let isDown = false;
            let startX;
            let scrollLeft;

            slider.addEventListener('mousedown', (e) => {
                isDown = true;
                startX = e.pageX - slider.offsetLeft;
                scrollLeft = slider.scrollLeft;
            });
            slider.addEventListener('mouseleave', () => { isDown = false; });
            slider.addEventListener('mouseup', () => { isDown = false; });
            slider.addEventListener('mousemove', (e) => {
                if (!isDown) return;
                e.preventDefault();
                const x = e.pageX - slider.offsetLeft;
                const walk = (x - startX) * 2;
                slider.scrollLeft = scrollLeft - walk;
            });
        }
    </script>
@endsection