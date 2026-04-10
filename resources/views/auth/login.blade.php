<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-Library SMKN 2 Purwakarta</title>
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
        /* Animasi Shake untuk Error */
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        .animate-shake { animation: shake 0.4s ease-in-out; }
    </style>
</head>
<body class="bg-[#FDF8F0] font-sans antialiased flex min-h-screen overflow-hidden">
    <div class="flex flex-1">

        {{-- BAGIAN KIRI: FORM LOGIN --}}
        <div class="flex-1 flex flex-col justify-center px-6 md:px-12 lg:px-24 bg-[#FDF8F0] z-10 relative overflow-hidden">
            
            {{-- Animated Background Blobs --}}
            <div class="absolute top-0 left-[-10%] w-72 h-72 bg-orange-300 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-[blob_7s_infinite] pointer-events-none"></div>
            <div class="absolute top-[-10%] right-0 w-72 h-72 bg-amber-300 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-[blob_7s_infinite_2s] pointer-events-none"></div>
            <div class="absolute bottom-[-10%] left-20 w-72 h-72 bg-orange-400 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-[blob_7s_infinite_4s] pointer-events-none"></div>

            {{-- Card Putih Pembungkus Form --}}
            <div class="max-w-md w-full mx-auto bg-white/80 backdrop-blur-xl p-10 md:p-12 rounded-[2.5rem] shadow-[0_20px_60px_-15px_rgba(234,88,12,0.15)] border border-white relative z-10 hover:shadow-[0_30px_70px_-15px_rgba(234,88,12,0.2)] transition-shadow duration-500">

                {{-- Header & Logo --}}
                <div class="mb-10 flex flex-col items-center text-center">
                    <img src="{{ asset('images/logo-smekda.png') }}" alt="Logo SMEKDA" class="h-24 w-auto mb-6 drop-shadow-sm transform transition-transform hover:scale-105 duration-500">

                    <h1 class="text-2xl md:text-3xl font-black text-slate-900 tracking-tight uppercase italic leading-tight">
                        Selamat Datang
                    </h1>
                    <p class="text-slate-500 text-sm font-medium mt-2">
                        Silakan masuk ke akun E-Library Anda.
                    </p>
                </div>

                {{-- Notifikasi Error --}}
                @if ($errors->any())
                    <div class="mb-8 bg-red-50 border-l-4 border-red-500 p-4 rounded-2xl shadow-sm animate-shake">
                        <div class="flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-widest text-red-700">Akses Ditolak</p>
                                <p class="text-xs text-red-600 font-medium mt-0.5">Email atau password salah.</p>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Form Login --}}
                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    {{-- Input Email --}}
                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 ml-1">Email Address</label>
                        <div class="relative group">
                            <span class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-orange-600 transition-colors duration-300 pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206" />
                                </svg>
                            </span>
                            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                                   class="w-full pl-14 pr-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-orange-600/10 focus:border-orange-500 transition-all font-semibold text-slate-700 outline-none placeholder-slate-300"
                                   placeholder="nama@siswa.smk">
                        </div>
                    </div>

                    {{-- Input Password --}}
                    <div class="space-y-2">
                        <div class="flex justify-between items-center px-1">
                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500">Password</label>
                            <a href="{{ route('password.request') }}" class="text-[10px] font-black text-orange-600 uppercase tracking-widest hover:underline transition-all">Lupa password?</a>
                        </div>
                        <div class="relative group">
                            {{-- Ikon Gembok (Kiri) --}}
                            <span class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-orange-600 transition-colors duration-300 pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </span>
                            
                            {{-- Input Field --}}
                            <input type="password" name="password" id="password_field" required
                                   class="w-full pl-14 pr-12 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-orange-600/10 focus:border-orange-500 transition-all font-semibold text-slate-700 outline-none placeholder-slate-300"
                                   placeholder="••••••••">
                            
                            {{-- Toggle Mata (Kanan) --}}
                            <button type="button" id="toggle_password" class="absolute right-5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-orange-600 focus:outline-none transition-colors duration-300">
                                {{-- Ikon Mata Terbuka --}}
                                <svg id="eye_open" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                {{-- Ikon Mata Tercoret (Disembunyikan awalnya) --}}
                                <svg id="eye_closed" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Ingat Saya --}}
                    <div class="flex items-center ml-1">
                        <input id="remember_me" name="remember" type="checkbox" class="h-4 w-4 text-orange-600 focus:ring-orange-500 border-slate-200 rounded-md cursor-pointer">
                        <label for="remember_me" class="ml-2 block text-xs font-bold text-slate-500 uppercase tracking-widest cursor-pointer select-none">Ingat Saya</label>
                    </div>

                    {{-- Tombol Submit --}}
                    <button type="submit" class="relative overflow-hidden w-full py-4 bg-gradient-to-r from-orange-600 to-orange-500 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] hover:from-slate-900 hover:to-slate-800 transition-all duration-500 shadow-[0_10px_20px_rgba(234,88,12,0.3)] hover:shadow-[0_15px_25px_rgba(15,23,42,0.4)] active:scale-95 group z-10">
                        <div class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-500 -z-10"></div>
                        <span class="inline-block group-hover:translate-x-1 transition-transform">Masuk Sekarang</span>
                    </button>
                </form>

                {{-- Link Daftar --}}
                <p class="mt-8 text-center text-sm font-medium text-slate-400">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-orange-600 font-black hover:text-slate-900 transition-colors underline decoration-2 decoration-orange-100 hover:decoration-slate-900 underline-offset-4">
                        Daftar di sini
                    </a>
                </p>
            </div>
        </div>

        {{-- BAGIAN KANAN: SLIDE OTOMATIS --}}
        <div class="hidden lg:block lg:flex-1 relative overflow-hidden bg-slate-950">
            {{-- Slide 1 --}}
            <div class="login-slide absolute inset-0 transition-opacity duration-1000 opacity-100">
                <img src="https://images.pexels.com/photos/256541/pexels-photo-256541.jpeg?auto=compress&cs=tinysrgb&w=2000"
                     class="absolute inset-0 h-full w-full object-cover opacity-40">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>
                <div class="absolute bottom-20 left-20 right-20">
                    <div class="w-12 h-1.5 bg-orange-600 rounded-full mb-8"></div>
                    <h2 class="text-5xl font-black text-white leading-tight italic tracking-tighter drop-shadow-2xl">
                        "Buku adalah <br> <span class="text-orange-500 underline decoration-4 underline-offset-8">jendela dunia.</span>"
                    </h2>
                    <p class="mt-8 text-slate-300 font-medium leading-relaxed max-w-sm text-lg opacity-90">
                        Bergabunglah dengan ribuan siswa SMEKDA lainnya dan temukan jutaan pengetahuan.
                    </p>
                </div>
            </div>

            {{-- Slide 2 --}}
            <div class="login-slide absolute inset-0 transition-opacity duration-1000 opacity-0">
                <img src="https://images.pexels.com/photos/1034008/pexels-photo-1034008.jpeg?auto=compress&cs=tinysrgb&w=2000"
                     class="absolute inset-0 h-full w-full object-cover opacity-40">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>
                <div class="absolute bottom-20 left-20 right-20">
                    <div class="w-12 h-1.5 bg-blue-500 rounded-full mb-8"></div>
                    <h2 class="text-5xl font-black text-white leading-tight italic tracking-tighter drop-shadow-2xl">
                        "Literasi Digital <br> <span class="text-blue-400 underline decoration-4 underline-offset-8">Tanpa Batas.</span>"
                    </h2>
                    <p class="mt-8 text-slate-300 font-medium leading-relaxed max-w-sm text-lg opacity-90">
                        Akses koleksi buku terbaik dari mana saja dan kapan saja lewat satu genggaman.
                    </p>
                </div>
            </div>

            {{-- Slide 3 --}}
            <div class="login-slide absolute inset-0 transition-opacity duration-1000 opacity-0">
                <img src="https://images.pexels.com/photos/159711/books-bookstore-book-reading-159711.jpeg?auto=compress&cs=tinysrgb&w=2000"
                     class="absolute inset-0 h-full w-full object-cover opacity-40">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>
                <div class="absolute bottom-20 left-20 right-20">
                    <div class="w-12 h-1.5 bg-emerald-500 rounded-full mb-8"></div>
                    <h2 class="text-5xl font-black text-white leading-tight italic tracking-tighter drop-shadow-2xl">
                        "Masa Depan <br> <span class="text-emerald-400 underline decoration-4 underline-offset-8">Dimulai Hari Ini.</span>"
                    </h2>
                    <p class="mt-8 text-slate-300 font-medium leading-relaxed max-w-sm text-lg opacity-90">
                        Persiapkan dirimu untuk tantangan global dengan memperluas wawasan setiap hari.
                    </p>
                </div>
            </div>

            {{-- Indikator Slide (Dots) --}}
            <div class="absolute bottom-12 left-20 flex gap-4 z-20">
                <div class="login-dot w-3 h-3 rounded-full bg-orange-600 transition-all duration-500 shadow-lg shadow-orange-600/50"></div>
                <div class="login-dot w-3 h-3 rounded-full bg-white/20 transition-all duration-500"></div>
                <div class="login-dot w-3 h-3 rounded-full bg-white/20 transition-all duration-500"></div>
            </div>
        </div>

    </div>

    {{-- SCRIPT AUTO-SLIDE & TOGGLE PASSWORD --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Logika Auto-Slide
            const slides = document.querySelectorAll('.login-slide');
            const dots = document.querySelectorAll('.login-dot');
            let currentSlide = 0;

            function showSlide(index) {
                slides.forEach((slide, i) => {
                    slide.classList.replace('opacity-100', 'opacity-0');
                    dots[i].classList.replace('bg-orange-600', 'bg-white/20');
                    dots[i].classList.remove('shadow-lg', 'shadow-orange-600/50');
                });

                slides[index].classList.replace('opacity-0', 'opacity-100');
                dots[index].classList.replace('bg-white/20', 'bg-orange-600');
                dots[index].classList.add('shadow-lg', 'shadow-orange-600/50');
            }

            function nextSlide() {
                currentSlide = (currentSlide + 1) % slides.length;
                showSlide(currentSlide);
            }

            setInterval(nextSlide, 5000);

            // Logika Toggle Password
            const togglePasswordBtn = document.getElementById('toggle_password');
            const passwordField = document.getElementById('password_field');
            const eyeOpen = document.getElementById('eye_open');
            const eyeClosed = document.getElementById('eye_closed');

            if(togglePasswordBtn && passwordField) {
                togglePasswordBtn.addEventListener('click', function() {
                    const isPassword = passwordField.type === 'password';
                    
                    // Toggle tipe input
                    passwordField.type = isPassword ? 'text' : 'password';
                    
                    // Toggle ikon mata
                    if (isPassword) {
                        eyeOpen.classList.add('hidden');
                        eyeClosed.classList.remove('hidden');
                    } else {
                        eyeOpen.classList.remove('hidden');
                        eyeClosed.classList.add('hidden');
                    }
                });
            }
        });
    </script>
</body>
</html>