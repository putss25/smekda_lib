@extends('layouts.student')

@section('content')

    {{-- CSS FIX UNTUK PAGINATION MEWAH --}}
    <style>
        .pagination-container nav div:first-child { display: none; }
        .pagination-container nav span, .pagination-container nav a {
            border-radius: 1rem !important;
            margin: 0 4px;
            font-weight: 900;
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 0.1em;
        }
        .smooth-clip { isolation: isolate; }
        .smooth-img {
            -webkit-backface-visibility: hidden;
            backface-visibility: hidden;
            transform: translateZ(0);
        }
        /* Custom Hover Animasi untuk List View */
        .list-card { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
        .list-card:hover { 
            transform: translateY(-3px) scale(1.005); 
            box-shadow: 0 20px 40px -10px rgba(234, 88, 12, 0.08); 
            border-color: #fdba74; /* orange-300 */
            z-index: 10;
        }
    </style>

    {{-- HEADER SECTION --}}
    <div class="mb-8 md:mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-3xl md:text-4xl font-black text-slate-800 tracking-tight italic">Riwayat <span class="text-orange-600">Peminjaman</span></h1>
            <p class="text-slate-500 text-sm font-medium mt-1 md:mt-2">Pantau buku yang sedang kamu baca atau yang sudah dikembalikan.</p>
        </div>
        <div class="px-6 py-3.5 bg-white rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 flex items-center gap-3 shrink-0">
            <div class="w-10 h-10 bg-orange-50 text-orange-600 rounded-xl flex items-center justify-center text-xl shadow-inner">📚</div>
            <div>
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em]">Total Aktivitas</p>
                <p class="text-lg font-black text-slate-800 leading-none mt-0.5"><span class="text-orange-600">{{ $borrowings->total() }}</span> Buku</p>
            </div>
        </div>
    </div>

    {{-- CONTENT SECTION --}}
    @if($borrowings->isEmpty())
        <div class="bg-white rounded-[2.5rem] shadow-[0_20px_60px_-15px_rgba(0,0,0,0.05)] border border-slate-100 overflow-hidden mb-20 p-6 md:p-10">
            <div class="p-16 md:p-24 text-center flex flex-col items-center justify-center border-2 border-dashed border-slate-200 rounded-[2rem] bg-slate-50/50">
                <div class="w-24 h-24 bg-white shadow-sm border border-slate-100 rounded-[2rem] flex items-center justify-center text-5xl mb-6 transform -rotate-6">🔍</div>
                <h3 class="text-xl font-black text-slate-800 tracking-tight uppercase">Belum Ada Riwayat</h3>
                <p class="text-slate-500 text-sm mt-2 max-w-sm mx-auto font-medium leading-relaxed">Kamu belum meminjam buku apapun. Yuk jelajahi koleksi perpustakaan sekarang!</p>
                <a href="{{ route('dashboard') }}" class="mt-8 bg-gradient-to-r from-orange-600 to-orange-500 text-white px-8 py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:from-slate-900 hover:to-slate-800 transition-all duration-300 shadow-[0_10px_20px_rgba(234,88,12,0.3)] active:scale-95 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                    Cari Buku Sekarang
                </a>
            </div>
        </div>
    @else
        {{-- LIST VIEW DASHBOARD MODERN (PRECISE ALIGNMENT) --}}
        <div class="flex flex-col gap-4 mb-10">
            
            {{-- Header/Label Kolom (Hanya Tampil di Layar Besar) --}}
            <div class="hidden md:flex items-center justify-between px-8 py-3 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-1">
                <div class="w-2/5 pl-2">Informasi Buku</div>
                <div class="w-1/5 text-center">Waktu Pinjam</div>
                <div class="w-1/5 text-center">Tenggat Waktu</div>
                <div class="w-1/5 text-right pr-2">Status & Aksi</div>
            </div>

            @foreach($borrowings as $borrow)
            <div class="list-card relative bg-white rounded-[2rem] p-5 md:px-8 md:py-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 md:gap-0 overflow-hidden group">
                
                {{-- AKSEN GARIS VERTIKAL DI KIRI SESUAI STATUS --}}
                <div class="absolute left-0 top-0 bottom-0 w-1.5 
                    @if($borrow->status == 'pending') bg-amber-400
                    @elseif($borrow->status == 'borrowed') bg-blue-500
                    @elseif($borrow->status == 'returned') bg-emerald-500
                    @elseif($borrow->status == 'rejected') bg-red-500
                    @endif">
                </div>

                {{-- 1. INFO BUKU (KIRI) --}}
                <div class="flex items-center gap-5 w-full md:w-2/5 pl-2">
                    <div class="relative shrink-0">
                        @if($borrow->book->cover)
                            <img src="{{ asset('storage/' . $borrow->book->cover) }}" class="w-12 h-16 md:w-14 md:h-20 object-cover rounded-xl shadow-md border border-slate-100 group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-12 h-16 md:w-14 md:h-20 bg-slate-50 rounded-xl flex items-center justify-center text-[10px] font-bold text-slate-400 uppercase border border-slate-200">N/A</div>
                        @endif
                    </div>
                    <div class="flex flex-col justify-center">
                        <p class="font-black text-slate-800 text-sm md:text-[17px] leading-snug group-hover:text-orange-600 transition-colors line-clamp-2">{{ $borrow->book->title }}</p>
                        <p class="text-[9px] md:text-[10px] font-bold text-slate-500 uppercase tracking-widest mt-1.5 flex items-center gap-1.5">
                            <span class="w-1 h-1 bg-slate-400 rounded-full"></span>
                            {{ $borrow->book->author }}
                        </p>
                    </div>
                </div>

                {{-- 2. WAKTU PINJAM (TENGAH KIRI) --}}
                <div class="w-full md:w-1/5 flex flex-col items-start md:items-center justify-center border-t md:border-t-0 border-slate-100 pt-4 md:pt-0">
                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1.5 md:hidden">Waktu Pinjam</span>
                    @if($borrow->borrow_date)
                        <span class="text-sm font-black text-slate-700">{{ \Carbon\Carbon::parse($borrow->borrow_date)->timezone('Asia/Jakarta')->format('d M Y') }}</span>
                        <span class="text-[10px] font-bold tracking-[0.15em] text-slate-400 uppercase mt-0.5">
                            {{ \Carbon\Carbon::parse($borrow->created_at)->timezone('Asia/Jakarta')->format('H:i') }} WIB
                        </span>
                    @else
                        <span class="text-xs font-bold text-slate-400 italic bg-slate-50 px-3 py-1 rounded-lg border border-slate-100">Menunggu...</span>
                    @endif
                </div>

                {{-- 3. TENGGAT WAKTU (TENGAH KANAN) --}}
                <div class="w-full md:w-1/5 flex flex-col items-start md:items-center justify-center border-t md:border-t-0 border-slate-100 pt-4 md:pt-0">
                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1.5 md:hidden">Tenggat Waktu</span>
                    @if($borrow->return_date)
                        <span class="text-sm font-black text-red-600">{{ \Carbon\Carbon::parse($borrow->return_date)->timezone('Asia/Jakarta')->format('d M Y') }}</span>
                        <span class="text-[9px] font-bold tracking-[0.15em] text-red-400 uppercase mt-0.5">
                            Batas Akhir
                        </span>
                    @else
                        <span class="text-xs font-bold text-slate-300 italic">—</span>
                    @endif
                </div>

                {{-- 4. STATUS & AKSI (KANAN) --}}
                <div class="w-full md:w-1/5 flex flex-col items-start md:items-end justify-center border-t md:border-t-0 border-slate-100 pt-4 md:pt-0 md:pr-2">
                    <div class="flex flex-col gap-2 w-full md:w-auto">
                        
                        @if($borrow->status == 'pending')
                            <div class="px-4 py-2.5 bg-amber-50 rounded-xl border border-amber-200/50 flex items-center justify-center gap-2 w-full md:w-[140px]">
                                <span class="relative flex h-2 w-2"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-500 opacity-75"></span><span class="relative inline-flex rounded-full h-2 w-2 bg-amber-500"></span></span>
                                <span class="text-[9px] font-black uppercase tracking-widest text-amber-600">Menunggu</span>
                            </div>
                        
                        @elseif($borrow->status == 'borrowed')
                            <div class="px-4 py-2.5 bg-blue-50 rounded-xl border border-blue-200/50 flex items-center justify-center gap-2 w-full md:w-[140px] mb-1">
                                <span class="w-1.5 h-1.5 bg-blue-600 rounded-full shadow-[0_0_8px_rgba(59,130,246,0.6)]"></span>
                                <span class="text-[9px] font-black uppercase tracking-widest text-blue-700">Aktif</span>
                            </div>

                            {{-- LOGIKA TOMBOL PERPANJANG --}}
                            @php
                                $isLate = \Carbon\Carbon::now()->startOfDay()->gt(\Carbon\Carbon::parse($borrow->return_date)->startOfDay());
                            @endphp

                            @if(!$borrow->is_extended && !$isLate)
                                <form id="extend-form-{{ $borrow->id }}" action="{{ route('borrowings.extend', $borrow->id) }}" method="POST" class="w-full md:w-auto">
                                    @csrf
                                    @method('PATCH')
                                    <button type="button" onclick="confirmExtend({{ $borrow->id }})"
                                            class="w-full md:w-[140px] flex items-center justify-center gap-1.5 px-3 py-2 bg-white text-orange-600 hover:bg-orange-600 hover:text-white rounded-xl text-[9px] font-black uppercase tracking-widest transition-all duration-300 border border-orange-200 hover:border-orange-600 shadow-sm active:scale-95 group/btn">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 group-hover/btn:rotate-180 transition-transform duration-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                                        Perpanjang
                                    </button>
                                </form>
                            @elseif($borrow->is_extended && !$isLate)
                                <div class="w-full md:w-[140px] text-center text-[8px] font-black text-slate-400 uppercase tracking-widest bg-slate-50 px-3 py-2.5 rounded-xl border border-slate-100">
                                    Diperpanjang
                                </div>
                            @endif

                        @elseif($borrow->status == 'returned')
                            <div class="px-4 py-2.5 bg-emerald-50 rounded-xl border border-emerald-200/50 flex items-center justify-center gap-2 w-full md:w-[140px]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-emerald-600" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                                <span class="text-[9px] font-black uppercase tracking-widest text-emerald-700">Dikembalikan</span>
                            </div>
                        
                        @elseif($borrow->status == 'rejected')
                            <div class="px-4 py-2.5 bg-red-50 rounded-xl border border-red-200/50 flex items-center justify-center gap-2 w-full md:w-[140px]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                <span class="text-[9px] font-black uppercase tracking-widest text-red-700">Ditolak</span>
                            </div>
                        @endif

                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- FOOTER PAGINATION (Ditampilkan Jika Ada Halaman Ekstra) --}}
        @if($borrowings->hasPages())
            <div class="bg-white px-6 md:px-8 py-5 border border-slate-100 shadow-sm rounded-3xl pagination-container mt-2">
                {{ $borrowings->links() }}
            </div>
        @endif
    @endif

    {{-- SCRIPT SWEETALERT UNTUK PERPANJANG BUKU --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmExtend(borrowId) {
        Swal.fire({
            title: 'Perpanjang Pinjaman?',
            text: "Masa pinjam akan ditambah 3 hari. Ini hanya bisa dilakukan 1 kali!",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#ea580c',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'YA, PERPANJANG!',
            cancelButtonText: 'BATAL',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-[2.5rem] p-8',
                confirmButton: 'rounded-xl font-black px-6 py-3 uppercase text-[10px] tracking-widest shadow-lg shadow-orange-600/30',
                cancelButton: 'rounded-xl font-black px-6 py-3 uppercase text-[10px] tracking-widest'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Tampilkan loading saat memproses
                Swal.fire({
                    title: 'Memproses...',
                    html: 'Mohon tunggu sebentar.',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading() }
                });

                // Submit form sesuai ID buku yang diklik
                document.getElementById('extend-form-' + borrowId).submit();
            }
        })
    }
</script>

@endsection