<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - E-Library SMKN 2 Purwakarta</title>
    <link rel="icon" href="{{ asset('images/logo-smekda.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        /* Animasi Background Blobs */
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
    </style>
</head>
<body class="bg-[#FDF8F0] font-sans antialiased flex min-h-screen overflow-hidden">

    <div class="flex flex-1">
        <div class="flex-1 flex flex-col justify-center px-8 md:px-20 lg:px-32 bg-[#FDF8F0] z-10 relative overflow-hidden">

            {{-- Animated Background Blobs --}}
            <div class="absolute top-0 left-[-10%] w-72 h-72 bg-orange-300 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-[blob_7s_infinite] pointer-events-none fixed"></div>
            <div class="absolute top-[-10%] right-0 w-72 h-72 bg-amber-300 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-[blob_7s_infinite_2s] pointer-events-none fixed"></div>
            <div class="absolute bottom-[-10%] left-20 w-72 h-72 bg-orange-400 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-[blob_7s_infinite_4s] pointer-events-none fixed"></div>

            <a href="{{ route('login') }}" class="absolute top-10 left-10 flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 hover:text-orange-600 transition-colors group z-20">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transform group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Login
            </a>

            <div class="max-w-md w-full mx-auto bg-white/80 backdrop-blur-xl p-8 md:p-10 rounded-[2.5rem] shadow-[0_20px_60px_-15px_rgba(234,88,12,0.15)] hover:shadow-[0_30px_70px_-15px_rgba(234,88,12,0.2)] transition-shadow duration-500 border border-white relative z-10">
                <div class="mb-12 flex flex-col items-center md:items-start text-center md:text-left">
                    <div class="w-16 h-16 bg-orange-600 rounded-[1.5rem] flex items-center justify-center text-white shadow-2xl mb-6 transform -rotate-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                        </svg>
                    </div>

                    <h1 class="text-3xl md:text-4xl font-black text-slate-900 tracking-tighter uppercase italic leading-tight">
                        Lupa <br> <span class="text-orange-600">Password?</span>
                    </h1>
                    <p class="text-slate-500 text-sm font-medium mt-3 italic opacity-80 leading-relaxed">
                        Masukkan email terdaftar untuk menerima tautan pemulihan akun Anda.
                    </p>
                </div>

                @if (session('status'))
                    <div class="mb-8 bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-2xl shadow-sm animate-pulse">
                        <div class="flex items-center gap-3">
                            {{-- GANTI 📧 DENGAN SVG SUCCESS --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-widest text-emerald-700">Email Terkirim</p>
                                <p class="text-xs text-emerald-600 font-medium mt-0.5">{{ session('status') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-8 bg-red-50 border-l-4 border-red-500 p-4 rounded-2xl shadow-sm">
                        <div class="flex items-center gap-3">
                            {{-- GANTI ⚠️ DENGAN SVG WARNING --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-widest text-red-700">Kesalahan</p>
                                <p class="text-xs text-red-600 font-medium mt-0.5">Email tidak ditemukan di sistem kami.</p>
                            </div>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="space-y-8">
                    @csrf

                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Alamat Email Terdaftar</label>
                        <div class="relative group">
                            {{-- GANTI 📧 DENGAN SVG AT-SYMBOL --}}
                            <span class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-orange-600 transition-colors duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206" />
                                </svg>
                            </span>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                                   class="w-full pl-14 pr-6 py-4 bg-white border-none rounded-2xl focus:ring-2 focus:ring-orange-600 transition-all font-bold text-slate-700 shadow-sm outline-none placeholder-slate-300"
                                   placeholder="nama@siswa.smk">
                        </div>
                    </div>

                    <button type="submit" class="relative overflow-hidden w-full py-4 bg-gradient-to-r from-orange-600 to-orange-500 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] hover:from-slate-900 hover:to-slate-800 transition-all duration-500 shadow-[0_10px_20px_rgba(234,88,12,0.3)] hover:shadow-[0_15px_25px_rgba(15,23,42,0.4)] active:scale-95 group z-10">
                        <div class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-500 -z-10"></div>
                        <span class="inline-block group-hover:translate-x-1 transition-transform">Kirim Link Pemulihan</span>
                    </button>
                </form>
            </div>
        </div>

        <div class="hidden lg:block lg:flex-1 relative overflow-hidden bg-slate-900 border-l border-white/5">
            <img src="https://images.pexels.com/photos/207662/pexels-photo-207662.jpeg?auto=compress&cs=tinysrgb&w=2000"
                 class="absolute inset-0 h-full w-full object-cover opacity-40 transform hover:scale-110 transition-transform duration-[10s]"
                 alt="Library Focus">

            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>

            <div class="absolute bottom-20 left-20 right-20">
                <div class="w-12 h-1.5 bg-orange-600 rounded-full mb-8"></div>
                <h2 class="text-5xl font-black text-white leading-tight italic tracking-tighter drop-shadow-2xl">
                    "Kembali <br> <span class="text-orange-500 underline decoration-4 underline-offset-8">Membaca.</span>"
                </h2>
                <p class="mt-8 text-slate-300 font-medium leading-relaxed max-w-sm text-lg opacity-90 drop-shadow-lg">
                    Pulihkan akses Anda agar bisa kembali mengeksplorasi ribuan koleksi literasi digital favorit Anda.
                </p>
            </div>
        </div>
    </div>

</body>
</html>
