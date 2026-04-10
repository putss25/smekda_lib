@extends('layouts.student')

@section('content')

<div class="max-w-7xl mx-auto px-4 mb-24">
    {{-- BREADCRUMB / BACK --}}
    <div class="mb-10">
        <a href="{{ route('dashboard') }}" class="group inline-flex items-center text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 hover:text-orange-600 transition-all">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-4 h-4 mr-3 transition-transform group-hover:-translate-x-2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            Kembali ke Katalog
        </a>
    </div>

    {{-- MAIN BOOK CARD --}}
    <div class="bg-white rounded-[4rem] shadow-2xl shadow-slate-200/50 border border-slate-50 overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-12">

            {{-- LEFT: COVER & ACTION --}}
            <div class="lg:col-span-5 p-6 md:p-10 xl:p-16 bg-slate-50/50 flex flex-col items-center border-b lg:border-b-0 lg:border-r border-slate-100">
                <div class="relative group w-full max-w-[340px] perspective-1000">
                    {{-- Soft Floor Shadow --}}
                    <div class="absolute inset-x-4 -bottom-6 h-12 bg-slate-900/15 blur-xl rounded-[100%] scale-y-50 group-hover:blur-2xl group-hover:scale-y-75 transition-all duration-700 pointer-events-none"></div>

                    {{-- 3D BOOK COVER LARGE --}}
                    <div class="relative rounded-[6px_20px_20px_6px] shadow-[-15px_15px_30px_rgba(0,0,0,0.15),inset_6px_0_15px_rgba(0,0,0,0.05)] transform group-hover:-translate-y-4 group-hover:-rotate-3 transition-all duration-700 w-full z-10 before:absolute before:inset-0 before:w-[24px] before:bg-gradient-to-r before:from-white/60 before:via-white/0 before:to-black/30 before:rounded-[6px_0_0_6px] before:z-20 after:absolute after:top-[1.5%] after:bottom-[1.5%] after:-right-[8px] after:w-[8px] after:bg-gradient-to-b after:from-[#e5e7eb] after:via-[#ffffff] after:to-[#e5e7eb] after:rounded-[0_6px_6px_0] after:-z-10 after:shadow-[inset_-1px_0_3px_rgba(0,0,0,0.1),2px_2px_5px_rgba(0,0,0,0.15)] ring-1 ring-white/50">
                        
                        <div class="w-full h-[400px] sm:h-[450px] lg:h-[480px] overflow-hidden rounded-[6px_20px_20px_6px] bg-slate-100 relative">
                            <img src="{{ $book->cover ? asset('storage/' . $book->cover) : 'https://via.placeholder.com/300x500' }}" class="w-full h-full object-cover transform transition-transform duration-700 group-hover:scale-105" alt="{{ $book->title }}">
                        </div>

                        <div class="absolute -top-4 -right-4 px-6 py-3 rounded-2xl shadow-xl font-black text-[10px] uppercase tracking-widest backdrop-blur-md border ring-4 ring-white z-30 {{ $book->stock > 0 ? 'bg-emerald-500 text-white border-emerald-400/50 shadow-emerald-500/30' : 'bg-red-500 text-white border-red-400/50 shadow-red-500/30' }}">
                            {{ $book->stock > 0 ? $book->stock . ' Tersedia' : 'Stok Habis' }}
                        </div>
                    </div>
                </div>

                {{-- LOGIKA TOMBOL PEMINJAMAN --}}
                <div class="w-full max-w-[360px] mt-12 flex flex-col items-center">
                    @php
                        // Cek apakah user sedang meminjam buku ini (status 'borrowed' atau 'pending')
                        $activeBorrow = \App\Models\Borrowing::where('user_id', Auth::id())
                                        ->where('book_id', $book->id)
                                        ->whereIn('status', ['borrowed', 'pending'])
                                        ->first();
                    @endphp

                    @if($activeBorrow)
                        {{-- TOMBOL JIKA SEDANG DIPINJAM --}}
                        <button type="button"
                                onclick="Swal.fire({ icon: 'info', title: 'Buku Sedang Dipinjam', text: 'Kamu sudah meminjam buku ini. Silakan cek statusnya di menu Peminjaman.', confirmButtonColor: '#0ea5e9', background: '#111827', color: '#fff', customClass: {popup: 'rounded-[2.5rem] border border-white/10'} })"
                                class="w-full py-6 rounded-[2.5rem] font-black text-xs uppercase tracking-[0.3em] bg-sky-600 text-white shadow-2xl flex items-center justify-center gap-4 shadow-sky-900/20 active:scale-95 transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                            Sedang Dipinjam
                        </button>
                    @else
                        {{-- TOMBOL PINJAM NORMAL --}}
                        <form action="{{ route('books.borrow', $book->id) }}" method="POST" id="borrowForm" class="w-full">
                            @csrf
                            <button type="button" onclick="confirmBorrow()"
                                    class="w-full py-6 rounded-[2.5rem] font-black text-xs uppercase tracking-[0.3em] transition-all shadow-2xl flex items-center justify-center gap-4 active:scale-95 {{ $book->stock < 1 ? 'bg-slate-200 text-slate-400 cursor-not-allowed' : 'bg-orange-600 text-white hover:bg-slate-900 shadow-orange-900/20' }}"
                                    {{ $book->stock < 1 ? 'disabled' : '' }}>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.25c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18c-2.305 0-4.408.867-6 2.292m0-14.25v14.25" /></svg>
                                Mulai Baca
                            </button>
                        </form>
                    @endif

                    {{-- TOMBOL LAPOR BUKU --}}
                    <button type="button" onclick="openBookReportModal()" class="mt-8 flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-red-500 transition-colors group">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        Laporkan Kendala Buku
                    </button>
                </div>
            </div>

            {{-- RIGHT: CONTENT --}}
            <div class="lg:col-span-7 p-6 sm:p-10 md:p-16 lg:p-20 flex flex-col">
                <div class="mb-12">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="px-5 py-2 rounded-full bg-orange-600 text-white text-[9px] font-black uppercase tracking-[0.2em] shadow-lg shadow-orange-900/20">
                            {{ $book->category->name ?? 'Umum' }}
                        </span>
                        <div class="flex items-center gap-1.5 px-4 py-2 bg-slate-100 rounded-full text-[10px] font-black text-orange-600 italic">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3 h-3 text-orange-600"><path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" /></svg>
                            {{ $book->averageRating() }} / 5.0
                        </div>
                    </div>
                    <h1 class="text-3xl sm:text-4xl lg:text-6xl font-black text-slate-900 leading-[1.05] tracking-tighter uppercase italic">{{ $book->title }}</h1>
                </div>

                {{-- INFO BUKU (GRID) --}}
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-16 pb-12 border-b border-slate-100">
                    <div class="space-y-2">
                        <p class="text-[9px] font-black uppercase tracking-[0.3em] text-slate-400 italic">Penulis</p>
                        <p class="text-sm font-black text-slate-800 uppercase">{{ $book->author }}</p>
                    </div>
                    <div class="space-y-2">
                        <p class="text-[9px] font-black uppercase tracking-[0.3em] text-slate-400 italic">Penerbit</p>
                        <p class="text-sm font-black text-slate-800 uppercase">{{ $book->publisher }}</p>
                    </div>
                    <div class="space-y-2">
                        <p class="text-[9px] font-black uppercase tracking-[0.3em] text-slate-400 italic">Tahun</p>
                        <p class="text-sm font-black text-slate-800">{{ $book->year ?? '-' }}</p>
                    </div>
                    {{-- INFO POSISI RAK --}}
                    <div class="space-y-2">
                        <p class="text-[9px] font-black uppercase tracking-[0.3em] text-orange-500 italic">Posisi Rak</p>
                        <p class="text-sm font-black text-orange-600 flex items-center gap-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h1.5M20.25 6A2.25 2.25 0 0018 3.75h-1.5M3.75 18A2.25 2.25 0 006 20.25h1.5M20.25 18A2.25 2.25 0 0118 20.25h-1.5M8.25 9h7.5M8.25 15h7.5" /></svg>
                            {{ $book->rack ?? 'Belum Diatur' }}
                        </p>
                    </div>
                </div>

                <div class="mb-20">
                    <h3 class="text-[10px] font-black text-slate-900 uppercase tracking-[0.4em] mb-6 flex items-center gap-4">
                        <div class="w-12 h-1 bg-orange-600 rounded-full"></div>
                        Sinopsis
                    </h3>
                    <p class="text-slate-500 leading-relaxed text-lg font-medium italic opacity-80">
                        "{{ $book->description ?? 'Tidak ada sinopsis untuk buku ini.' }}"
                    </p>
                </div>

                {{-- SEKSI ULASAN --}}
                @php
                    $hasReviewed = $book->reviews->where('user_id', Auth::id())->first();
                @endphp

                @if($hasBorrowed && !$hasReviewed)
                    <div class="bg-slate-50 p-6 md:p-10 rounded-[3rem] border border-slate-100 shadow-inner mb-12">
                        <h3 class="text-xl font-black text-slate-900 italic uppercase mb-8 flex items-center gap-4">
                            Beri <span class="text-orange-600">Ulasan</span>
                            <div class="h-[2px] flex-1 bg-slate-200"></div>
                        </h3>
                        <form action="{{ route('books.review.store', $book->id) }}" method="POST" onsubmit="showLoadingSweetAlert('Mengirim Ulasan...')">
                            @csrf
                            <div class="flex flex-row-reverse justify-end gap-3 mb-8">
                                @for($i = 5; $i >= 1; $i--)
                                    <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}" class="hidden peer" required>
                                    <label for="star{{ $i }}" class="cursor-pointer text-slate-300 peer-checked:text-orange-500 hover:text-orange-400 transition-all transform hover:scale-125">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-8 h-8 sm:w-10 sm:h-10"><path d="M11.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z"/></svg>
                                    </label>
                                @endfor
                            </div>
                            <textarea name="comment" required class="w-full p-8 rounded-[2rem] bg-white border border-slate-100 text-sm italic outline-none focus:ring-4 focus:ring-orange-600/10 transition-all" placeholder="Bagikan kesanmu tentang buku ini..." rows="3"></textarea>
                            <button type="submit" class="mt-6 px-12 py-5 bg-slate-900 text-white font-black uppercase text-[10px] tracking-[0.2em] rounded-2xl hover:bg-orange-600 shadow-xl">Kirim Ulasan</button>
                        </form>
                    </div>
                @elseif($hasBorrowed && $hasReviewed)
                    <div class="bg-emerald-50 p-6 sm:p-10 rounded-[3rem] border-2 border-emerald-100 flex items-center gap-6 mb-12">
                        <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8 text-emerald-600"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                        </div>
                        <div>
                            <h4 class="font-black text-emerald-900 uppercase text-xs tracking-widest mb-1">Ulasan Terkirim</h4>
                            <p class="text-emerald-700/80 text-sm font-medium italic">"Terima kasih atas ulasanmu! Pendapatmu sangat membantu teman-teman yang lain."</p>
                        </div>
                    </div>
                @else
                    <div class="bg-orange-50 p-6 sm:p-10 rounded-[3rem] border-2 border-dashed border-orange-200 text-center mb-12">
                        <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-orange-600"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" /></svg>
                        </div>
                        <h4 class="font-black text-orange-900 uppercase text-xs tracking-widest mb-2">Ulasan Terkunci</h4>
                        <p class="text-orange-700/70 text-sm italic">"Kamu harus meminjam buku ini terlebih dahulu sebelum bisa memberikan ulasan."</p>
                    </div>
                @endif

                {{-- TIMELINE ULASAN --}}
                <div class="mt-10">
                    <div class="text-center mb-12">
                        <h3 class="text-xl font-black text-slate-900 uppercase tracking-[0.3em] flex items-center justify-center gap-4">
                            <div class="w-8 h-1 bg-orange-600 rounded-full opacity-50"></div>
                            Timeline Ulasan
                            <div class="w-8 h-1 bg-orange-600 rounded-full opacity-50"></div>
                        </h3>
                        <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mt-3">
                            Jejak pendapat dari {{ $book->reviews->count() }} pembaca lainnya
                        </p>
                    </div>

                    <div class="relative space-y-10 max-w-3xl mx-auto before:absolute before:inset-0 before:ml-6 before:w-0.5 before:-translate-x-px before:bg-gradient-to-b before:from-orange-300 before:via-slate-200 before:to-transparent before:h-full z-0">
                        @forelse($book->reviews as $review)
                            <div class="relative flex items-start group z-10">
                                <div class="absolute left-0 h-10 w-10 sm:h-12 sm:w-12 flex items-center justify-center rounded-2xl bg-white border-2 border-orange-100 shadow-sm text-orange-600 font-black text-sm uppercase z-20 group-hover:bg-orange-600 group-hover:text-white transition-all group-hover:scale-110">
                                    {{ substr($review->user->name, 0, 1) }}
                                </div>
                                <div class="ml-12 sm:ml-16 flex-1 bg-white p-5 sm:p-6 rounded-[2rem] rounded-tl-none border border-slate-100 shadow-sm relative hover:shadow-md transition-all">
                                    <div class="absolute top-0 -left-[9px] w-5 h-5 bg-white border-b border-l border-slate-100 transform skew-x-[20deg]"></div>

                                    {{-- TOMBOL LAPOR ULASAN (Muncul kalau bukan ulasan sendiri) --}}
                                    @if(Auth::id() !== $review->user_id)
                                    <button type="button" onclick="openReviewReportModal('{{ addslashes($review->user->name) }}', '{{ addslashes($review->comment) }}')" class="absolute top-5 right-6 text-slate-300 hover:text-red-500 transition-colors z-20" title="Laporkan Ulasan Ini">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9" />
                                        </svg>
                                    </button>
                                    @endif

                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-4 gap-2 relative z-10 pr-6">
                                        <div>
                                            <h4 class="font-black text-slate-900 text-xs uppercase tracking-widest flex items-center gap-2">
                                                {{ $review->user->name }}
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3 h-3 text-blue-500"><path fill-rule="evenodd" d="M8.603 3.799A4.49 4.49 0 0112 2.25c1.357 0 2.573.6 3.397 1.549a4.49 4.49 0 013.498 1.307 4.491 4.491 0 011.307 3.497A4.49 4.49 0 0121.75 12a4.49 4.49 0 01-1.549 3.397 4.491 4.491 0 01-1.307 3.497 4.491 4.491 0 01-3.497 1.307A4.49 4.49 0 0112 21.75a4.49 4.49 0 01-3.397-1.549 4.49 4.49 0 01-3.498-1.306 4.491 4.491 0 01-1.307-3.498A4.49 4.49 0 012.25 12c0-1.357.6-2.573 1.549-3.397a4.49 4.49 0 011.307-3.497 4.491 4.491 0 013.497-1.307zm4.45 10.3a.75.75 0 001.1-1.02l-3.25-3.5a.75.75 0 00-1.1 0l-3.25 3.5a.75.75 0 101.1 1.02l2.6-2.8 2.6 2.8z" clip-rule="evenodd" /></svg>
                                            </h4>
                                            <div class="flex text-amber-400 mt-1.5">
                                                @for($j = 1; $j <= 5; $j++)
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="{{ $j <= $review->rating ? 'currentColor' : '#E2E8F0' }}" class="w-4 h-4"><path d="M11.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z"/></svg>
                                                @endfor
                                            </div>
                                        </div>
                                        <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest italic">{{ $review->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-slate-600 text-sm leading-relaxed font-medium italic relative z-10">"{{ $review->comment }}"</p>
                                </div>
                            </div>
                        @empty
                            <div class="ml-0 sm:ml-16 py-12 px-6 sm:px-8 text-center bg-slate-50 rounded-[2rem] border-2 border-dashed border-slate-200 relative z-10">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" class="w-12 h-12 mx-auto mb-4 text-slate-300"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3h9m-9 3h3m-6.75 4.125a3 3 0 0 0 3 3h10.5a3 3 0 0 0 3-3v-10.5a3 3 0 0 0-3-3H5.25a3 3 0 0 0-3 3v10.5a3 3 0 0 0 3 3Z" /></svg>
                                <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest italic">Belum ada ulasan masuk</h3>
                                <p class="text-[10px] text-slate-400 mt-2">Jadilah yang pertama mengisi timeline ini!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL REPORT KHUSUS BUKU (DARK MODE) --}}
    <div id="bookReportModal" class="fixed inset-0 z-[999] hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm" onclick="closeBookReportModal()"></div>
        <div class="relative w-full max-w-md transform rounded-[2.5rem] border border-white/10 bg-[#111827] p-10 shadow-2xl transition-all">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-black text-white italic">Lapor <span class="text-orange-500">Kendala</span></h3>
                <button onclick="closeBookReportModal()" class="text-slate-400 hover:text-white transition-colors p-2 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <p class="mb-6 text-xs font-bold text-slate-400 leading-relaxed">
                Melaporkan kendala untuk buku: <span class="text-white uppercase italic">"{{ $book->title }}"</span>
            </p>

            <form method="POST" action="{{ route('report.store') }}" class="flex flex-col gap-5" onsubmit="showLoadingSweetAlert('Mengirim Laporan Buku...')">
                @csrf
                <input type="hidden" name="book_id" value="{{ $book->id }}">
                <input type="hidden" name="type" value="buku">

                <div class="flex flex-col gap-2">
                    <label class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Detail Masalah</label>
                    <textarea name="message" rows="4" required placeholder="Contoh: Stok di sistem masih ada, tapi di perpustakaan sudah habis..." class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-orange-500 transition-all resize-none"></textarea>
                </div>

                <button type="submit" class="w-full mt-2 rounded-2xl bg-orange-600 py-4 text-xs font-black text-white shadow-lg hover:bg-orange-500 transition-all active:scale-95 uppercase tracking-widest">
                    Kirim Laporan Buku
                </button>
            </form>
        </div>
    </div>

    {{-- MODAL REPORT ULASAN (DARK MODE) --}}
    <div id="reviewReportModal" class="fixed inset-0 z-[999] hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm" onclick="closeReviewReportModal()"></div>
        <div class="relative w-full max-w-md transform rounded-[2.5rem] border border-white/10 bg-[#111827] p-10 shadow-2xl transition-all">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-black text-white italic">Lapor <span class="text-orange-500">Ulasan</span></h3>
                <button onclick="closeReviewReportModal()" class="text-slate-400 hover:text-white transition-colors p-2 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <div class="bg-white/5 p-4 rounded-xl mb-6 border border-white/10">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1" id="reported_user_name">Nama User</p>
                <p class="text-xs text-slate-300 font-medium italic" id="reported_review_text">"Teks ulasan..."</p>
            </div>

            <form method="POST" action="{{ route('report.store') }}" id="formLaporUlasan" class="flex flex-col gap-5">
                @csrf
                <input type="hidden" name="book_id" value="{{ $book->id }}">
                <input type="hidden" name="type" value="ulasan">
                <input type="hidden" name="message" id="final_review_message">

                <div class="flex flex-col gap-2">
                    <label class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Alasan Pelaporan</label>
                    <textarea id="alasan_lapor_ulasan" rows="3" required placeholder="Contoh: Mengandung kata kasar, spam, tidak relevan..." class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-orange-500 transition-all resize-none"></textarea>
                </div>

                <button type="button" onclick="submitReviewReport()" class="w-full mt-2 rounded-2xl bg-orange-600 py-4 text-xs font-black text-white shadow-lg hover:bg-orange-500 transition-all active:scale-95 uppercase tracking-widest">
                    Kirim Laporan Ulasan
                </button>
            </form>
        </div>
    </div>

    {{-- DISCOVERY / RECOMMENDATIONS --}}
    @if($recommendations->count() > 0)
    <div class="mt-24">
        <h3 class="text-center text-xl font-black text-slate-800 mb-12 tracking-[0.3em] uppercase italic">
            <span class="text-orange-600">—</span> Discovery <span class="text-orange-600">—</span>
        </h3>
        <div class="flex overflow-x-auto gap-8 pb-10 no-scrollbar px-4">
            @foreach($recommendations as $rec)
                <a href="{{ route('books.detail', $rec->id) }}" class="flex-shrink-0 w-36 sm:w-44 group">
                    <div class="relative rounded-[4px_12px_12px_4px] shadow-[8px_8px_15px_rgba(0,0,0,0.15)] group-hover:shadow-[10px_10px_20px_rgba(0,0,0,0.2)] group-hover:-translate-y-3 group-hover:-rotate-2 transition-all duration-500 aspect-[3/4] z-10 before:absolute before:inset-0 before:w-[15px] before:bg-gradient-to-r before:from-white/60 before:via-white/0 before:to-black/30 before:rounded-[4px_0_0_4px] before:z-20 after:absolute after:top-[1.5%] after:bottom-[1.5%] after:-right-[5px] after:w-[5px] after:bg-gradient-to-b after:from-[#e5e7eb] after:via-[#ffffff] after:to-[#e5e7eb] after:rounded-[0_3px_3px_0] after:-z-10 after:shadow-[inset_-1px_0_2px_rgba(0,0,0,0.1),1px_1px_3px_rgba(0,0,0,0.15)] ring-1 ring-white">
                        <img src="{{ $rec->cover ? asset('storage/' . $rec->cover) : 'https://via.placeholder.com/300x400' }}" class="w-full h-full object-cover rounded-[4px_12px_12px_4px]">
                    </div>
                    <h4 class="mt-5 px-2 text-[10px] font-black text-slate-800 truncate text-center group-hover:text-orange-600 transition-colors uppercase tracking-widest">{{ $rec->title }}</h4>
                </a>
            @endforeach
        </div>
    </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

    // Utility: Loading SweetAlert Kustom (Dark Mode)
    function showLoadingSweetAlert(titleText) {
        Swal.fire({
            title: titleText,
            html: 'Mohon tunggu sebentar...',
            allowOutsideClick: false,
            background: '#111827',
            color: '#fff',
            didOpen: () => { Swal.showLoading() },
            customClass: { popup: 'rounded-[2.5rem] border border-white/10' }
        });
    }

    // Logika Lapor Buku Biasa
    function openBookReportModal() { document.getElementById('bookReportModal').classList.replace('hidden', 'flex'); }
    function closeBookReportModal() { document.getElementById('bookReportModal').classList.replace('flex', 'hidden'); }

    // Logika Lapor Ulasan
    let currentReportedUser = '';
    let currentReportedText = '';

    function openReviewReportModal(userName, reviewText) {
        currentReportedUser = userName;
        currentReportedText = reviewText;

        document.getElementById('reported_user_name').innerText = "Komentar dari: " + userName;
        document.getElementById('reported_review_text').innerText = '"' + reviewText + '"';

        document.getElementById('reviewReportModal').classList.replace('hidden', 'flex');
    }

    function closeReviewReportModal() {
        document.getElementById('reviewReportModal').classList.replace('flex', 'hidden');
        document.getElementById('alasan_lapor_ulasan').value = '';
    }

    function submitReviewReport() {
        const alasan = document.getElementById('alasan_lapor_ulasan').value;
        if(alasan.trim() === '') {
            Swal.fire({
                icon: 'warning', 
                title: 'Tunggu!', 
                text: 'Alasan pelaporan wajib diisi.', 
                confirmButtonColor: '#ea580c',
                background: '#111827',
                color: '#fff',
                customClass: { popup: 'rounded-[2.5rem] border border-white/10' }
            });
            return;
        }

        const finalMessage = "Melaporkan ulasan dari " + currentReportedUser + " yang berbunyi: '" + currentReportedText + "'. ALASAN: " + alasan;
        document.getElementById('final_review_message').value = finalMessage;

        // Panggil loading sebelum form dikirim
        showLoadingSweetAlert('Mengirim Laporan Ulasan...');
        document.getElementById('formLaporUlasan').submit();
    }

    // Logika Peminjaman (Dark Mode SweetAlert)
    function confirmBorrow() {
        Swal.fire({
            title: 'Ajukan Pinjaman?',
            text: "Pastikan kamu menjaga buku ini dengan baik sampai tanggal pengembalian.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#ea580c',
            cancelButtonColor: 'transparent',
            confirmButtonText: 'YA, PINJAM SEKARANG!',
            cancelButtonText: 'BATAL',
            reverseButtons: true,
            background: '#111827',
            color: '#fff',
            customClass: { 
                popup: 'rounded-[2.5rem] border border-white/10 p-8', 
                confirmButton: 'rounded-xl font-black px-6 py-3 uppercase text-xs tracking-widest',
                cancelButton: 'rounded-xl font-bold px-6 py-3 text-slate-400 hover:text-white hover:bg-white/5 transition-all'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                showLoadingSweetAlert('Sedang memproses peminjaman...');
                document.getElementById('borrowForm').submit();
            }
        })
    }
</script>

@endsection