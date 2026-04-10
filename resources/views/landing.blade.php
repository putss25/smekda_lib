<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMEKDA Library - Profesional & Terpercaya</title>
    <link rel="icon" href="{{ asset('images/logo-smekda.png') }}" type="image/png">

    <meta name="description" content="Akses literatur digital resmi SMKN 2 Purwakarta. Ribuan buku pelajaran dan referensi tersedia dalam genggaman.">
    <meta name="keywords" content="E-Library, SMKN 2 Purwakarta, Perpustakaan Digital, SMEKDA">

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    {{-- Library 3D Tilt Effect --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.8.0/vanilla-tilt.min.js"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; letter-spacing: -0.01em; background-color: #FAFAF9; }
        html { scroll-behavior: smooth; background-color: #FAFAF9; }

        /* FIX: Agar saat klik anchor link, judul section tidak tertutup Navbar */
        section[id] { scroll-margin-top: 5rem; }

        /* Background Pattern Terkini */
        .bg-pattern { background-image: radial-gradient(#e2e8f0 1px, transparent 1px); background-size: 24px 24px; }

        /* Custom Text Selection */
        ::selection { background: rgba(234, 88, 12, 0.2); color: #ea580c; }
        ::-moz-selection { background: rgba(234, 88, 12, 0.2); color: #ea580c; }

        /* Utility Classes */
        .smooth-clip { isolation: isolate; }
        .smooth-img { -webkit-backface-visibility: hidden; backface-visibility: hidden; transform: translateZ(0); }
        .text-gradient { background-clip: text; -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

        /* Animasi Gradient Text */
        .animate-gradient-x { background-size: 200% 200%; animation: gradient-x 5s ease infinite; }
        @keyframes gradient-x {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #FAFAF9; }
        ::-webkit-scrollbar-thumb { background: #ea580c; border-radius: 10px; border: 2px solid #FAFAF9; }

        /* Custom Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0px) scale(1); }
            50% { transform: translateY(-20px) scale(1.02); }
        }
        @keyframes float-delayed {
            0%, 100% { transform: translateY(0px) scale(1); }
            50% { transform: translateY(-15px) scale(1.05); }
        }
        .animate-float { animation: float 7s ease-in-out infinite; }
        .animate-float-delayed { animation: float-delayed 9s ease-in-out infinite; animation-delay: 2s; }

       /* Pita Berjalan (Marquee) FIX SEAMLESS */
        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); } 
        }
        .marquee-wrapper { 
            display: flex; 
            overflow: hidden; 
            width: 100%;
        }
        .marquee-content { 
            display: flex; 
            animation: marquee 30s linear infinite; 
            width: max-content; 
        }
        .marquee-item {
            display: flex;
            align-items: center;
            gap: 1.5rem; 
            padding-right: 1.5rem; 
        }

        /* FAQ Accordion Transition */
        .faq-content { transition: max-height 0.4s ease-out, padding 0.4s ease, opacity 0.3s; max-height: 0; opacity: 0; overflow: hidden; }
        .faq-content.open { opacity: 1; }

        /* Efek Partikel Bintang (Starry Night) */
        @keyframes drift-up {
            0% { transform: translateY(0) scale(1); opacity: 0; }
            50% { opacity: 0.8; transform: translateY(-50px) scale(1.5); }
            100% { transform: translateY(-100px) scale(0.5); opacity: 0; }
        }
        .star-particle { position: absolute; border-radius: 50%; background: white; pointer-events: none; mix-blend-mode: screen; }

        /* GAYA KARTU TESTIMONI */
        .testimonial-card {
            background: linear-gradient(145deg, rgba(30,41,59,0.8) 0%, rgba(15,23,42,0.9) 100%);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .glow-blue:hover { border-color: rgba(59, 130, 246, 0.5); box-shadow: 0 0 50px -10px rgba(59, 130, 246, 0.4), inset 0 0 20px -10px rgba(59, 130, 246, 0.3); transform: translateY(-5px); }
        .glow-orange-active { border-color: rgba(249, 115, 22, 0.6); box-shadow: 0 0 60px -15px rgba(249, 115, 22, 0.5), inset 0 0 30px -15px rgba(249, 115, 22, 0.3); transform: scale(1.05); z-index: 10; }
        .glow-green:hover { border-color: rgba(16, 185, 129, 0.5); box-shadow: 0 0 50px -10px rgba(16, 185, 129, 0.4), inset 0 0 20px -10px rgba(16, 185, 129, 0.3); transform: translateY(-5px); }

        /* CUSTOM EFFECT NAVBAR */
        .nav-link {
            position: relative;
            transition: all 0.2s ease-in-out;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -4px;
            left: 0;
            background-color: #ea580c; 
            transition: width 0.2s ease-in-out; 
        }
        .nav-link:hover::after {
            width: 100%;
        }

        /* LOADING ANIMATION FOR SEARCH */
        .search-loading-dots::after {
            content: '...';
            animation: blink 1.5s steps(4, end) infinite;
        }
        @keyframes blink {
            0%, 20% { color: rgba(255,255,255,0); text-shadow: .25em 0 0 rgba(255,255,255,0), .5em 0 0 rgba(255,255,255,0); }
            40% { color: white; text-shadow: .25em 0 0 rgba(255,255,255,0), .5em 0 0 rgba(255,255,255,0); }
            60% { text-shadow: .25em 0 0 white, .5em 0 0 rgba(255,255,255,0); }
            80%, 100% { text-shadow: .25em 0 0 white, .5em 0 0 white; }
        }
    </style>
</head>
<body class="bg-[#FAFAF9] bg-pattern text-slate-900 overflow-x-hidden relative min-h-screen">

    {{-- SCROLL PROGRESS BAR --}}
    <div id="scroll-progress" class="fixed top-0 left-0 h-1 md:h-1 bg-gradient-to-r from-orange-400 via-orange-500 to-orange-600 z-[105] w-0 transition-all duration-150 ease-out shadow-[0_0_10px_rgba(234,88,12,0.8)]"></div>

    {{-- LAYAR LOADING (PRELOADER) --}}
    <div id="preloader" class="fixed inset-0 z-[9999] bg-[#FAFAF9] flex flex-col items-center justify-center transition-opacity duration-700">
        <div class="relative w-16 h-16 md:w-20 md:h-20">
            <div class="absolute inset-0 border-4 border-orange-200/50 rounded-full"></div>
            <div class="absolute inset-0 border-4 border-orange-600 rounded-full border-t-transparent animate-spin"></div>
        </div>
        <p class="mt-6 font-black text-slate-900 tracking-[0.3em] text-[10px] md:text-xs uppercase animate-pulse">SMEKDA<span class="text-orange-600">Lib</span></p>
    </div>

    {{-- DEKORASI BACKGROUND BLOB DENGAN PARALLAX --}}
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10 pointer-events-none">
        <div id="parallax-blob-1" class="absolute top-[-5%] left-[-10%] w-72 h-72 md:w-[500px] md:h-[500px] bg-orange-400/30 rounded-full mix-blend-multiply filter blur-[100px] md:blur-[120px] animate-float transition-transform duration-300 ease-out"></div>
        <div id="parallax-blob-2" class="absolute top-[15%] right-[-5%] w-64 h-64 md:w-[400px] md:h-[400px] bg-amber-300/30 rounded-full mix-blend-multiply filter blur-[90px] md:blur-[110px] animate-float-delayed transition-transform duration-300 ease-out"></div>
    </div>

    {{-- 1. NAVBAR DYNAMIC --}}
    <nav id="main-navbar" class="fixed top-0 w-full z-[100] transition-all duration-500 py-4" data-aos="fade-down" data-aos-duration="800">
        <div class="max-w-7xl mx-auto px-4 md:px-8">
            <div id="navbar-inner" class="flex items-center justify-between transition-all duration-500 rounded-2xl px-6 py-3 border border-transparent">
                <div class="flex items-center gap-3 cursor-pointer hover:scale-105 transition-transform duration-300">
                    <img id="nav-logo" src="{{ asset('images/logo-smekda.png') }}" alt="Logo SMEKDA" class="h-9 md:h-10 w-auto object-contain transition-all filter brightness-0 invert">
                    <span id="nav-brand" class="font-black text-xl md:text-2xl tracking-tighter text-white uppercase italic transition-colors duration-300 drop-shadow-md">SMEKDA<span id="nav-brand-sub" class="text-orange-400 transition-colors duration-300">Lib</span></span>
                </div>

                <div class="hidden md:flex items-center gap-8 text-xs font-bold uppercase tracking-widest" id="navbar-links">
                    <a href="#koleksi" class="nav-link text-white hover:text-slate-400 hover:italic">Koleksi</a>
                    <a href="#carakerja" class="nav-link text-white hover:text-slate-400 hover:italic">Panduan</a>
                    <a href="#faq" class="nav-link text-white hover:text-slate-400 hover:italic">Bantuan</a>
                    <div id="nav-divider" class="h-4 w-[1px] bg-white/30 transition-colors duration-300"></div>
                    <a href="{{ route('login') }}" id="nav-login" class="text-white hover:text-orange-400 transition-colors duration-200">Masuk</a>
                    <a href="{{ route('register') }}" class="px-6 py-2.5 bg-gradient-to-r from-orange-600 to-orange-500 text-white rounded-xl hover:from-slate-900 hover:to-slate-800 transition-all duration-300 shadow-[0_10px_20px_rgba(234,88,12,0.3)] active:scale-95">Daftar</a>
                </div>

                <button id="mobile-menu-btn" class="md:hidden p-2 text-white focus:outline-none transition-colors duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16m-7 6h7" /></svg>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="hidden absolute top-full left-4 right-4 bg-white/95 backdrop-blur-xl border border-slate-100 rounded-2xl p-6 space-y-4 shadow-2xl mt-2">
            <a href="#koleksi" class="block text-xs font-black uppercase tracking-widest text-slate-500 hover:text-orange-600">Koleksi Buku</a>
            <a href="#carakerja" class="block text-xs font-black uppercase tracking-widest text-slate-500 hover:text-orange-600">Panduan Pinjam</a>
            <a href="#faq" class="block text-xs font-black uppercase tracking-widest text-slate-500 hover:text-orange-600">Bantuan FAQ</a>
            <hr class="border-slate-100">
            <a href="{{ route('login') }}" class="block text-xs font-black uppercase tracking-widest text-slate-900 hover:text-orange-600">Masuk Akun</a>
            <a href="{{ route('register') }}" class="block text-center py-3 bg-orange-500 text-white rounded-xl text-xs font-black uppercase tracking-widest shadow-lg mt-2">Daftar Sekarang</a>
        </div>
    </nav>

    {{-- 2. HERO SECTION --}}
    <section class="relative w-full min-h-[100vh] flex flex-col justify-center overflow-hidden pt-28 pb-10">
        <div class="absolute inset-0 w-full h-full bg-slate-900 z-0">
            <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&q=80&w=2500"
                 alt="Library Background"
                 class="w-full h-full object-cover transform scale-100 group-hover:scale-110 transition-transform duration-[20s] ease-out opacity-60 md:opacity-70">
        </div>
        <div class="absolute inset-0 bg-gradient-to-b from-slate-900/50 via-slate-900/60 to-slate-900/95 z-10 pointer-events-none"></div>
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-transparent via-transparent to-slate-900/90 z-10 pointer-events-none"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[300px] md:w-[600px] h-[300px] md:h-[600px] bg-orange-500/20 rounded-full blur-[100px] md:blur-[150px] z-10 pointer-events-none animate-pulse"></div>

        <div class="relative z-20 w-full max-w-7xl mx-auto px-4 md:px-6 flex flex-col h-full justify-between flex-1">
            <div class="flex flex-col items-center justify-center w-full max-w-5xl mx-auto flex-1 mt-10 mb-16">
                
                <div data-aos="fade-down" data-aos-duration="1000">
                    <div class="relative inline-flex items-center gap-2 py-2 px-5 rounded-full bg-white/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_30px_rgba(0,0,0,0.5)] mb-6 md:mb-10 overflow-hidden cursor-default">
                        <span class="relative flex h-2.5 w-2.5">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-orange-500"></span>
                        </span>
                        <span class="text-slate-200 text-[10px] md:text-xs font-bold uppercase tracking-[0.25em]">Sistem Perpustakaan Terpadu</span>
                    </div>
                </div>

                <h1 class="text-4xl sm:text-5xl md:text-7xl lg:text-[6.5rem] font-[900] leading-[1.05] tracking-tighter text-white mb-6 drop-shadow-2xl text-center" data-aos="zoom-in-up" data-aos-duration="1200" data-aos-delay="100">
                    Eksplorasi Tanpa <br class="hidden md:block">
                    <span class="relative inline-block mt-2">
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-400 via-amber-300 to-orange-500 animate-gradient-x relative z-10 italic pr-4">Batas.</span>
                    </span>
                </h1>

                <p class="text-sm md:text-lg lg:text-xl text-slate-300/90 leading-relaxed mb-12 max-w-2xl mx-auto font-medium drop-shadow-lg text-center" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
                    Akses seketika ke ribuan literatur digital, modul kejuruan, dan referensi akademik terbaik. Masa depanmu dimulai dari halaman ini.
                </p>

                {{-- FORM SEARCH UTAMA (HERO) - UPDATED --}}
                <div class="w-full max-w-3xl mx-auto px-2 md:px-0 mb-8" data-aos="fade-up" data-aos-delay="300" data-aos-duration="1000">
                    <form id="hero-search-form" action="{{ url('/') }}" method="GET" class="relative group flex items-center shadow-lg rounded-full transition-transform duration-300 hover:scale-[1.01] bg-white/10 backdrop-blur-2xl border border-white/20">
                        <div class="absolute left-6 text-white/50 group-focus-within:text-orange-400 transition-colors duration-300 z-10">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" name="search" id="hero-search-input" value="{{ request('search') }}"
                            placeholder="Cari judul buku, penulis, atau jurusan..."
                            class="w-full pl-14 sm:pl-16 pr-32 md:pr-40 py-5 md:py-7 rounded-full focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500/50 outline-none transition-all duration-500 text-xs sm:text-sm md:text-base font-bold text-white placeholder-white bg-transparent shadow-inner">
                        <button type="submit" id="hero-search-btn" class="absolute right-2 md:right-3 top-1/2 -translate-y-1/2 bg-gradient-to-r from-orange-600 to-orange-500 hover:from-orange-500 hover:to-amber-500 text-white px-6 md:px-10 py-3 md:py-5 rounded-full text-[10px] md:text-xs font-black uppercase tracking-widest transition-all duration-300 shadow-[0_10px_20px_rgba(234,88,12,0.4)] active:scale-95 border border-orange-400/50">
                            Temukan
                        </button>
                    </form>
                </div>

                <div data-aos="fade-in" data-aos-delay="500" data-aos-duration="1000">
                    <p class="text-white/60 text-xs md:text-sm font-medium flex flex-wrap items-center justify-center gap-2">
                        <span>Pencarian Populer:</span>
                        <a href="{{ url('/') }}?search=rpl#koleksi" class="text-white/90 hover:text-orange-400 transition-colors hover:underline underline-offset-4 decoration-orange-400/50">Pemrograman</a>,
                        <a href="{{ url('/') }}?search=tkj#koleksi" class="text-white/90 hover:text-orange-400 transition-colors hover:underline underline-offset-4 decoration-orange-400/50">Jaringan</a>,
                        <a href="{{ url('/') }}?search=novel#koleksi" class="text-white/90 hover:text-orange-400 transition-colors hover:underline underline-offset-4 decoration-orange-400/50">Fiksi</a>
                    </p>
                </div>
            </div>

            <div class="w-full flex flex-col md:flex-row justify-between items-center gap-6 pointer-events-auto">
                <div class="w-full md:w-auto flex flex-col md:flex-row items-center gap-5 bg-black/40 backdrop-blur-xl px-6 py-4 rounded-2xl border border-white/10 hover:border-white/20 transition-all duration-300 hover:-translate-y-2 cursor-default shadow-2xl group/stat" data-aos="fade-right" data-aos-delay="600">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-orange-500/20 to-orange-600/40 border border-orange-500/30 text-orange-400 flex items-center justify-center group-hover/stat:scale-110 transition-transform shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                    </div>
                    <div class="text-center md:text-left">
                        <p class="text-2xl md:text-3xl font-black text-white leading-none tracking-tight"><span class="counter" data-target="{{ $totalBooks ?? 0 }}">0</span>+</p>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1.5">Buku Tersedia</p>
                    </div>
                </div>
                <div class="w-full md:w-auto flex flex-col md:flex-row items-center md:justify-end gap-5 bg-black/40 backdrop-blur-xl px-6 py-4 rounded-2xl border border-white/10 hover:border-white/20 transition-all duration-300 hover:-translate-y-2 cursor-default shadow-2xl group/stat" data-aos="fade-left" data-aos-delay="600">
                    <div class="text-center md:text-right hidden md:block">
                        <p class="text-2xl md:text-3xl font-black text-white leading-none tracking-tight"><span class="counter" data-target="{{ $totalUsers ?? 0 }}">0</span>+</p>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1.5">Pembaca Aktif</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500/20 to-emerald-600/40 border border-emerald-500/30 text-emerald-400 flex items-center justify-center group-hover/stat:scale-110 transition-transform shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    </div>
                    <div class="text-center md:text-right md:hidden">
                        <p class="text-2xl md:text-3xl font-black text-white leading-none tracking-tight"><span class="counter" data-target="{{ $totalUsers ?? 0 }}">0</span>+</p>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1.5">Pembaca Aktif</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. KEUNGGULAN SECTION --}}
    <section id="keunggulan" class="py-20 md:py-32 bg-white relative z-10 w-full">
        <div class="max-w-7xl mx-auto px-4 md:px-6">
            <div class="text-center mb-12 md:mb-20" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-[900] text-slate-900 uppercase italic tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-slate-900 to-slate-600 inline-block pb-1">Kenapa <span class="text-orange-600 bg-none -webkit-text-fill-color-orange-600">SMEKDA Lib?</span></h2>
                <p class="text-slate-500 font-medium mt-3 md:mt-4 text-sm md:text-base max-w-xl mx-auto">Fasilitas digital terbaik yang dirancang khusus untuk mendukung produktivitas dan semangat belajarmu.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
                <div class="interactive-tilt p-8 md:p-10 rounded-[2rem] md:rounded-[2.5rem] bg-gradient-to-b from-white to-slate-50 border border-slate-100 hover:border-orange-200 hover:shadow-[0_20px_40px_-10px_rgba(234,88,12,0.15)] transition-all duration-500 text-center relative overflow-hidden cursor-pointer" data-aos="fade-up" data-aos-delay="100">
                    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-orange-400 to-orange-600 opacity-0 transition-opacity duration-500"></div>
                    <div class="w-16 h-16 md:w-20 md:h-20 bg-orange-50/50 text-orange-600 rounded-[1rem] md:rounded-[1.5rem] flex items-center justify-center mx-auto mb-5 md:mb-6 shadow-sm border border-orange-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 md:h-10 md:w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                    </div>
                    <h3 class="text-lg md:text-xl font-[900] text-slate-900 mb-3 md:mb-4 uppercase tracking-tight">Akses Kapan Saja</h3>
                    <p class="text-slate-500 text-xs md:text-sm leading-relaxed">Sistem perpustakaan online 24 jam. Pinjam dan simpan buku favoritmu langsung dari layar perangkatmu.</p>
                </div>
                <div class="interactive-tilt p-8 md:p-10 rounded-[2rem] md:rounded-[2.5rem] bg-gradient-to-b from-white to-slate-50 border border-slate-100 hover:border-orange-200 hover:shadow-[0_20px_40px_-10px_rgba(234,88,12,0.15)] transition-all duration-500 text-center relative overflow-hidden cursor-pointer" data-aos="fade-up" data-aos-delay="200">
                    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-orange-400 to-orange-600 opacity-0 transition-opacity duration-500"></div>
                    <div class="w-16 h-16 md:w-20 md:h-20 bg-orange-50/50 text-orange-600 rounded-[1rem] md:rounded-[1.5rem] flex items-center justify-center mx-auto mb-5 md:mb-6 shadow-sm border border-orange-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 md:h-10 md:w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                    </div>
                    <h3 class="text-lg md:text-xl font-[900] text-slate-900 mb-3 md:mb-4 uppercase tracking-tight">Koleksi Terlengkap</h3>
                    <p class="text-slate-500 text-xs md:text-sm leading-relaxed">Dari buku paket kejuruan sampai novel fiksi best-seller, semua disiapkan rapi untuk referensimu.</p>
                </div>
                <div class="interactive-tilt p-8 md:p-10 rounded-[2rem] md:rounded-[2.5rem] bg-gradient-to-b from-white to-slate-50 border border-slate-100 hover:border-orange-200 hover:shadow-[0_20px_40px_-10px_rgba(234,88,12,0.15)] transition-all duration-500 text-center sm:col-span-2 lg:col-span-1 relative overflow-hidden cursor-pointer" data-aos="fade-up" data-aos-delay="300">
                    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-orange-400 to-orange-600 opacity-0 transition-opacity duration-500"></div>
                    <div class="w-16 h-16 md:w-20 md:h-20 bg-orange-50/50 text-orange-600 rounded-[1rem] md:rounded-[1.5rem] flex items-center justify-center mx-auto mb-5 md:mb-6 shadow-sm border border-orange-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 md:h-10 md:w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                    </div>
                    <h3 class="text-lg md:text-xl font-[900] text-slate-900 mb-3 md:mb-4 uppercase tracking-tight">Proses Cepat</h3>
                    <p class="text-slate-500 text-xs md:text-sm leading-relaxed">Tinggalkan cara lama. Ajukan pinjaman via web, ambil bukunya, dan selesai dalam hitungan detik.</p>
                </div>
            </div>
        </div>
    </section>

   {{-- 4. MARQUEE TICKER (SEAMLESS FIX) --}}
    <div class="w-full bg-slate-900 py-3 md:py-4 relative z-20 border-y border-slate-800 shadow-inner marquee-wrapper">
        <div class="marquee-content">
            
            {{-- Bagian Pertama --}}
            <div class="marquee-item text-white font-black text-[9px] md:text-[11px] uppercase tracking-[0.3em] whitespace-nowrap">
                <span class="text-orange-500">BUKU KURIKULUM MERDEKA TERSEDIA</span>
                <span class="w-1.5 h-1.5 rounded-full bg-slate-600 inline-block"></span>
                <span>MODUL LENGKAP RPL DAN TKJ</span>
                <span class="w-1.5 h-1.5 rounded-full bg-slate-600 inline-block"></span>
                <span class="text-orange-500">REFERENSI AKUNTANSI TERBARU</span>
                <span class="w-1.5 h-1.5 rounded-full bg-slate-600 inline-block"></span>
                <span>NOVEL DAN FIKSI BEST SELLER</span>
                <span class="w-1.5 h-1.5 rounded-full bg-slate-600 inline-block"></span>
                <span class="text-orange-500">BUKU KURIKULUM MERDEKA TERSEDIA</span>
                <span class="w-1.5 h-1.5 rounded-full bg-slate-600 inline-block"></span>
                <span>MODUL LENGKAP RPL DAN TKJ</span>
                <span class="w-1.5 h-1.5 rounded-full bg-slate-600 inline-block"></span>
                <span class="text-orange-500">REFERENSI AKUNTANSI TERBARU</span>
                <span class="w-1.5 h-1.5 rounded-full bg-slate-600 inline-block"></span>
                <span>NOVEL DAN FIKSI BEST SELLER</span>
                <span class="w-1.5 h-1.5 rounded-full bg-slate-600 inline-block"></span>
            </div>

            {{-- Bagian Kedua (Duplikat Persis dari Bagian Pertama) --}}
            <div class="marquee-item text-white font-black text-[9px] md:text-[11px] uppercase tracking-[0.3em] whitespace-nowrap">
                <span class="text-orange-500">BUKU KURIKULUM MERDEKA TERSEDIA</span>
                <span class="w-1.5 h-1.5 rounded-full bg-slate-600 inline-block"></span>
                <span>MODUL LENGKAP RPL DAN TKJ</span>
                <span class="w-1.5 h-1.5 rounded-full bg-slate-600 inline-block"></span>
                <span class="text-orange-500">REFERENSI AKUNTANSI TERBARU</span>
                <span class="w-1.5 h-1.5 rounded-full bg-slate-600 inline-block"></span>
                <span>NOVEL DAN FIKSI BEST SELLER</span>
                <span class="w-1.5 h-1.5 rounded-full bg-slate-600 inline-block"></span>
                <span class="text-orange-500">BUKU KURIKULUM MERDEKA TERSEDIA</span>
                <span class="w-1.5 h-1.5 rounded-full bg-slate-600 inline-block"></span>
                <span>MODUL LENGKAP RPL DAN TKJ</span>
                <span class="w-1.5 h-1.5 rounded-full bg-slate-600 inline-block"></span>
                <span class="text-orange-500">REFERENSI AKUNTANSI TERBARU</span>
                <span class="w-1.5 h-1.5 rounded-full bg-slate-600 inline-block"></span>
                <span>NOVEL DAN FIKSI BEST SELLER</span>
                <span class="w-1.5 h-1.5 rounded-full bg-slate-600 inline-block"></span>
            </div>

        </div>
    </div>
    
    {{-- 5. CARA KERJA SECTION --}}
    <section id="carakerja" class="py-20 md:py-24 relative z-10 border-y border-slate-200 overflow-hidden bg-slate-100 w-full">
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10 pointer-events-none">
            <div class="absolute top-[-10%] left-[-5%] w-[400px] h-[400px] md:w-[600px] md:h-[600px] bg-orange-200/70 rounded-full blur-[100px]"></div>
            <div class="absolute bottom-[-10%] right-[-5%] w-[300px] h-[300px] md:w-[500px] md:h-[500px] bg-indigo-200/50 rounded-full blur-[100px]"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 md:px-6 relative z-10">
            <div class="text-center mb-12 md:mb-20" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-[900] text-slate-900 uppercase italic tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-slate-900 to-slate-700 inline-block pb-1">Cara <span class="text-orange-600 bg-none -webkit-text-fill-color-orange-600">Kerja</span></h2>
                <p class="text-slate-500 font-medium mt-3 md:mt-4 text-sm md:text-base">4 Langkah mudah meminjam buku di SMEKDA Lib.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8 relative">
                <div class="hidden lg:block absolute top-1/2 left-[10%] right-[10%] h-0.5 bg-gradient-to-r from-orange-300/0 via-orange-400/50 to-orange-300/0 -translate-y-1/2 z-0"></div>

                <div class="relative z-10 bg-white/60 backdrop-blur-lg p-6 md:p-8 rounded-[2rem] border-2 border-white shadow-[0_8px_30px_rgba(0,0,0,0.04)] hover:shadow-[0_20px_40px_rgba(234,88,12,0.15)] hover:bg-white transition-all duration-500 text-center group hover:-translate-y-2" data-aos="fade-up" data-aos-delay="100">
                    <div class="absolute -top-4 -right-2 text-7xl font-black text-slate-200/80 group-hover:text-orange-100 transition-colors duration-500 pointer-events-none select-none">1</div>
                    <div class="w-12 h-12 md:w-16 md:h-16 rounded-full bg-slate-900 text-white flex items-center justify-center mx-auto mb-4 md:mb-6 shadow-[0_10px_20px_rgba(15,23,42,0.2)] group-hover:scale-110 transition-transform duration-500 relative z-10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-6 md:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    </div>
                    <h4 class="font-bold text-slate-900 text-sm md:text-base uppercase tracking-wider mb-2 relative z-10">Daftar / Masuk</h4>
                    <p class="text-slate-600 text-xs leading-relaxed relative z-10 font-medium">Buat akun siswa atau login menggunakan data diri yang valid.</p>
                </div>
                <div class="relative z-10 bg-white/60 backdrop-blur-lg p-6 md:p-8 rounded-[2rem] border-2 border-white shadow-[0_8px_30px_rgba(0,0,0,0.04)] hover:shadow-[0_20px_40px_rgba(234,88,12,0.15)] hover:bg-white transition-all duration-500 text-center group hover:-translate-y-2" data-aos="fade-up" data-aos-delay="200">
                    <div class="absolute -top-4 -right-2 text-7xl font-black text-slate-200/80 group-hover:text-orange-100 transition-colors duration-500 pointer-events-none select-none">2</div>
                    <div class="w-12 h-12 md:w-16 md:h-16 rounded-full bg-gradient-to-tr from-orange-600 to-orange-400 text-white flex items-center justify-center mx-auto mb-4 md:mb-6 shadow-[0_10px_20px_rgba(234,88,12,0.3)] group-hover:scale-110 transition-transform duration-500 relative z-10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-6 md:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </div>
                    <h4 class="font-bold text-slate-900 text-sm md:text-base uppercase tracking-wider mb-2 relative z-10">Cari Buku</h4>
                    <p class="text-slate-600 text-xs leading-relaxed relative z-10 font-medium">Gunakan fitur pencarian untuk menemukan referensi yang kamu butuhkan.</p>
                </div>
                <div class="relative z-10 bg-white/60 backdrop-blur-lg p-6 md:p-8 rounded-[2rem] border-2 border-white shadow-[0_8px_30px_rgba(0,0,0,0.04)] hover:shadow-[0_20px_40px_rgba(234,88,12,0.15)] hover:bg-white transition-all duration-500 text-center group hover:-translate-y-2" data-aos="fade-up" data-aos-delay="300">
                    <div class="absolute -top-4 -right-2 text-7xl font-black text-slate-200/80 group-hover:text-orange-100 transition-colors duration-500 pointer-events-none select-none">3</div>
                    <div class="w-12 h-12 md:w-16 md:h-16 rounded-full bg-slate-900 text-white flex items-center justify-center mx-auto mb-4 md:mb-6 shadow-[0_10px_20px_rgba(15,23,42,0.2)] group-hover:scale-110 transition-transform duration-500 relative z-10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-6 md:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
                    </div>
                    <h4 class="font-bold text-slate-900 text-sm md:text-base uppercase tracking-wider mb-2 relative z-10">Ajukan Pinjaman</h4>
                    <p class="text-slate-600 text-xs leading-relaxed relative z-10 font-medium">Klik tombol ajukan, lalu temui petugas perpustakaan untuk ambil buku.</p>
                </div>
                <div class="relative z-10 bg-white/60 backdrop-blur-lg p-6 md:p-8 rounded-[2rem] border-2 border-white shadow-[0_8px_30px_rgba(0,0,0,0.04)] hover:shadow-[0_20px_40px_rgba(234,88,12,0.15)] hover:bg-white transition-all duration-500 text-center group hover:-translate-y-2" data-aos="fade-up" data-aos-delay="400">
                    <div class="absolute -top-4 -right-2 text-7xl font-black text-slate-200/80 group-hover:text-orange-100 transition-colors duration-500 pointer-events-none select-none">4</div>
                    <div class="w-12 h-12 md:w-16 md:h-16 rounded-full bg-gradient-to-tr from-orange-600 to-orange-400 text-white flex items-center justify-center mx-auto mb-4 md:mb-6 shadow-[0_10px_20px_rgba(234,88,12,0.3)] group-hover:scale-110 transition-transform duration-500 relative z-10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-6 md:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <h4 class="font-bold text-slate-900 text-sm md:text-base uppercase tracking-wider mb-2 relative z-10">Kembalikan</h4>
                    <p class="text-slate-600 text-xs leading-relaxed relative z-10 font-medium">Baca dengan nyaman dan kembalikan buku sebelum batas waktu.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. TESTIMONIALS --}}
    <section class="py-24 md:py-36 bg-[#0B1120] relative overflow-hidden w-full">
        <div class="absolute inset-0 z-0">
            <div class="star-particle w-1 h-1" style="top: 10%; left: 20%; animation: drift-up 8s infinite linear;"></div>
            <div class="star-particle w-1.5 h-1.5" style="top: 40%; left: 80%; animation: drift-up 12s infinite linear 2s;"></div>
            <div class="star-particle w-0.5 h-0.5" style="top: 70%; left: 15%; animation: drift-up 10s infinite linear 4s;"></div>
            <div class="star-particle w-2 h-2 opacity-50" style="top: 30%; left: 50%; animation: drift-up 15s infinite linear 1s;"></div>
            <div class="star-particle w-1 h-1" style="top: 80%; left: 70%; animation: drift-up 9s infinite linear 3s;"></div>
            <div class="star-particle w-1.5 h-1.5" style="top: 20%; left: 90%; animation: drift-up 11s infinite linear 5s;"></div>
            <div class="star-particle w-0.5 h-0.5" style="top: 60%; left: 40%; animation: drift-up 7s infinite linear 0.5s;"></div>
        </div>
        <div class="max-w-7xl mx-auto px-4 md:px-6 relative z-10">
            <div class="text-center mb-16 md:mb-24" data-aos="fade-up" data-aos-duration="800">
                <h2 class="text-4xl md:text-5xl font-[900] text-white tracking-tight mb-3">Apa Kata Mereka?</h2>
                <p class="text-slate-400 text-sm md:text-base font-medium">Kesan nyata dari pembaca SMEKDA Lib</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-10 lg:gap-12 px-2 lg:px-8 items-center">
                <div class="testimonial-card glow-blue p-8 md:p-10 rounded-3xl" data-aos="fade-up" data-aos-delay="100">
                    <p class="text-slate-300 italic text-sm md:text-base leading-relaxed mb-8">"Aplikasinya sangat membantu buat cari referensi tugas sekolah. Koleksi buku jurusan RPL-nya lengkap banget dan mudah dicari!"</p>
                    <div class="flex items-center gap-4 mt-auto">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center font-black text-white text-lg shadow-lg">R</div>
                        <div>
                            <h4 class="text-white font-bold text-sm">Rifqi Fadhil</h4>
                            <p class="text-slate-400 text-xs mt-0.5">XII RPL</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card glow-orange-active p-10 md:p-12 rounded-3xl relative z-20" data-aos="fade-up" data-aos-delay="300">
                    <div class="absolute -top-3 -right-3">
                        <span class="relative flex h-6 w-6">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-6 w-6 bg-orange-500 border-2 border-[#0B1120]"></span>
                        </span>
                    </div>
                    <p class="text-white italic text-base md:text-lg leading-relaxed mb-10 font-medium">"Fitur wishlist-nya berguna banget buat nabung buku yang mau dibaca pas liburan nanti. Tampilannya modern banget kaya aplikasi startup besar!"</p>
                    <div class="flex items-center gap-4 mt-auto">
                        <div class="w-14 h-14 bg-gradient-to-br from-orange-400 to-orange-600 rounded-full flex items-center justify-center font-black text-white text-xl shadow-[0_0_20px_rgba(249,115,22,0.5)]">S</div>
                        <div>
                            <h4 class="text-white font-bold text-base">Siti Aminah</h4>
                            <p class="text-orange-400 text-sm mt-0.5">XI Akuntansi</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card glow-green p-8 md:p-10 rounded-3xl" data-aos="fade-up" data-aos-delay="500">
                    <p class="text-slate-300 italic text-sm md:text-base leading-relaxed mb-8">"Tampilannya modern dan nggak ngebosenin. Jadi jauh lebih semangat buat baca literasi digital di sini setiap istirahat."</p>
                    <div class="flex items-center gap-4 mt-auto">
                        <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-full flex items-center justify-center font-black text-white text-lg shadow-lg">A</div>
                        <div>
                            <h4 class="text-white font-bold text-sm">Aditya Pratama</h4>
                            <p class="text-slate-400 text-xs mt-0.5">X TKJ</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="koleksi" class="py-20 md:py-32 px-4 md:px-6 bg-[#FAFAF9] relative w-full">
        <div class="max-w-7xl mx-auto relative z-10">
            
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 gap-6" data-aos="fade-up" data-aos-duration="800">
                <div class="flex-1">
                    <h2 id="search-title" class="text-3xl md:text-4xl font-[900] text-slate-900 mb-2 italic tracking-tight uppercase">
                        {{ request('search') || request('category') ? 'HASIL PENCARIAN' : 'KOLEKSI TERBARU' }}
                    </h2>
                    <p id="search-meta" class="text-slate-500 font-medium text-sm md:text-base italic opacity-80 mb-6">
                        <span id="search-loading" class="hidden text-orange-500 font-bold search-loading-dots">Sedang mencari</span>
                        <span id="search-result-text">
                            {{ request('search') || request('category') ? 'Ditemukan ' . $latestBooks->count() . ' buku yang cocok.' : 'Jelajahi jajaran buku-buku referensi yang baru saja ditambahkan ke dalam katalog kami.' }}
                        </span>
                    </p>

                    <div class="flex flex-wrap gap-2 mt-4">
                        @foreach($categories as $category)
                            <button type="button" data-keyword="{{ $category->name }}" class="filter-btn px-4 py-2 bg-white border border-slate-200 rounded-full text-[10px] md:text-xs font-bold text-slate-600 hover:border-orange-500 hover:text-orange-600 transition-all shadow-sm">
                                {{ $category->name }}
                            </button>
                        @endforeach
                        <button type="button" data-keyword="" class="filter-btn px-4 py-2 bg-red-500 border border-red-500 rounded-full text-[10px] md:text-xs font-bold text-white shadow-sm" id="filter-btn-clear">✖ Semua</button>
                    </div>
                </div>

                <div class="shrink-0">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-white border-2 border-orange-500 text-orange-600 rounded-xl text-[10px] md:text-xs font-black uppercase tracking-widest hover:bg-orange-50 transition-all shadow-sm">
                        LIHAT SEMUA KATALOG
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                        </svg>
                    </a>
                </div>
            </div>

            <div id="book-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 md:gap-10 mt-8">
                @foreach($latestBooks as $book)
                <div class="interactive-tilt group bg-white rounded-[1.5rem] md:rounded-[2.5rem] p-3 md:p-4 border border-slate-100 hover:border-orange-200 hover:shadow-[0_40px_80px_-20px_rgba(234,88,12,0.15)] transition-all duration-300 relative flex flex-col h-full ring-1 ring-white" data-aos="zoom-in-up" data-aos-delay="{{ ($loop->index % 4) * 100 }}" data-aos-duration="800">
                    <div class="absolute inset-0 z-20 cursor-pointer rounded-[1.5rem] md:rounded-[2.5rem]" onclick="requireLogin('{{ addslashes($book->title) }}')"></div>
                    
                    {{-- 3D BOOK COVER --}}
                    <div class="aspect-[3/4] w-[85%] mx-auto mb-4 md:mb-6 mt-2 md:mt-3 relative rounded-[4px_12px_12px_4px] shadow-[8px_8px_15px_rgba(0,0,0,0.15),inset_4px_0_10px_rgba(0,0,0,0.05)] transition-transform duration-500 group-hover:-rotate-3 group-hover:scale-105 z-10 before:absolute before:inset-0 before:w-[15px] before:bg-gradient-to-r before:from-white/60 before:via-white/0 before:to-black/30 before:rounded-[4px_0_0_4px] before:z-20 after:absolute after:top-[1.5%] after:bottom-[1.5%] after:-right-[5px] after:w-[5px] after:bg-gradient-to-b after:from-[#e5e7eb] after:via-[#ffffff] after:to-[#e5e7eb] after:rounded-[0_3px_3px_0] after:-z-10 after:shadow-[inset_-1px_0_2px_rgba(0,0,0,0.1),1px_1px_3px_rgba(0,0,0,0.15)]">
                        @if($loop->first && !request('search'))
                            <span class="absolute -top-3 -left-3 md:-top-4 md:-left-4 px-2 md:px-3 py-1 md:py-1.5 bg-gradient-to-r from-amber-400 to-orange-500 text-white text-[7px] md:text-[9px] font-black uppercase tracking-widest rounded-full z-30 shadow-[0_5px_15px_rgba(245,158,11,0.4)] border border-white/40 backdrop-blur-sm pointer-events-none ring-2 ring-white">🔥 Favorit</span>
                        @endif
                        <span class="absolute -bottom-3 -right-3 md:-bottom-4 md:-right-4 px-2 md:px-3 py-1 md:py-1.5 bg-white backdrop-blur-md text-{{ $book->stock > 0 ? 'emerald' : 'red' }}-600 text-[7px] md:text-[8px] font-black uppercase tracking-widest rounded-full z-30 shadow-lg border border-slate-100 pointer-events-none ring-2 ring-white">{{ $book->stock > 0 ? 'Tersedia' : 'Dipinjam' }}</span>
                        
                        <div class="w-full h-full rounded-[4px_12px_12px_4px] overflow-hidden bg-slate-100">
                            <img src="{{ $book->cover ? asset('storage/' . $book->cover) : 'https://via.placeholder.com/300x400' }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 transform-gpu smooth-img pointer-events-none">
                            <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-all duration-300 z-10 flex items-center justify-center backdrop-blur-[2px] pointer-events-none">
                                <span class="bg-gradient-to-r from-orange-600 to-orange-500 text-white font-black text-[8px] md:text-[10px] uppercase tracking-widest px-4 md:px-6 py-2.5 md:py-4 rounded-xl shadow-[0_10px_20px_rgba(234,88,12,0.4)] transform translate-y-8 group-hover:translate-y-0 transition-all duration-300 flex items-center gap-1.5 md:gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 md:h-4 md:w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    Pinjam
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="px-1 md:px-2 text-center relative z-10 pointer-events-none flex-1 flex flex-col justify-end">
                        <p class="text-[7px] md:text-[9px] font-black text-orange-600 uppercase tracking-widest mb-1 block italic line-clamp-1">{{ $book->category->name ?? 'Umum' }}</p>
                        <h3 class="font-[900] text-slate-800 text-xs md:text-sm line-clamp-2 uppercase tracking-tight mb-1 group-hover:text-orange-600 transition-colors leading-tight">{{ $book->title }}</h3>
                        <p class="text-[8px] md:text-[9px] font-bold text-slate-400 uppercase tracking-[0.2em] italic mt-auto">{{ $book->author }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 8. FAQ SECTION --}}
    <section id="faq" class="py-20 md:py-24 bg-white relative z-10 border-t border-slate-100 w-full">
        <div class="max-w-4xl mx-auto px-4 md:px-6">
            <div class="text-center mb-12 md:mb-16" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-[900] text-slate-900 uppercase italic tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-slate-900 to-slate-600 pb-1">Tanya <span class="text-orange-600 bg-none -webkit-text-fill-color-orange-600">Jawab</span></h2>
                <p class="text-slate-500 font-medium mt-3 text-xs md:text-sm">Pertanyaan yang sering diajukan seputar perpustakaan digital SMEKDA.</p>
            </div>
            <div class="space-y-3 md:space-y-4" data-aos="fade-up" data-aos-delay="200">
                <div class="border border-slate-200 rounded-[1.5rem] md:rounded-3xl overflow-hidden bg-slate-50 transition-all duration-300 hover:border-orange-300 hover:shadow-[0_10px_20px_rgba(234,88,12,0.05)] group">
                    <button onclick="toggleFaq(1)" class="w-full px-6 md:px-8 py-5 md:py-6 text-left flex justify-between items-center focus:outline-none">
                        <span class="font-black text-slate-800 text-sm md:text-base group-hover:text-orange-600 transition-colors">Bagaimana cara meminjam buku?</span>
                        <svg id="icon-1" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 md:h-5 md:w-5 text-orange-600 transform transition-transform duration-300 flex-shrink-0 ml-4 bg-orange-100 rounded-full p-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                    </button>
                    <div id="content-1" class="faq-content bg-white px-6 md:px-8">
                        <p class="pb-5 md:pb-6 text-xs md:text-sm text-slate-500 leading-relaxed font-medium">Sangat mudah! Kamu harus login dengan akun Siswa. Cari buku yang kamu inginkan, klik tombol "Ajukan Peminjaman". Setelah itu, temui petugas perpustakaan untuk mengambil buku fisikmu.</p>
                    </div>
                </div>
                <div class="border border-slate-200 rounded-[1.5rem] md:rounded-3xl overflow-hidden bg-slate-50 transition-all duration-300 hover:border-orange-300 hover:shadow-[0_10px_20px_rgba(234,88,12,0.05)] group">
                    <button onclick="toggleFaq(2)" class="w-full px-6 md:px-8 py-5 md:py-6 text-left flex justify-between items-center focus:outline-none">
                        <span class="font-black text-slate-800 text-sm md:text-base group-hover:text-orange-600 transition-colors">Berapa lama batas waktu peminjaman buku?</span>
                        <svg id="icon-2" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 md:h-5 md:w-5 text-orange-600 transform transition-transform duration-300 flex-shrink-0 ml-4 bg-orange-100 rounded-full p-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                    </button>
                    <div id="content-2" class="faq-content bg-white px-6 md:px-8">
                        <p class="pb-5 md:pb-6 text-xs md:text-sm text-slate-500 leading-relaxed font-medium">Batas waktu peminjaman maksimal adalah 7 hari. Kamu akan dikenakan denda otomatis sebesar Rp 1.000 untuk setiap hari keterlambatan. Pastikan mengembalikan tepat waktu ya!</p>
                    </div>
                </div>
                <div class="border border-slate-200 rounded-[1.5rem] md:rounded-3xl overflow-hidden bg-slate-50 transition-all duration-300 hover:border-orange-300 hover:shadow-[0_10px_20px_rgba(234,88,12,0.05)] group">
                    <button onclick="toggleFaq(3)" class="w-full px-6 md:px-8 py-5 md:py-6 text-left flex justify-between items-center focus:outline-none">
                        <span class="font-black text-slate-800 text-sm md:text-base group-hover:text-orange-600 transition-colors">Apakah saya bisa meminjam lebih dari satu buku?</span>
                        <svg id="icon-3" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 md:h-5 md:w-5 text-orange-600 transform transition-transform duration-300 flex-shrink-0 ml-4 bg-orange-100 rounded-full p-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                    </button>
                    <div id="content-3" class="faq-content bg-white px-6 md:px-8">
                        <p class="pb-5 md:pb-6 text-xs md:text-sm text-slate-500 leading-relaxed font-medium">Tentu saja. Namun disarankan untuk mengembalikan buku sebelumnya terlebih dahulu agar teman-teman yang lain juga bisa mendapatkan giliran membaca koleksi perpustakaan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 9. BANNER CTA --}}
    <section class="max-w-7xl mx-auto px-4 md:px-6 mb-10 relative z-20">
        <div class="bg-gradient-to-br from-orange-500 via-orange-600 to-orange-700 rounded-[2.5rem] md:rounded-[3.5rem] p-8 md:p-20 text-center relative overflow-hidden shadow-[0_20px_40px_-15px_rgba(234,88,12,0.5)] md:shadow-[inset_0_0_50px_rgba(0,0,0,0.1),0_30px_60px_-15px_rgba(234,88,12,0.5)]" data-aos="zoom-in" data-aos-duration="1000">
            <div class="absolute inset-0 opacity-10 bg-[url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
            <div class="absolute -top-20 -right-20 w-64 h-64 bg-white opacity-15 rounded-full blur-3xl mix-blend-overlay animate-pulse"></div>
            <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-white opacity-15 rounded-full blur-3xl mix-blend-overlay animate-pulse" style="animation-delay: 2s;"></div>
            <div class="absolute top-10 left-10 md:top-16 md:left-16 text-white/30 animate-[spin_10s_linear_infinite]">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m9-9H3m15.364-6.364l-12.728 12.728m12.728 0L5.636 5.636" /></svg>
            </div>
            <div class="relative z-10">
                <h2 class="text-3xl md:text-5xl font-[900] text-white italic tracking-tight mb-4 md:mb-6 drop-shadow-sm">Siap Memulai Petualangan Barumu?</h2>
                <p class="text-orange-50 text-sm md:text-lg font-medium mb-8 md:mb-12 max-w-2xl mx-auto px-2 opacity-90">Tingkatkan wawasan dan raih prestasimu. Bergabunglah dengan ribuan siswa lainnya di E-Library SMEKDA sekarang juga.</p>
                <a href="{{ route('register') }}" class="inline-flex px-8 md:px-12 py-4 md:py-5 bg-white text-orange-600 font-black uppercase text-[10px] md:text-[12px] tracking-[0.3em] rounded-2xl hover:bg-slate-900 hover:text-white transition-all duration-300 shadow-[0_10px_30px_rgba(0,0,0,0.2)] active:scale-95 group">
                    Daftar Akun Gratis
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 md:h-4 md:w-4 ml-3 group-hover:translate-x-2 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    {{-- 10. FOOTER --}}
    <footer class="bg-white pt-20 md:pt-24 pb-8 md:pb-10 border-t border-slate-100 relative overflow-hidden w-full">
        <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-full max-w-3xl h-[250px] bg-gradient-to-t from-orange-100/60 to-transparent blur-3xl pointer-events-none -z-10"></div>
        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12 lg:gap-16 items-start">
                <div class="flex flex-col" data-aos="fade-up" data-aos-duration="800">
                    <div class="flex items-center gap-3 md:gap-4 mb-6 hover:scale-105 transition-transform w-max cursor-default">
                        <img src="{{ asset('images/logo-smekda.png') }}" alt="Logo" class="h-8 md:h-10 w-auto grayscale opacity-80">
                        <span class="font-[900] text-2xl md:text-3xl text-slate-900 uppercase italic tracking-tighter text-transparent bg-clip-text bg-gradient-to-r from-slate-900 to-slate-600">SMEKDA<span class="text-orange-600 bg-none -webkit-text-fill-color-orange-600">Lib</span></span>
                    </div>
                    <p class="text-slate-500 font-medium leading-relaxed mb-6 text-xs md:text-sm">Pusat literasi digital resmi SMKN 2 Purwakarta. Berkomitmen menyediakan akses bacaan berkualitas untuk seluruh warga sekolah.</p>
                    <div class="flex items-start gap-3 md:gap-4 text-slate-600 text-[10px] md:text-xs font-bold uppercase tracking-widest bg-slate-50 hover:bg-orange-50/50 transition-colors p-4 rounded-2xl border border-slate-100 hover:border-orange-100 mb-3 group">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 md:h-5 md:w-5 text-orange-600 flex-shrink-0 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /></svg>
                        <span class="leading-relaxed">Jl. Veteran No.1, Nagri Kaler,<br> Purwakarta, Jawa Barat 41115</span>
                    </div>
                    <div class="flex items-start gap-3 md:gap-4 text-slate-600 text-[10px] md:text-xs font-bold uppercase tracking-widest bg-slate-50 hover:bg-orange-50/50 transition-colors p-4 rounded-2xl border border-slate-100 hover:border-orange-100 group">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 md:h-5 md:w-5 text-orange-600 flex-shrink-0 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <div class="flex flex-col gap-1.5">
                            <span class="text-orange-600">Jam Operasional:</span>
                            <span class="leading-relaxed">Senin - Jumat : 07.30 - 15.30</span>
                            <span class="leading-relaxed text-red-500/80">Sabtu - Minggu : Tutup / Libur</span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
                    <h4 class="font-[900] text-slate-900 uppercase tracking-widest text-xs mb-6">Hubungi Kami</h4>
                    <div class="flex flex-col gap-4 mb-8">
                        <a href="mailto:perpus@smkn2pwk.sch.id" class="flex items-center gap-4 text-slate-500 hover:text-orange-600 transition-colors font-semibold text-xs md:text-sm group">
                            <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl md:rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-400 group-hover:bg-gradient-to-br group-hover:from-orange-500 group-hover:to-orange-600 group-hover:text-white group-hover:border-orange-500 transition-all shadow-sm"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 md:h-5 md:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v10a2 2 0 002 2z" /></svg></div>
                            <span class="group-hover:translate-x-1 transition-transform">perpus@smkn2pwk.sch.id</span>
                        </a>
                        <a href="https://wa.me/6281234567890" target="_blank" class="flex items-center gap-4 text-slate-500 hover:text-orange-600 transition-colors font-semibold text-xs md:text-sm group">
                            <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl md:rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-400 group-hover:bg-gradient-to-br group-hover:from-orange-500 group-hover:to-orange-600 group-hover:text-white group-hover:border-orange-500 transition-all shadow-sm"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 md:h-5 md:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg></div>
                            <span class="group-hover:translate-x-1 transition-transform">+62 812-3456-7890</span>
                        </a>
                    </div>
                    <div class="flex gap-4">
                        <a href="https://www.instagram.com/smekda.official/" target="_blank" rel="noopener noreferrer" class="w-10 h-10 md:w-12 md:h-12 rounded-xl md:rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-400 hover:bg-orange-600 hover:border-orange-600 hover:text-white transition-all shadow-sm group">
                            <svg class="w-4 h-4 md:h-5 md:w-5 group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" /></svg>
                        </a>
                        <a href="https://www.youtube.com/@smkn2purwakarta" target="_blank" rel="noopener noreferrer" class="w-10 h-10 md:w-12 md:h-12 rounded-xl md:rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-400 hover:bg-orange-600 hover:border-orange-600 hover:text-white transition-all shadow-sm group">
                            <svg class="w-4 h-4 md:h-5 md:w-5 group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M19.812 5.418c.861.23 1.538.907 1.768 1.768C21.998 8.746 22 12 22 12s0 3.255-.418 4.814a2.504 2.504 0 0 1-1.768 1.768c-1.56.419-7.814.419-7.814.419s-6.255 0-7.814-.419a2.505 2.505 0 0 1-1.768-1.768C2 15.255 2 12 2 12s0-3.255.417-4.814a2.507 2.507 0 0 1 1.768-1.768C5.744 5 11.998 5 11.998 5s6.255 0 7.814.418ZM15.194 12 10 15V9l5.194 3Z" clip-rule="evenodd" /></svg>
                        </a>
                    </div>
                </div>

                <div class="flex flex-col md:col-span-2 lg:col-span-1" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                    <h4 class="font-[900] text-slate-900 uppercase tracking-widest text-xs mb-6">Lokasi Kami</h4>
                    <div class="relative group h-48 md:h-56 w-full">
                        <div class="absolute -inset-2 bg-gradient-to-r from-orange-300 to-amber-300 rounded-[2rem] md:rounded-[2.5rem] blur-xl md:blur-2xl opacity-30 group-hover:opacity-60 transition-opacity duration-500"></div>
                        <div class="h-full w-full rounded-[1.5rem] md:rounded-3xl overflow-hidden border-[4px] md:border-[6px] border-white shadow-xl relative z-10">
                          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3962.339023472018!2d107.43981881477196!3d-6.541786595267868!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e690e5cf31e5f0d%3A0x6726c04f98a287a9!2sSMK%20Negeri%202%20Purwakarta!5e0!3m2!1sen!2sid!4v1680000000000!5m2!1sen!2sid" class="w-full h-full grayscale hover:grayscale-0 transition-all duration-700 border-none" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-16 md:mt-20 pt-6 md:pt-8 border-t border-slate-200 flex flex-col md:flex-row justify-between items-center gap-3 md:gap-4 text-[9px] md:text-[10px] font-black text-slate-400 uppercase tracking-[0.3em]">
                <div class="text-center md:text-left">© 2026 E-Library SMKN 2 Purwakarta.</div>
                <div class="text-orange-500">Created for Excellence.</div>
            </div>
        </div>
    </footer>

    {{-- FLOAT BUTTONS --}}
    <button id="scrollTopBtn" onclick="scrollToTop()" class="fixed bottom-6 left-6 md:bottom-8 md:left-8 z-[80] bg-black/80 backdrop-blur-xl border border-white text-orange-600 p-3 md:p-4 rounded-full shadow-[0_10px_25px_rgba(234,88,12,0.2)] hover:bg-orange-600 hover:text-white hover:scale-110 transition-all duration-500 translate-y-20 opacity-0 focus:outline-none group">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-6 md:w-6 transform group-hover:-translate-y-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
        </svg>
    </button>

    <a href="https://wa.me/6281234567890" target="_blank" class="fixed bottom-6 right-6 md:bottom-8 md:right-8 z-[90] bg-gradient-to-br from-[#25D366] to-[#128C7E] text-white p-3 md:p-4 rounded-full shadow-[0_10px_20px_rgba(37,211,102,0.4)] hover:shadow-[0_15px_30px_rgba(37,211,102,0.6)] hover:scale-110 transition-all duration-300 flex items-center gap-0 group overflow-hidden border border-white/20">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 md:h-8 md:w-8 drop-shadow-md" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.327.101.144.447.713.965 1.146.67.56 1.23.737 1.374.808.144.072.228.058.311-.029l.347-.417c.101-.13.21-.108.347-.058l1.111.52c.115.058.188.086.216.144.029.058.029.347-.115.752z"/>
        </svg>
        <span class="max-w-0 overflow-hidden group-hover:max-w-[150px] transition-all duration-500 ease-in-out whitespace-nowrap text-[10px] md:text-sm font-bold group-hover:ml-2 md:group-hover:ml-3 group-hover:pr-1 md:group-hover:pr-2">Tanya Admin</span>
    </a>

    {{-- SCRIPTS UTAMA --}}
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // 1. Progress Bar & Navbar Scroll
        window.addEventListener('scroll', () => {
            const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
            const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            document.getElementById("scroll-progress").style.width = (winScroll / height) * 100 + "%";

            const navbarInner = document.getElementById('navbar-inner');
            if(navbarInner) {
                if(winScroll > 50) {
                    navbarInner.classList.add('bg-white', 'shadow-md', 'border', 'border-slate-200');
                    navbarInner.classList.remove('border-transparent');
                    
                    document.getElementById('nav-logo').classList.remove('brightness-0', 'invert');
                    document.getElementById('nav-brand').classList.remove('text-white');
                    document.getElementById('nav-brand').classList.add('text-slate-900');
                    document.getElementById('nav-brand-sub').classList.replace('text-orange-400', 'text-orange-600');

                    document.querySelectorAll('.nav-link').forEach(l => {
                        l.classList.replace('text-white', 'text-slate-500'); 
                        l.classList.replace('hover:text-slate-400', 'hover:text-slate-600'); 
                    });
                    
                    document.getElementById('nav-login').classList.replace('text-white', 'text-slate-900');
                    document.getElementById('nav-login').classList.replace('hover:text-orange-400', 'hover:text-orange-600');
                    document.getElementById('nav-divider').classList.replace('bg-white/30', 'bg-slate-300');
                    document.getElementById('mobile-menu-btn').classList.replace('text-white', 'text-slate-900');
                } else {
                    navbarInner.classList.remove('bg-white', 'shadow-md', 'border', 'border-slate-200');
                    navbarInner.classList.add('border-transparent');
                    
                    document.getElementById('nav-logo').classList.add('brightness-0', 'invert');
                    document.getElementById('nav-brand').classList.remove('text-slate-900');
                    document.getElementById('nav-brand').classList.add('text-white');
                    document.getElementById('nav-brand-sub').classList.replace('text-orange-600', 'text-orange-400');
                    
                    document.querySelectorAll('.nav-link').forEach(l => {
                        l.classList.replace('text-slate-500', 'text-white'); 
                        l.classList.replace('hover:text-slate-600', 'hover:text-slate-400'); 
                    });
                    
                    document.getElementById('nav-login').classList.replace('text-slate-900', 'text-white');
                    document.getElementById('nav-login').classList.replace('hover:text-orange-600', 'hover:text-orange-400');
                    document.getElementById('nav-divider').classList.replace('bg-slate-300', 'bg-white/30');
                    document.getElementById('mobile-menu-btn').classList.replace('text-slate-900', 'text-white');
                }
            }

            const blob1 = document.getElementById('parallax-blob-1');
            const blob2 = document.getElementById('parallax-blob-2');
            if(blob1) blob1.style.transform = `translateY(${winScroll * 0.15}px)`;
            if(blob2) blob2.style.transform = `translateY(${winScroll * 0.08}px)`;

            const scrollBtn = document.getElementById('scrollTopBtn');
            if(scrollBtn) {
                if (winScroll > 400) scrollBtn.classList.remove('translate-y-20', 'opacity-0');
                else scrollBtn.classList.add('translate-y-20', 'opacity-0');
            }
        });

        window.addEventListener('load', function() {
            const preloader = document.getElementById('preloader');
            preloader.style.opacity = '0';
            setTimeout(() => { preloader.style.display = 'none'; }, 700);

            VanillaTilt.init(document.querySelectorAll(".interactive-tilt"), { max: 7, speed: 400, glare: true, "max-glare": 0.15 });
            
            document.querySelectorAll('.counter').forEach(counter => {
                const target = +counter.getAttribute('data-target');
                const count = +counter.innerText;
                const inc = target / 200;
                if (count < target) {
                    counter.innerText = Math.ceil(count + inc);
                    setTimeout(() => updateCount(counter), 20);
                } else counter.innerText = target;
            });
        });

        AOS.init({ duration: 800, once: true, easing: 'ease-out-cubic', offset: 50 });

        document.getElementById('mobile-menu-btn')?.addEventListener('click', () => { 
            document.getElementById('mobile-menu').classList.toggle('hidden'); 
        });

        function toggleFaq(id) {
            const content = document.getElementById('content-' + id);
            const icon = document.getElementById('icon-' + id);
            if (content.classList.contains('open')) {
                content.style.maxHeight = null;
                content.style.paddingTop = "0";
                content.classList.remove('open');
                icon.classList.remove('rotate-180');
            } else {
                content.style.maxHeight = content.scrollHeight + 40 + "px";
                content.style.paddingTop = "10px";
                content.classList.add('open');
                icon.classList.add('rotate-180');
            }
        }

        function scrollToTop() { window.scrollTo({ top: 0, behavior: 'smooth' }); }

        window.requireLogin = function(bookTitle) {
            Swal.fire({
                html: `
                    <div class="flex flex-col items-center pt-2 md:pt-4">
                        <div class="w-16 h-16 md:w-20 md:h-20 bg-gradient-to-br from-orange-50 to-orange-100 rounded-2xl flex items-center justify-center mb-4 shadow-inner border border-orange-200 transform rotate-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-orange-600 -rotate-3 drop-shadow-sm" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                        </div>
                        <h2 class="text-xl md:text-2xl font-[900] text-slate-900 uppercase italic tracking-tighter mb-2">Akses Terbatas</h2>
                        <p class="text-slate-500 font-medium leading-relaxed text-xs max-w-xs mx-auto">
                            Anda harus masuk untuk meminjam: <br>
                            <span class="text-slate-900 font-black text-sm mt-2 mb-2 block px-4 py-2 bg-white rounded-xl border border-slate-100 shadow-sm leading-snug">"${bookTitle}"</span>
                        </p>
                    </div>
                `,
                showCancelButton: true, confirmButtonText: 'Masuk', cancelButtonText: 'Batal', buttonsStyling: false, showCloseButton: false, width: 'auto', padding: '1.5em',
                backdrop: `rgba(15, 23, 42, 0.6) backdrop-filter blur(8px)`,
                customClass: {
                    popup: 'rounded-3xl shadow-2xl border border-white font-sans bg-[#FDFBF7] max-w-sm',
                    actions: 'flex w-full justify-center mt-4 gap-3 px-4',
                    confirmButton: 'px-6 py-3 bg-gradient-to-r from-orange-600 to-orange-500 text-white font-black uppercase text-[10px] tracking-widest rounded-xl hover:from-slate-900 hover:to-slate-800 transition-all duration-300 shadow-md active:scale-95',
                    cancelButton: 'px-6 py-3 bg-white text-slate-400 font-black uppercase text-[10px] tracking-widest rounded-xl border-2 border-slate-200 hover:border-slate-300 hover:text-slate-600 transition-all duration-300'
                }
            }).then((result) => { if (result.isConfirmed) window.location.href = "{{ route('login') }}"; });
        };

        // ==============================================
        // 4. AJAX SEARCH & FILTER LOGIC (UPDATED WITH LOADING)
        // ==============================================
        const heroSearchInput = document.getElementById('hero-search-input');
        const heroSearchBtn = document.getElementById('hero-search-btn');
        
        const bookGrid = document.getElementById('book-grid');
        const searchLoading = document.getElementById('search-loading');
        const searchResultText = document.getElementById('search-result-text');
        
        const filterBtns = document.querySelectorAll('.filter-btn');
        
        let typingTimer;                
        const typingInterval = 800; // Jeda 0.8 detik setelah berhenti ngetik baru action
        let activeCategory = ''; 

        // Update UI Button Filter
        const updateActiveButton = () => {
            filterBtns.forEach(btn => {
                const keyword = btn.getAttribute('data-keyword');
                
                if(btn.id === 'filter-btn-clear') {
                    btn.className = "filter-btn px-4 py-2 bg-white border border-slate-200/80 rounded-full text-[10px] md:text-xs font-bold text-red-500 hover:bg-red-500 hover:text-white hover:border-red-500 transition-all shadow-sm";
                } else {
                    btn.className = "filter-btn px-4 py-2 bg-white border border-slate-200/80 rounded-full text-[10px] md:text-xs font-bold text-slate-600 hover:bg-orange-600 hover:text-white hover:border-orange-600 transition-all shadow-sm hover:shadow-md hover:-translate-y-0.5";
                }

                if(keyword === activeCategory) {
                    if(keyword !== "") {
                        btn.classList.add('bg-orange-600', 'text-white', 'border-orange-600');
                        btn.classList.remove('bg-white', 'text-slate-600');
                    } else {
                        btn.classList.add('bg-red-500', 'text-white', 'border-red-500');
                        btn.classList.remove('bg-white', 'text-red-500');
                    }
                }
            });
        };

        // Tampilkan State Loading
        const showLoading = () => {
            searchResultText.classList.add('hidden');
            searchLoading.classList.remove('hidden');
            bookGrid.style.opacity = '0.4';
            bookGrid.style.pointerEvents = 'none';
        };

        // Sembunyikan State Loading
        const hideLoading = () => {
            searchLoading.classList.add('hidden');
            searchResultText.classList.remove('hidden');
            bookGrid.style.opacity = '1';
            bookGrid.style.pointerEvents = 'auto';
        };

        // Fungsi Utama untuk Fetch Data
        const performSearch = (searchTerm) => {
            showLoading();

            const url = new URL(window.location.origin + window.location.pathname);
            if (searchTerm) url.searchParams.set('search', searchTerm);
            if (activeCategory) url.searchParams.set('category', activeCategory);

            window.history.pushState({}, '', url);

            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } }) 
                .then(res => res.text())
                .then(html => {
                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const newGrid = doc.getElementById('book-grid');
                    const newSearchMeta = doc.getElementById('search-result-text'); 
                    
                    if (newGrid && bookGrid) {
                        bookGrid.innerHTML = newGrid.innerHTML;
                        
                        if(newSearchMeta) {
                            searchResultText.innerHTML = newSearchMeta.innerHTML;
                        }

                        VanillaTilt.init(document.querySelectorAll(".interactive-tilt"), { max: 7, speed: 400, glare: true, "max-glare": 0.15 });
                        AOS.refresh();
                    }
                    hideLoading();
                })
                .catch(err => {
                    console.error(err);
                    hideLoading();
                });
        };

        // --- EVENT LISTENER: HERO SEARCH (INPUT) ---
        if(heroSearchInput) {
            heroSearchInput.addEventListener('input', () => {
                clearTimeout(typingTimer);
                activeCategory = ''; 
                updateActiveButton();

                if (heroSearchInput.value) {
                    typingTimer = setTimeout(() => {
                        document.getElementById('koleksi').scrollIntoView({ behavior: 'smooth' });
                        performSearch(heroSearchInput.value);
                    }, typingInterval);
                } else {
                    typingTimer = setTimeout(() => {
                        performSearch('');
                    }, typingInterval);
                }
            });
        }

        // --- EVENT LISTENER: HERO SEARCH (BUTTON CLICK / ENTER) ---
        if(heroSearchBtn) {
            heroSearchBtn.addEventListener('click', (e) => {
                e.preventDefault();
                clearTimeout(typingTimer);
                activeCategory = ''; 
                updateActiveButton();
                document.getElementById('koleksi').scrollIntoView({ behavior: 'smooth' });
                performSearch(heroSearchInput.value);
            });
        }

        // --- EVENT LISTENER: CATEGORY FILTER BUTTONS ---
        filterBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                clearTimeout(typingTimer);
                
                activeCategory = btn.getAttribute('data-keyword');
                
                // Kosongkan semua input search jika ganti kategori
                if(heroSearchInput) heroSearchInput.value = '';
                
                updateActiveButton(); 
                document.getElementById('koleksi').scrollIntoView({ behavior: 'smooth' });
                performSearch(''); // Panggil dengan search kosong
            });
        });

        // Set tombol 'Semua' (Clear) aktif pertama kali halaman diload
        updateActiveButton();
    </script>
</body>
</html> 