<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Keamanan - E-Library SMKN 2 Purwakarta</title>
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

            <div class="max-w-md w-full mx-auto bg-white/80 backdrop-blur-xl p-8 md:p-10 rounded-[2.5rem] shadow-[0_20px_60px_-15px_rgba(234,88,12,0.15)] hover:shadow-[0_30px_70px_-15px_rgba(234,88,12,0.2)] transition-shadow duration-500 border border-white relative z-10">
                <div class="mb-10 flex flex-col items-center md:items-start text-center md:text-left">
                    <div class="w-16 h-16 bg-slate-900 rounded-[1.5rem] flex items-center justify-center text-white shadow-2xl mb-6 transform rotate-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>

                    <h1 class="text-3xl md:text-4xl font-black text-slate-900 tracking-tighter uppercase italic leading-tight">
                        Area <br> <span class="text-orange-600">Sangat Aman</span>
                    </h1>
                    <p class="text-slate-500 text-sm font-medium mt-4 italic opacity-80 leading-relaxed">
                        Ini adalah area aman aplikasi. Harap konfirmasi kata sandi Anda sebelum melanjutkan tindakan ini.
                    </p>
                </div>

                <form method="POST" action="{{ route('password.confirm') }}" class="space-y-8">
                    @csrf

                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Konfirmasi Password Anda</label>
                        <div class="relative group">
                            {{-- GANTI EMOJI 🔒 DENGAN SVG LOCK --}}
                            <span class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-orange-600 transition-colors duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </span>
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                   class="w-full pl-14 pr-6 py-4 bg-white border-none rounded-2xl focus:ring-2 focus:ring-orange-600 transition-all font-bold text-slate-700 shadow-sm outline-none placeholder-slate-300"
                                   placeholder="••••••••">
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-red-500 font-bold" />
                    </div>

                    <button type="submit" class="relative overflow-hidden w-full py-4 bg-gradient-to-r from-orange-600 to-orange-500 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] hover:from-slate-900 hover:to-slate-800 transition-all duration-500 shadow-[0_10px_20px_rgba(234,88,12,0.3)] hover:shadow-[0_15px_25px_rgba(15,23,42,0.4)] active:scale-95 group z-10">
                        <div class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-500 -z-10"></div>
                        <span class="inline-block group-hover:translate-x-1 transition-transform">Konfirmasi Akses</span>
                    </button>
                </form>
            </div>
        </div>

        <div class="hidden lg:block lg:flex-1 relative overflow-hidden bg-slate-900 border-l border-white/5">
            <img src="https://images.pexels.com/photos/256417/pexels-photo-256417.jpeg?auto=compress&cs=tinysrgb&w=2000"
                 class="absolute inset-0 h-full w-full object-cover opacity-30 transform hover:scale-110 transition-transform duration-[10s]"
                 alt="Security Visual">

            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/20 to-transparent"></div>

            <div class="absolute bottom-20 left-20 right-20">
                <div class="w-12 h-1.5 bg-orange-600 rounded-full mb-8"></div>
                <h2 class="text-5xl font-black text-white leading-tight italic tracking-tighter drop-shadow-2xl">
                    "Lindungi <br> <span class="text-orange-500 underline decoration-4 underline-offset-8">Akun Anda.</span>"
                </h2>
                <p class="mt-8 text-slate-300 font-medium leading-relaxed max-w-sm text-lg opacity-90 drop-shadow-lg">
                    Keamanan data literasi digital di SMEKDA Library adalah prioritas utama kami.
                </p>
            </div>
        </div>
    </div>

</body>
</html>
