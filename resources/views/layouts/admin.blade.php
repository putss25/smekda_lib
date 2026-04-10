<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - SMEKDA Library</title>
    <link rel="icon" href="{{ asset('images/logo-smekda.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

   <style>
    /* Hanya matikan transisi saat halaman baru dimuat (mencegah flicker) */
    .preload #sidebar { transition: none !important; }

    /* Gunakan margin-left untuk menyembunyikan sidebar */
    html.sidebar-closed #sidebar { margin-left: -16rem !important; }

    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #374151; border-radius: 10px; }
    .scroll-smooth { scroll-behavior: smooth; }
    .smooth-clip { isolation: isolate; }
</style>

<script>
    // 1. Langsung terapkan class closed jika status di memori adalah 'closed' atau di layar mobile
    if (localStorage.getItem('sidebarStatus') === 'closed' || window.innerWidth < 768) {
        document.documentElement.classList.add('sidebar-closed');
    }

    // 2. Tambahkan class preload untuk mematikan animasi saat loading awal
    document.documentElement.classList.add('preload');
    window.addEventListener('load', () => {
        document.documentElement.classList.remove('preload');
    });
</script>
</head>
<body class="bg-gray-900 font-sans antialiased flex h-screen overflow-hidden text-slate-200">

@php
    $lateCount = \App\Models\Borrowing::where('status', 'borrowed')
                    ->where('return_date', '<', now())
                    ->count();
