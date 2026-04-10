<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Library SMEKDA</title>
    <link rel="icon" href="{{ asset('images/logo-smekda.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        html { overflow-y: scroll; }

        /* Mencegah animasi saat loading */
        .preload #sidebar, .preload #sidebar * { transition: none !important; animation: none !important; }
        html.sidebar-closed #sidebar { margin-left: -16rem !important; }
        .scroll-smooth { scroll-behavior: smooth; }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-down { animation: fadeInDown 0.3s ease-out forwards; }

        /* Custom Scrollbar Sidebar Biar Rapi */
        #sidebar-nav::-webkit-scrollbar { width: 4px; }
        #sidebar-nav::-webkit-scrollbar-track { background: transparent; }
        #sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
    </style>

   <script>
    document.documentElement.classList.add('preload');
    if (localStorage.getItem('sidebarStatus') === 'closed' || window.innerWidth < 768) {
        document.documentElement.classList.add('sidebar-closed');
    }
    window.addEventListener('load', () => {
        setTimeout(() => {
            document.documentElement.classList.remove('preload');
        }, 50);
    });
   </script>

</head>
<body class="bg-gray-900 font-sans antialiased flex h-screen overflow-hidden text-slate-200">

    @php
        // Koleksi aktif jika URL ada parameter search ATAU mengandung hash (#)
        $isKoleksiActive = request()->has('search') || str_contains(request()->fullUrl(), '#');
        $isHomeActive = request()->routeIs('dashboard') && !$isKoleksiActive;
    @endphp

    {{-- SIDEBAR DENGAN TAILWIND KETAT --}}
    <aside id="sidebar" class="w-64 absolute md:relative h-full flex flex-col flex-shrink-0 transition-all duration-300 z-40 shadow-2xl bg-[#171c24] border-r border-white/5">

      {{-- PROFILE SECTION --}}
      {{-- PROFILE SECTION --}}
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
                
                <div class="absolute -bottom-1 -right-1 bg-orange-500 w-4 h-4 rounded-full border-2 border-[#171c24]"></div>
            </div>

            <div class="w-full">
                <h4 class="font-bold text-sm truncate text-white tracking-tight">{{ Auth::user()->name }}</h4>
                <p class="text-[10px] text-orange-500 font-black uppercase tracking-[0.2em] mt-1">
                    @if(Auth::user()->usertype === 'admin') Administrator @else {{ Auth::user()->class ?? 'Siswa SMEKDA' }} @endif
                </p>
            </div>
        </div>
        
        {{-- NAV --}}
        <nav class="flex-1 overflow-y-scroll py-2" id="sidebar-nav">

            {{-- UTAMA --}}
            <div class="text-[10px] font-bold uppercase tracking-[0.05em] text-[#64748b] px-6 pt-6 pb-2">Utama</div>

            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-[10px] mx-4 rounded-lg transition-all duration-200 {{ $isHomeActive ? 'bg-[#ea580c] text-white' : 'text-[#94a3b8] hover:bg-white/5 hover:text-[#e2e8f0]' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 flex-shrink-0 {{ $isHomeActive ? 'opacity-100' : 'opacity-80' }}">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>
                <span class="text-[13px] font-medium">Home</span>
            </a>

            {{-- PERPUSTAKAAN --}}
            <div class="text-[10px] font-bold uppercase tracking-[0.05em] text-[#64748b] px-6 pt-6 pb-2">Perpustakaan</div>

            <button onclick="toggleKoleksi()" id="nav-koleksi-parent" class="w-[calc(100%-2rem)] flex items-center justify-between px-4 py-[10px] mx-4 rounded-lg transition-all duration-200 outline-none {{ $isKoleksiActive ? 'bg-[#ea580c] text-white' : 'text-[#94a3b8] hover:bg-white/5 hover:text-[#e2e8f0]' }}">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 flex-shrink-0 {{ $isKoleksiActive ? 'opacity-100' : 'opacity-80' }}">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 1 18 18c-2.305 0-4.408.867-6 2.292m0-14.25v14.25" />
                    </svg>
                    <span class="text-[13px] font-medium">Koleksi Buku</span>
                </div>
                <svg id="chevron-icon" xmlns="http://www.w3.org/2000/svg" class="w-[14px] h-[14px] transition-transform duration-300 {{ $isKoleksiActive ? 'rotate-180' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div id="koleksi-dropdown" class="{{ $isKoleksiActive ? '' : 'hidden' }} animate-fade-in-down flex flex-col mt-1">
                <a href="{{ route('dashboard') }}#top-rated" class="flex items-center gap-2 pl-[3.25rem] pr-4 py-2 text-[12px] font-medium transition-all duration-150 text-[#64748b] hover:text-[#ea580c]">
                    <span class="text-xs">-</span> Top Rated
                </a>
                <a href="{{ route('dashboard') }}#most-read" class="flex items-center gap-2 pl-[3.25rem] pr-4 py-2 text-[12px] font-medium transition-all duration-150 text-[#64748b] hover:text-[#ea580c]">
                    <span class="text-xs">-</span> Most Read
                </a>
                <a href="{{ route('dashboard') }}#new-arrival" class="flex items-center gap-2 pl-[3.25rem] pr-4 py-2 text-[12px] font-medium transition-all duration-150 text-[#64748b] hover:text-[#ea580c]">
                    <span class="text-xs">-</span> New Arrival
                </a>
                <a href="{{ route('dashboard') }}#all-collection" class="flex items-center gap-2 pl-[3.25rem] pr-4 py-2 text-[12px] font-medium transition-all duration-150 text-[#64748b] hover:text-[#ea580c]">
                    <span class="text-xs">-</span> Explore Collection
                </a>
            </div>

            {{-- AKTIVITAS --}}
            <div class="text-[10px] font-bold uppercase tracking-[0.05em] text-[#64748b] px-6 pt-6 pb-2">Aktivitas</div>

            <a href="{{ route('my.books') }}" class="flex items-center gap-3 px-4 py-[10px] mx-4 rounded-lg transition-all duration-200 {{ request()->routeIs('my.books') ? 'bg-[#ea580c] text-white' : 'text-[#94a3b8] hover:bg-white/5 hover:text-[#e2e8f0]' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('my.books') ? 'opacity-100' : 'opacity-80' }}">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <span class="text-[13px] font-medium">Peminjaman</span>
            </a>

            <a href="{{ route('wishlist.index') }}" class="flex items-center gap-3 px-4 py-[10px] mx-4 rounded-lg transition-all duration-200 {{ request()->routeIs('wishlist.index') ? 'bg-[#ea580c] text-white' : 'text-[#94a3b8] hover:bg-white/5 hover:text-[#e2e8f0]' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('wishlist.index') ? 'opacity-100' : 'opacity-80' }}">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                </svg>
                <span class="text-[13px] font-medium">Rak Simpanan</span>
            </a>

            {{-- PENGATURAN --}}
            <div class="text-[10px] font-bold uppercase tracking-[0.05em] text-[#64748b] px-6 pt-6 pb-2">Pengaturan</div>

            <a href="{{ route('profile.edit', ['layout' => 'student']) }}" class="flex items-center gap-3 px-4 py-[10px] mx-4 rounded-lg transition-all duration-200 {{ request()->routeIs('profile.edit') ? 'bg-[#ea580c] text-white' : 'text-[#94a3b8] hover:bg-white/5 hover:text-[#e2e8f0]' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('profile.edit') ? 'opacity-100' : 'opacity-80' }}">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 0 1 1.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.894.15c.542.09.94.56.94 1.109v1.094c0 .55-.398 1.02-.94 1.11l-.894.149c-.424.07-.764.383-.929.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 0 1-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527a1.125 1.125 0 0 1-1.45-.12l-.773-.774a1.125 1.125 0 0 1-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.505-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.108-1.204l-.526-.738a1.125 1.125 0 0 1 .12-1.45l.773-.773a1.125 1.125 0 0 1 1.45-.12l.737.527c.35.25.807.272 1.204.107.398-.165.71-.505.78-.929l.15-.894Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                </svg>
                <span class="text-[13px] font-medium">Edit Profil</span>
            </a>

            <div style="height: 1rem;"></div>
        </nav>
    </aside>

    {{-- MAIN AREA --}}
   <div class="flex-1 flex flex-col min-w-[100vw] md:min-w-0 bg-[#FDF8F0] transition-all duration-300 text-slate-900 overflow-hidden">
       <header class="bg-black text-white h-16 flex items-center justify-between px-6 shadow-md z-20 flex-shrink-0">
            <div class="flex items-center gap-4">
                <button id="sidebarToggle" class="text-white hover:text-orange-500 transition-all transform active:scale-90 relative z-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                </button>
                <h2 class="text-lg font-black tracking-tight uppercase">SMEKDA <span class="text-orange-500 tracking-normal capitalize font-bold">Library</span></h2>
            </div>

            {{-- SEARCH BAR --}}
            @if(request()->routeIs('dashboard') || request()->routeIs('my.books') || request()->routeIs('wishlist.index'))
            <div class="flex-1 max-w-md mx-6 hidden md:flex items-center justify-center self-center h-full">
                <form id="navbar-search-form" action="{{ url()->current() }}" method="GET" class="w-full m-0 p-0 flex items-center">
                    <div class="relative group w-full flex items-center">
                        <input type="text" id="navbar-search-input" name="search" value="{{ request('search') }}"
                               placeholder="{{ request()->routeIs('dashboard') ? 'Cari koleksi buku...' : (request()->routeIs('my.books') ? 'Cari riwayat peminjaman...' : 'Cari di rak simpanan...') }}"
                               class="w-full pl-11 pr-4 py-2 m-0 rounded-xl border border-white/10 bg-white/5 text-white placeholder-slate-500 focus:ring-2 focus:ring-orange-500 focus:bg-white/10 transition-all text-sm outline-none">
                        <span class="absolute left-4 text-slate-500 group-focus-within:text-orange-500 pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        </span>
                    </div>
                </form>
            </div>
            @else
            <div class="flex-1"></div>
            @endif

            <div class="flex items-center gap-4">
                {{-- LONCENG NOTIFIKASI --}}
                @php
                    $lateBorrowingsLayout = \App\Models\Borrowing::where('user_id', Auth::id())
                        ->where('status', 'borrowed')
                        ->where('return_date', '<', now())
                        ->with('book')
                        ->get();
                    $lateCount = $lateBorrowingsLayout->count();
                @endphp

                <div class="relative group">
                    <button id="notif-btn" onclick="toggleNotifDropdown()" class="relative p-2 text-slate-400 hover:text-white transition-colors focus:outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        @if($lateCount > 0)
                            <span class="absolute top-1 right-1.5 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-black animate-pulse"></span>
                        @endif
                    </button>

                    {{-- DROPDOWN NOTIFIKASI --}}
                    <div id="notif-dropdown" class="hidden absolute right-0 mt-3 w-80 bg-white rounded-2xl shadow-2xl border border-slate-100 z-50 overflow-hidden transform origin-top-right transition-all">
                        <div class="p-4 border-b border-slate-50 bg-slate-50 flex justify-between items-center">
                            <h4 class="font-black text-slate-800 text-xs uppercase tracking-widest">Notifikasi</h4>
                            @if($lateCount > 0)
                                <span class="bg-red-100 text-red-600 px-2 py-0.5 rounded-md text-[9px] font-bold">{{ $lateCount }} Baru</span>
                            @endif
                        </div>
                        <div class="max-h-[300px] overflow-y-auto custom-scrollbar">
                            @if($lateCount > 0)
                                @foreach($lateBorrowingsLayout as $late)
                                  @php
                                    $lateDays = intval(\Carbon\Carbon::parse($late->return_date)->startOfDay()->diffInDays(now()->startOfDay()));
                                    $fine = $lateDays * 1000;
                                  @endphp
                                    <div class="p-4 border-b border-slate-50 hover:bg-slate-50 transition-colors">
                                        <div class="flex gap-3">
                                            <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center text-red-600 shrink-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                            </div>
                                            <div>
                                                <p class="text-[11px] text-slate-600 leading-tight mb-1">
                                                    Buku <span class="font-bold text-slate-900">"{{ $late->book->title }}"</span> terlambat <span class="text-red-600 font-bold">{{ $lateDays }} hari</span>.
                                                </p>
                                                <p class="text-[10px] font-black text-red-500">Denda: Rp {{ number_format($fine) }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                <a href="{{ route('my.books') }}" class="block w-full text-center py-3 bg-red-50 text-red-600 text-[10px] font-black uppercase tracking-widest hover:bg-red-100 transition-colors">Lihat Peminjaman</a>
                            @else
                                <div class="p-8 text-center flex flex-col items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-slate-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    <p class="text-xs text-slate-400 font-medium">Belum ada notifikasi baru.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                @if(Auth::user()->usertype === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="bg-orange-600 hover:bg-orange-700 text-white px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-widest transition">Admin Panel</a>
                @endif
                <button onclick="confirmLogout()" class="bg-red-600/10 hover:bg-red-600 text-red-500 hover:text-white px-4 py-1.5 rounded-lg text-xs font-bold transition">Logout</button>
            </div>
        </header>

        <main id="main-scroll-area" class="flex-1 overflow-x-hidden overflow-y-scroll p-6 scroll-smooth">
            <div id="main-content-area" class="container mx-auto max-w-7xl min-h-[calc(100vh-200px)]">
                @yield('content')
            </div>

            {{-- FOOTER SISWA --}}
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

                        {{-- KOLOM 2: BANTUAN & KONTAK --}}
                        <div class="flex flex-col items-center md:items-start text-center md:text-left">
                            <h4 class="font-black text-slate-900 uppercase tracking-widest text-xs mb-6">Butuh Bantuan?</h4>
                            <div class="flex flex-col gap-4">
                                <a href="https://wa.me/6281234567890" target="_blank" class="flex items-center gap-3 text-slate-600 hover:text-orange-600 transition-colors font-medium text-sm group">
                                    <div class="w-8 h-8 rounded-lg bg-white/50 border border-slate-200 flex items-center justify-center text-slate-500 group-hover:bg-orange-600 group-hover:text-white transition-all shadow-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                          <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                    </div>
                                    <span>Chat Admin Perpus</span>
                                </a>
                              <button type="button" onclick="openReportModal()" class="flex items-center gap-3 text-slate-600 hover:text-orange-600 transition-colors font-medium text-sm group">
                                    <div class="w-8 h-8 rounded-lg bg-white/50 border border-slate-200 flex items-center justify-center text-slate-500 group-hover:bg-orange-600 group-hover:text-white transition-all shadow-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" stroke-width="2">
                                          <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v10a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <span>Lapor Masalah Akun</span>
                                </button>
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
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.25em]">© 2026 E-Library SMEKDA - Created for Excellence</p>
                    </div>
                </div>
            </footer>
        </main>
    </div>

    {{-- MODAL LOGOUT --}}
    <div id="logoutModal" class="fixed inset-0 z-[999] hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-950/40 backdrop-blur-md" onclick="closeLogoutModal()"></div>
        <div class="relative w-full max-w-sm rounded-[2.5rem] bg-slate-900/80 p-10 text-center shadow-2xl backdrop-blur-2xl transition-all">
            <h3 class="mb-3 text-2xl font-black text-white">Mau logout?</h3>
            <form method="POST" action="{{ route('logout') }}">@csrf <button type="submit" class="w-full rounded-2xl bg-orange-600 py-4 font-bold text-white mb-2 hover:bg-orange-500 transition-all">Ya, Logout</button></form>
            <button onclick="closeLogoutModal()" class="w-full text-slate-400">Batal</button>
        </div>
    </div>

    {{-- MODAL REPORT / LAPORAN --}}
    <div id="reportModal" class="fixed inset-0 z-[999] hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-950/40 backdrop-blur-md" onclick="closeReportModal()"></div>
        <div class="relative w-full max-w-md transform rounded-[2.5rem] border border-white/10 bg-slate-900/80 p-10 shadow-2xl backdrop-blur-2xl">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-black text-white italic">Kirim <span class="text-orange-500">Laporan</span></h3>
                <button onclick="closeReportModal()" class="text-slate-400 hover:text-white transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <p class="mb-8 text-xs font-medium text-slate-400 leading-relaxed">
                Punya kendala dengan akun, sistem, atau menemukan *bug*? Jangan ragu untuk melaporkannya kepada Admin.
            </p>

            <form method="POST" action="{{ route('report.store') }}" class="flex flex-col gap-5">
                @csrf
                <div class="flex flex-col gap-2">
                    <label class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Kategori Kendala</label>
                    <select name="type" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:ring-2 focus:ring-orange-500 transition-all appearance-none cursor-pointer">
                        <option value="" disabled selected class="text-slate-900">Pilih Kategori...</option>
                        <option value="akun" class="text-slate-900">Masalah Akun / Profil</option>
                        <option value="sistem" class="text-slate-900">Error Sistem / Bug Aplikasi</option>
                        <option value="lainnya" class="text-slate-900">Lainnya</option>
                    </select>
                </div>
                <div class="flex flex-col gap-2">
                    <label class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Detail Kendala</label>
                    <textarea name="message" rows="4" required placeholder="Jelaskan secara detail masalah yang kamu alami..." class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-orange-500 transition-all resize-none custom-scrollbar"></textarea>
                </div>
                <button type="submit" class="w-full mt-4 rounded-2xl bg-orange-600 py-4 text-xs font-black text-white shadow-lg hover:bg-orange-500 transition-all active:scale-95 uppercase tracking-widest">
                    Kirim Laporan
                </button>
            </form>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function toggleNotifDropdown() {
        const dropdown = document.getElementById('notif-dropdown');
        dropdown.classList.toggle('hidden');
    }

    document.addEventListener('click', function(event) {
        const notifBtn = document.getElementById('notif-btn');
        const notifDropdown = document.getElementById('notif-dropdown');
        if (notifBtn && notifDropdown) {
            if (!notifBtn.contains(event.target) && !notifDropdown.contains(event.target)) {
                notifDropdown.classList.add('hidden');
            }
        }
    });

    function toggleKoleksi() {
        const dropdown = document.getElementById('koleksi-dropdown');
        const chevron = document.getElementById('chevron-icon');
        if (dropdown && chevron) {
            dropdown.classList.toggle('hidden');
            chevron.classList.toggle('rotate-180');
        }
    }

    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('sidebarToggle');

    if(sidebar && toggleBtn) {
        toggleBtn.addEventListener('click', () => {
            document.documentElement.classList.toggle('sidebar-closed');
            const isClosed = document.documentElement.classList.contains('sidebar-closed');
            localStorage.setItem('sidebarStatus', isClosed ? 'closed' : 'open');
        });
    }

    function performScroll(hash) {
        if (!hash || hash === "#") return;
        const mainArea = document.getElementById('main-scroll-area');
        const target = document.querySelector(hash);
        if (target && mainArea) {
            const top = target.getBoundingClientRect().top + mainArea.scrollTop - mainArea.getBoundingClientRect().top;
            mainArea.scrollTo({ top: top - 20, behavior: 'smooth' });
        } else if (window.location.pathname.endsWith('/dashboard')) {
            window.location.href = "{{ route('dashboard') }}" + hash;
        }
    }

    function checkHashScroll() {
        const hash = window.location.hash;
        const pathname = window.location.pathname;
        if (pathname.endsWith('/dashboard') && hash) {
            setTimeout(() => performScroll(hash), 150);
        }
    }

    window.addEventListener('load', checkHashScroll);
    window.addEventListener('hashchange', checkHashScroll);

    document.querySelectorAll('#koleksi-dropdown a').forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href.includes('#')) {
                const targetHash = href.substring(href.indexOf('#'));
                if (window.location.hash === targetHash) {
                    e.preventDefault();
                    performScroll(targetHash);
                }
            }
        });
    });

    const navSearchInput = document.getElementById('navbar-search-input');
    const navSearchForm = document.getElementById('navbar-search-form');
    const mainContentArea = document.getElementById('main-content-area');
    let searchTimeout = null;

   const performNavSearch = () => {
        const query = navSearchInput.value;
        const pathname = window.location.pathname;
        const url = new URL(window.location.origin + pathname);
        if (query) url.searchParams.set('search', query);

        window.history.pushState({}, '', url);

        if (mainContentArea) {
            mainContentArea.innerHTML = `
                <div class="animate-pulse w-full max-w-6xl mx-auto mt-8">
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                        <div class="flex items-center gap-5">
                            <div class="w-2 h-14 bg-slate-200/60 rounded-full"></div>
                            <div>
                                <div class="h-8 bg-slate-200/60 rounded-lg w-48 mb-2"></div>
                                <div class="h-3 bg-slate-200/60 rounded-full w-64"></div>
                            </div>
                        </div>
                        <div class="h-10 bg-slate-200/60 rounded-2xl w-32"></div>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-10">
                        ${Array(8).fill(`
                            <div class="bg-white rounded-[3rem] shadow-xl border border-slate-50 overflow-hidden">
                                <div class="h-80 bg-slate-200/60"></div>
                                <div class="p-8">
                                    <div class="h-5 bg-slate-200/60 rounded-full w-3/4 mb-3"></div>
                                    <div class="h-3 bg-slate-200/60 rounded-full w-1/2 mb-8"></div>
                                    <div class="flex justify-between items-center pt-6 border-t border-slate-50">
                                        <div class="h-3 bg-slate-200/60 rounded-full w-16"></div>
                                        <div class="h-3 bg-slate-200/60 rounded-full w-20"></div>
                                    </div>
                                </div>
                            </div>
                        `).join('')}
                    </div>
                </div>
            `;
        }

        fetch(url)
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newContent = doc.getElementById('main-content-area');
                if (newContent && mainContentArea) {
                    mainContentArea.innerHTML = newContent.innerHTML;
                    if (typeof initDragScroll === "function") initDragScroll();
                }
            })
            .catch(err => console.error('Pencarian gagal:', err));
    };

    if(navSearchInput) {
        navSearchInput.addEventListener('input', () => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(performNavSearch, 300);
        });
    }

    if(navSearchForm) {
        navSearchForm.addEventListener('submit', (e) => {
            e.preventDefault();
            performNavSearch();
        });
    }

    function confirmLogout() { document.getElementById('logoutModal').classList.replace('hidden', 'flex'); }
    function closeLogoutModal() { document.getElementById('logoutModal').classList.replace('flex', 'hidden'); }

    function openReportModal() { document.getElementById('reportModal').classList.replace('hidden', 'flex'); }
    function closeReportModal() { document.getElementById('reportModal').classList.replace('flex', 'hidden'); }

    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Terkirim!',
            text: "{{ session('success') }}",
            confirmButtonColor: '#ea580c',
            background: '#111827',
            color: '#fff'
        });
    @endif
</script>
</body>
</html>