@endphp

    {{-- SIDEBAR --}}
    <aside id="sidebar" class="w-64 absolute md:relative h-full bg-[#111827] flex flex-col flex-shrink-0 border-r border-white/5 transition-all duration-300 z-40 shadow-xl">
        <div class="p-8 border-b border-white/5 flex flex-col items-center text-center">
            <div class="relative mb-4 group">
                <div class="absolute inset-0 bg-orange-500 rounded-2xl blur-lg opacity-10 group-hover:opacity-30 transition-opacity"></div>
                @if(Auth::user()->photo)
                    <img src="{{ asset('storage/' . Auth::user()->photo) }}" class="relative w-20 h-20 rounded-2xl object-cover border-2 border-orange-500/30 shadow-2xl transition-transform group-hover:scale-105">
                @else
                    <div class="relative w-20 h-20 rounded-2xl bg-slate-800 flex items-center justify-center text-xl font-black border border-white/10 text-orange-500 shadow-2xl">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                @endif
                <div class="absolute -bottom-1 -right-1 bg-orange-500 w-4 h-4 rounded-full border-2 border-[#111827]"></div>
            </div>

            <div class="w-full">
                <h4 class="font-bold text-sm truncate text-white tracking-tight">{{ Auth::user()->name }}</h4>
                <p class="text-[10px] text-orange-500 font-black uppercase tracking-[0.2em] mt-1">Administrator</p>
            </div>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto custom-scrollbar">
            @php
                $activeClass = "bg-orange-600 text-white shadow-lg shadow-orange-900/40 hover:bg-orange-500";
                $inactiveClass = "text-slate-400 hover:bg-white/10 hover:text-white";
                $baseClass = "flex items-center px-4 py-3 rounded-xl transition-all duration-300 group";
            @endphp

            {{-- KELOMPOK 1: UTAMA --}}
            <div class="px-4 mt-2 mb-2">
                <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">Utama</span>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="{{ $baseClass }} {{ request()->routeIs('admin.dashboard') ? $activeClass : $inactiveClass }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="mr-3 h-5 w-5 transition-transform group-hover:scale-110">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0V3.75m0 12.75V15m0 1.5h7.5m0 0V5.25" />
                </svg>
                <span class="text-sm font-bold">Dashboard</span>
            </a>

            {{-- KELOMPOK 2: MANAJEMEN KOLEKSI --}}
            <div class="px-4 mt-6 mb-2">
                <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">Manajemen Koleksi</span>
            </div>
            <a href="{{ route('admin.categories.index') }}" class="{{ $baseClass }} {{ request()->routeIs('admin.categories.*') ? $activeClass : $inactiveClass }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="mr-3 h-5 w-5 transition-transform group-hover:scale-110">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.625-1.219c.122-.119.294-.176.467-.149l3.07.472a1.5 1.5 0 0 1 1.253 1.226l.473 3.07c.026.173-.03.345-.149.467m-11.216-4.582a1.5 1.5 0 0 1 1.226-1.253l3.07-.473c.173-.026.345.03-.467.149m-3.311 3.311c.119.122.176.294.149.467l-.472 3.07a1.5 1.5 0 0 1-1.226 1.253l-3.07.473c-.173.026-.345-.03-.467-.149" />
                </svg>
                <span class="text-sm font-bold">Kategori Buku</span>
            </a>
            <a href="{{ route('admin.books.index') }}" class="{{ $baseClass }} {{ request()->routeIs('admin.books.*') ? $activeClass : $inactiveClass }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="mr-3 h-5 w-5 transition-transform group-hover:scale-110">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18c-2.305 0-4.408.867-6 2.292m0-14.25v14.25" />
                </svg>
                <span class="text-sm font-bold">Data Buku</span>
            </a>

            {{-- KELOMPOK 3: PENGGUNA & INTERAKSI --}}
            <div class="px-4 mt-6 mb-2">
                <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">Pengguna & Interaksi</span>
            </div>
            <a href="{{ route('admin.users.index') }}" class="{{ $baseClass }} {{ request()->routeIs('admin.users.*') ? $activeClass : $inactiveClass }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="mr-3 h-5 w-5 transition-transform group-hover:scale-110">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-3.833-6.247 4.125 4.125 0 0 0-3.833 6.247ZM15 19.128a9.38 9.38 0 0 1-2.625.372 9.337 9.337 0 0 1-4.121-.952 4.125 4.125 0 0 1 3.833-6.247 4.125 4.125 0 0 1 3.833 6.247ZM15 19.128v.003c0 .545-.455.997-1 1h-4c-.545 0-1-.455-1-1v-.003M7.5 14.25a4.125 4.125 0 1 0 0-8.25 4.125 4.125 0 0 0 0 8.25ZM16.5 14.25a4.125 4.125 0 1 0 0-8.25 4.125 4.125 0 0 0 0 8.25Z" />
                </svg>
                <span class="text-sm font-bold">Data Anggota</span>
            </a>
            <a href="{{ route('admin.reviews.index') }}" class="{{ $baseClass }} {{ request()->routeIs('admin.reviews.*') ? $activeClass : $inactiveClass }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="mr-3 h-5 w-5 transition-transform group-hover:scale-110">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3h9m-9 3h3m-6.75 4.125a3 3 0 0 0 3 3h10.5a3 3 0 0 0 3-3v-10.5a3 3 0 0 0-3-3H5.25a3 3 0 0 0-3 3v10.5a3 3 0 0 0 3 3Z" />
                </svg>
                <span class="text-sm font-bold">Moderasi Ulasan</span>
            </a>

            {{-- KELOMPOK 4: SIRKULASI & LAPORAN --}}
            <div class="px-4 mt-6 mb-2">
                <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">Sirkulasi & Laporan</span>
            </div>
            <a href="{{ route('admin.rentals.index') }}" class="{{ $baseClass }} justify-between {{ request()->routeIs('admin.rentals.*') ? $activeClass : $inactiveClass }}">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="mr-3 h-5 w-5 transition-transform group-hover:scale-110">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                    </svg>
                    <span class="text-sm font-bold">Transaksi Pinjam</span>
                </div>
            </a>

            <a href="{{ route('admin.reports.index') }}" class="{{ $baseClass }} justify-between {{ request()->routeIs('admin.reports.*') ? $activeClass : $inactiveClass }}">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="mr-3 h-5 w-5 transition-transform group-hover:scale-110">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                    </svg>
                    <span class="text-sm font-bold">Laporan Masuk</span>
                </div>
                @php $pendingReportCount = \App\Models\Report::where('status', 'pending')->count(); @endphp
                @if($pendingReportCount > 0)
                    <span class="bg-red-500 text-white text-[9px] px-2 py-0.5 rounded-full font-black animate-pulse">{{ $pendingReportCount }} BARU</span>
                @endif
            </a>

            {{-- KELOMPOK 5: PENGATURAN --}}
            <div class="pt-4 mt-4 border-t border-white/5">
                <a href="{{ route('profile.edit', ['layout' => 'admin']) }}" class="{{ $baseClass }} {{ request()->routeIs('profile.edit') ? $activeClass : $inactiveClass }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="mr-3 h-5 w-5 transition-transform group-hover:scale-110">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 0 1 1.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.894.15c.542.09.94.56.94 1.109v1.094c0 .55-.398 1.02-.94 1.11l-.894.149c-.424.07-.764.383-.929.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 0 1-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527a1.125 1.125 0 0 1-1.45-.12l-.773-.774a1.125 1.125 0 0 1-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.505-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.108-1.204l-.526-.738a1.125 1.125 0 0 1 .12-1.45l.773-.773a1.125 1.125 0 0 1 1.45-.12l.737.527c.35.25.807.272 1.204.107.398-.165.71-.505.78-.929l.15-.894Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                    <span class="text-sm font-bold">Settings</span>
                </a>
            </div>
        </nav>
    </aside>

    {{-- MAIN CONTENT AREA --}}
 <div class="flex-1 flex flex-col min-w-[100vw] md:min-w-0 bg-[#FDF8F0] transition-all duration-300 text-slate-900 overflow-hidden">
        
     {{-- HEADER --}}
        <header class="bg-black text-white h-16 flex items-center justify-between px-6 shadow-md z-20 flex-shrink-0">
            <div class="flex items-center gap-4">
                <button id="sidebarToggle" class="text-white hover:text-orange-500 transition-all transform active:scale-90 relative z-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <h2 class="text-lg font-black tracking-tight uppercase italic text-orange-500">ADMIN <span class="text-white not-italic font-bold">PANEL</span></h2>
            </div>

            <div class="flex items-center gap-4">
                {{-- LONCENG NOTIFIKASI ADMIN --}}
                @php
                    // Hitung jumlah antrian yang butuh persetujuan (status: pending)
                    $pendingRentals = \App\Models\Borrowing::where('status', 'pending')
                        ->with(['book', 'user'])
                        ->latest()
                        ->get();
                    $pendingCount = $pendingRentals->count();
                @endphp

                <div class="relative group">
                    <button id="notif-btn" onclick="toggleNotifDropdown()" class="relative p-2 text-slate-400 hover:text-white transition-colors focus:outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        @if($pendingCount > 0)
                            <span class="absolute top-1 right-1.5 w-2.5 h-2.5 bg-amber-500 rounded-full border-2 border-black animate-pulse"></span>
                        @endif
                    </button>

                    {{-- DROPDOWN NOTIFIKASI ADMIN --}}
                    <div id="notif-dropdown" class="hidden absolute right-0 mt-3 w-80 bg-white rounded-2xl shadow-2xl border border-slate-100 z-50 overflow-hidden transform origin-top-right transition-all">
                        <div class="p-4 border-b border-slate-50 bg-slate-50 flex justify-between items-center">
                            <h4 class="font-black text-slate-800 text-xs uppercase tracking-widest">Antrian Baru</h4>
                            @if($pendingCount > 0)
                                <span class="bg-amber-100 text-amber-600 px-2 py-0.5 rounded-md text-[9px] font-bold">{{ $pendingCount }} Menunggu</span>
                            @endif
                        </div>
                        <div class="max-h-[300px] overflow-y-auto custom-scrollbar">
                            @if($pendingCount > 0)
                                @foreach($pendingRentals as $rental)
                                    <div class="p-4 border-b border-slate-50 hover:bg-slate-50 transition-colors">
                                        <div class="flex gap-3">
                                            <div class="w-8 h-8 rounded-full bg-amber-100 flex items-center justify-center text-amber-600 shrink-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                                            </div>
                                            <div>
                                                <p class="text-[11px] text-slate-600 leading-tight mb-1">
                                                    <span class="font-bold text-slate-900">{{ $rental->user->name ?? 'Siswa' }}</span> ingin meminjam buku <span class="font-bold text-slate-900">"{{ Str::limit($rental->book->title ?? '-', 20) }}"</span>.
                                                </p>
                                                <p class="text-[9px] font-bold text-amber-500 uppercase">{{ \Carbon\Carbon::parse($rental->created_at)->diffForHumans() }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                <a href="{{ route('admin.rentals.index') }}" class="block w-full text-center py-3 bg-amber-50 text-amber-600 text-[10px] font-black uppercase tracking-widest hover:bg-amber-100 transition-colors">Proses Sekarang</a>
                            @else
                                <div class="p-8 text-center flex flex-col items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-slate-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    <p class="text-xs text-slate-400 font-medium">Belum ada antrian peminjaman.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                {{-- END LONCENG ADMIN --}}

                {{-- WEB SISWA ICON --}}
              <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-4 py-1.5 bg-white/5 border border-white/10 rounded-lg text-[10px] font-black text-slate-400 hover:text-white hover:bg-white/10 transition uppercase tracking-widest">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                    Web Siswa
                </a>
                <button onclick="confirmLogout()" class="bg-red-600/10 hover:bg-red-600 text-red-500 hover:text-white px-4 py-1.5 rounded-lg text-[10px] font-black transition border border-red-600/20 shadow-lg uppercase tracking-widest active:scale-95">
                    Logout
                </button>
            </div>
        </header>

        <main class="flex-1 overflow-x-hidden overflow-y-auto p-6 scroll-smooth">
            <div class="container mx-auto max-w-7xl min-h-[calc(100vh-200px)]">
                @yield('content')
            </div>

          {{-- FOOTER ADMIN --}}
            <footer class="mt-16 py-12 border-t border-slate-200/60 bg-white/30 backdrop-blur-md rounded-t-[3rem]">
                <div class="container mx-auto max-w-7xl px-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-12 items-start">

                        {{-- KOLOM 1: BRAND & ALAMAT --}}
                        <div class="flex flex-col items-center md:items-start text-center md:text-left">
                            <div class="flex items-center gap-3 mb-6 group cursor-default">
                                <div class="w-12 h-12 bg-orange-500 rounded-2xl flex items-center justify-center text-white shadow-xl shadow-orange-500/20 transform group-hover:rotate-12 transition-transform">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-7 h-7">
                                        <path d="M11.47 3.84a.75.75 0 011.06 0l8.69 8.69a.75.75 0 101.06-1.06l-8.689-8.69a2.25 2.25 0 00-3.182 0l-8.69 8.69a.75.75 0 001.061 1.06l8.69-8.69z" />
                                        <path d="M12 5.432l8.159 8.159c.03.03.06.058.091.086v6.198c0 1.035-.84 1.875-1.875 1.875H15a.75.75 0 01-.75-.75v-4.5a.75.75 0 00-.75-.75h-3a.75.75 0 00-.75.75V21a.75.75 0 01-.75.75H5.625a1.875 1.875 0 01-1.875-1.875v-6.198a2.29 2.29 0 00.091-.086L12 5.432z" />
                                    </svg>
                                </div>
                                <span class="text-2xl font-black text-slate-900 uppercase tracking-tighter italic">SMKN 2 <span class="text-orange-600">Purwakarta</span></span>
                            </div>
                            <p class="text-sm font-semibold leading-relaxed text-slate-600 mb-2">Jl. Veteran No.1, Nagri Kaler, Kec. Purwakarta, Kabupaten Purwakarta, Jawa Barat 41115</p>
                        </div>

                        {{-- KOLOM 2: BANTUAN TEKNIS --}}
                        <div class="flex flex-col items-center md:items-start text-center md:text-left">
                            <h4 class="font-black text-slate-900 uppercase tracking-widest text-xs mb-6">Bantuan Teknis</h4>
                            <div class="flex flex-col gap-4">
                                <a href="https://wa.me/6281234567890" target="_blank" class="flex items-center gap-3 text-slate-600 hover:text-orange-600 transition-colors font-medium text-sm group">
                                    <div class="w-8 h-8 rounded-lg bg-white/50 border border-slate-200 flex items-center justify-center text-slate-500 group-hover:bg-orange-600 group-hover:text-white transition-all shadow-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                          <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                    </div>
                                    <span>Hubungi IT Support</span>
                                </a>
                                <a href="mailto:it@smkn2pwk.sch.id" class="flex items-center gap-3 text-slate-600 hover:text-orange-600 transition-colors font-medium text-sm group">
                                    <div class="w-8 h-8 rounded-lg bg-white/50 border border-slate-200 flex items-center justify-center text-slate-500 group-hover:bg-orange-600 group-hover:text-white transition-all shadow-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                    </div>
                                    <span>Lapor Bug / Sistem Error</span>
                                </a>
                            </div>
                        </div>

                        {{-- KOLOM 3: MAPS --}}
                        <div class="w-full h-40 rounded-3xl overflow-hidden shadow-lg border-[4px] border-white group relative">
                            <div class="absolute inset-0 bg-slate-900/10 pointer-events-none group-hover:bg-transparent transition-colors z-10"></div>
                            <iframe
                                src="https://maps.google.com/maps?q=SMKN%202%20Purwakarta&t=&z=15&ie=UTF8&iwloc=&output=embed"
                                class="w-full h-full border-0 grayscale-[30%] group-hover:grayscale-0 transition-all duration-500"
                                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>

                    </div>
                    <div class="mt-12 pt-6 border-t border-slate-200/60 text-center">
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.25em]">© 2026 E-Library SMEKDA - Admin Panel</p>
                    </div>
                </div>
            </footer>
        </main>
    </div>

    {{-- MODAL LOGOUT --}}
    <div id="logoutModal" class="fixed inset-0 z-[999] hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-950/40 backdrop-blur-md" onclick="closeLogoutModal()"></div>
        <div class="relative w-full max-w-sm transform rounded-[2.5rem] border border-white/10 bg-slate-900/80 p-10 text-center shadow-2xl backdrop-blur-2xl">
            <h3 class="mb-3 text-2xl font-black text-white italic">ADMIN <span class="text-orange-500">SIGN OUT</span></h3>
            <p class="mb-10 text-sm font-medium text-slate-400 italic">"Simpan semua perubahan data sebelum Anda keluar dari sesi ini."</p>
            <div class="flex flex-col gap-3">
                <form id="logout-form" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full rounded-2xl bg-orange-600 py-4 text-sm font-bold text-white shadow-lg hover:bg-orange-500 transition-all active:scale-95">Ya, Logout Sekarang</button>
                </form>
                <button onclick="closeLogoutModal()" class="w-full rounded-2xl bg-white/5 py-4 text-sm font-bold text-slate-300 hover:bg-white/10 transition-all">Batal</button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>

        // --- LOGIKA DROPDOWN NOTIFIKASI ADMIN ---
    function toggleNotifDropdown() {
        const dropdown = document.getElementById('notif-dropdown');
        dropdown.classList.toggle('hidden');
    }

    // Tutup dropdown jika klik di luar
    document.addEventListener('click', function(event) {
        const notifBtn = document.getElementById('notif-btn');
        const notifDropdown = document.getElementById('notif-dropdown');
        if (notifBtn && notifDropdown) {
            if (!notifBtn.contains(event.target) && !notifDropdown.contains(event.target)) {
                notifDropdown.classList.add('hidden');
            }
        }
    });

    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('sidebarToggle');
    const modal = document.getElementById('logoutModal');

    if(sidebar && toggleBtn) {
        toggleBtn.addEventListener('click', () => {
            document.documentElement.classList.toggle('sidebar-closed');
            const isClosed = document.documentElement.classList.contains('sidebar-closed');
            localStorage.setItem('sidebarStatus', isClosed ? 'closed' : 'open');
        });
    }

    function confirmLogout() { modal.classList.replace('hidden', 'flex'); }
    function closeLogoutModal() { modal.classList.replace('flex', 'hidden'); }

    @if(session('success'))
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: "{{ session('success') }}", confirmButtonColor: '#F97316' });
    @endif
</script>
</body>
</html>