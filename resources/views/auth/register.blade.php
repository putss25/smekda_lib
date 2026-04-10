<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - E-Library SMKN 2 Purwakarta</title>
    <link rel="icon" href="{{ asset('images/logo-smekda.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        /* Animasi Background Blobs */
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
    </style>
</head>
<body class="bg-[#FDF8F0] font-sans antialiased flex h-screen overflow-hidden">

    <div class="flex flex-1 h-full w-full">
        {{-- BAGIAN KIRI: SLIDE OTOMATIS (SISTEM TIDAK DIUBAH) --}}
        <div class="hidden lg:block lg:flex-1 relative overflow-hidden bg-slate-950 h-full">

            {{-- Slide 1 --}}
            <div class="register-slide absolute inset-0 transition-opacity duration-1000 opacity-100">
                <img src="https://images.pexels.com/photos/256541/pexels-photo-256541.jpeg?auto=compress&cs=tinysrgb&w=2000"
                     class="absolute inset-0 h-full w-full object-cover opacity-50" alt="Library Study">
                <div class="absolute inset-0 bg-gradient-to-tr from-orange-600/40 via-transparent to-transparent"></div>
                <div class="absolute bottom-20 left-20 right-20">
                    <h2 class="text-5xl font-black text-white leading-tight italic tracking-tighter drop-shadow-2xl">
                        "Mulai <br> <span class="text-orange-500 underline decoration-4 underline-offset-8">petualanganmu.</span>"
                    </h2>
                    <p class="mt-8 text-slate-200 font-medium leading-relaxed max-w-sm text-lg opacity-90">
                        Daftar sekarang untuk meminjam koleksi digital dan memperluas cakrawala pengetahuanmu.
                    </p>
                </div>
            </div>

            {{-- Slide 2 --}}
            <div class="register-slide absolute inset-0 transition-opacity duration-1000 opacity-0">
                <img src="https://images.pexels.com/photos/1034008/pexels-photo-1034008.jpeg?auto=compress&cs=tinysrgb&w=2000"
                     class="absolute inset-0 h-full w-full object-cover opacity-50" alt="Learning">
                <div class="absolute inset-0 bg-gradient-to-tr from-blue-600/40 via-transparent to-transparent"></div>
                <div class="absolute bottom-20 left-20 right-20">
                    <h2 class="text-5xl font-black text-white leading-tight italic tracking-tighter drop-shadow-2xl">
                        "Wujudkan <br> <span class="text-blue-400 underline decoration-4 underline-offset-8">mimpimu.</span>"
                    </h2>
                    <p class="mt-8 text-slate-200 font-medium leading-relaxed max-w-sm text-lg opacity-90">
                        Akses ribuan literatur berkualitas untuk mendukung perjalanan akademismu di SMEKDA.
                    </p>
                </div>
            </div>

            {{-- Slide 3 --}}
            <div class="register-slide absolute inset-0 transition-opacity duration-1000 opacity-0">
                <img src="https://images.pexels.com/photos/159711/books-bookstore-book-reading-159711.jpeg?auto=compress&cs=tinysrgb&w=2000"
                     class="absolute inset-0 h-full w-full object-cover opacity-50" alt="Books">
                <div class="absolute inset-0 bg-gradient-to-tr from-emerald-600/40 via-transparent to-transparent"></div>
                <div class="absolute bottom-20 left-20 right-20">
                    <h2 class="text-5xl font-black text-white leading-tight italic tracking-tighter drop-shadow-2xl">
                        "Jadilah yang <br> <span class="text-emerald-400 underline decoration-4 underline-offset-8">terbaik.</span>"
                    </h2>
                    <p class="mt-8 text-slate-200 font-medium leading-relaxed max-w-sm text-lg opacity-90">
                        Literasi adalah kunci utama untuk membuka pintu kesuksesan di masa depan.
                    </p>
                </div>
            </div>

            {{-- Indikator Slide (Dots) --}}
            <div class="absolute bottom-12 left-20 flex gap-2 z-20">
                <div class="register-dot w-12 h-3 rounded-full bg-orange-500 transition-all duration-500 shadow-lg shadow-orange-500/50"></div>
                <div class="register-dot w-3 h-3 rounded-full bg-white/20 transition-all duration-500"></div>
                <div class="register-dot w-3 h-3 rounded-full bg-white/20 transition-all duration-500"></div>
            </div>
        </div>

        {{-- BAGIAN KANAN: FORM PENDAFTARAN --}}
        <div class="flex-1 h-screen overflow-y-auto no-scrollbar bg-[#FDF8F0] z-10 relative overflow-hidden">
        
            {{-- Animated Background Blobs --}}
            <div class="absolute top-0 left-[-10%] w-72 h-72 bg-orange-300 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-[blob_7s_infinite] pointer-events-none fixed"></div>
            <div class="absolute top-[-10%] right-0 w-72 h-72 bg-amber-300 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-[blob_7s_infinite_2s] pointer-events-none fixed"></div>
            <div class="absolute bottom-[-10%] left-20 w-72 h-72 bg-orange-400 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-[blob_7s_infinite_4s] pointer-events-none fixed"></div>

            <div class="min-h-[100vh] grid place-items-center py-10 px-6 md:px-12 lg:px-20 relative z-10 w-full">

                <div class="max-w-md w-full bg-white/80 backdrop-blur-xl p-8 md:p-10 rounded-[2.5rem] shadow-[0_20px_60px_-15px_rgba(234,88,12,0.15)] hover:shadow-[0_30px_70px_-15px_rgba(234,88,12,0.2)] transition-shadow duration-500 border border-white my-auto block">

                    {{-- Header & Logo --}}
                    <div class="mb-6 flex flex-col items-center text-center">
                        <img src="{{ asset('images/logo-smekda.png') }}" alt="Logo SMEKDA" class="h-20 w-auto mb-4 drop-shadow-sm transform transition-transform hover:scale-105 duration-500">

                        <h1 class="text-2xl md:text-3xl font-black text-slate-900 tracking-tight uppercase italic leading-tight">
                            Daftar <span class="text-orange-600">Siswa Baru</span>
                        </h1>
                        <p class="text-slate-500 text-xs font-medium mt-1">
                            Lengkapi data diri untuk mendapatkan akses penuh.
                        </p>
                    </div>

                    {{-- Notifikasi Error --}}
                    @if ($errors->any())
                        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-2xl shadow-sm">
                            <p class="text-[10px] font-black uppercase tracking-widest text-red-700">Terjadi Kesalahan</p>
                            <ul class="mt-1 text-xs text-red-600 font-medium list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        {{-- Input Foto Profil --}}
                        <div class="flex flex-col items-center gap-2 mb-4">
                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Foto Profil (Opsional)</label>
                            <div class="relative group">
                                <div class="absolute inset-0 bg-orange-500 rounded-full blur-xl opacity-0 group-hover:opacity-20 transition-opacity"></div>
                                <div class="relative w-20 h-20 rounded-full overflow-hidden border-4 border-slate-50 shadow-md bg-slate-100 flex items-center justify-center">
                                    <img id="avatarPreview" class="hidden w-full h-full object-cover">
                                    <div id="avatarPlaceholder" class="text-2xl group-hover:scale-110 transition-transform text-slate-400"><i class="fa-solid fa-user"></i>👤</div>
                                    <label class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all cursor-pointer backdrop-blur-sm">
                                        <span class="text-[8px] font-black text-white uppercase tracking-widest">Upload</span>
                                        <input type="file" name="photo" class="hidden" onchange="previewAvatar(event)" accept="image/*">
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- Input Nama --}}
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 ml-1">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name') }}" required autofocus
                                   class="w-full px-5 py-3.5 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-orange-600/10 focus:border-orange-500 transition-all font-semibold text-slate-700 outline-none placeholder-slate-300 text-sm"
                                   placeholder="Masukkan nama lengkap">
                        </div>

                    {{-- Input Kelas / Jurusan (DROPDOWN LENGKAP & GROUPING) --}}
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 ml-1">Pilih Kelas</label>
                            <div class="relative group">
                                <select name="class" required
                                        class="w-full px-5 py-3.5 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-orange-600/10 focus:border-orange-500 transition-all font-semibold text-slate-700 outline-none appearance-none cursor-pointer text-sm">
                                    <option value="" disabled selected>Pilih Tingkat & Jurusan...</option>
                                    
                                    {{-- KELOMPOK KELAS X --}}
                                    <optgroup label="--- KELAS X ---">
                                        <option value="X RPL" {{ old('class') == 'X RPL' ? 'selected' : '' }}>X RPL (Rekayasa Perangkat Lunak)</option>
                                        <option value="X TKJ" {{ old('class') == 'X TKJ' ? 'selected' : '' }}>X TKJ (Teknik Komputer & Jaringan)</option>
                                        <option value="X BDP" {{ old('class') == 'X BDP' ? 'selected' : '' }}>X BDP (Bisnis Daring & Pemasaran)</option>
                                        <option value="X OTKP" {{ old('class') == 'X OTKP' ? 'selected' : '' }}>X OTKP (Otomatisasi & Tata Kelola)</option>
                                        <option value="X AKL" {{ old('class') == 'X AKL' ? 'selected' : '' }}>X AKL (Akuntansi & Keuangan)</option>
                                        <option value="X Tata Busana" {{ old('class') == 'X Tata Busana' ? 'selected' : '' }}>X Tata Busana</option>
                                    </optgroup>

                                    {{-- KELOMPOK KELAS XI --}}
                                    <optgroup label="--- KELAS XI ---">
                                        <option value="XI RPL" {{ old('class') == 'XI RPL' ? 'selected' : '' }}>XI RPL (Rekayasa Perangkat Lunak)</option>
                                        <option value="XI TKJ" {{ old('class') == 'XI TKJ' ? 'selected' : '' }}>XI TKJ (Teknik Komputer & Jaringan)</option>
                                        <option value="XI BDP" {{ old('class') == 'XI BDP' ? 'selected' : '' }}>XI BDP (Bisnis Daring & Pemasaran)</option>
                                        <option value="XI OTKP" {{ old('class') == 'XI OTKP' ? 'selected' : '' }}>XI OTKP (Otomatisasi & Tata Kelola)</option>
                                        <option value="XI AKL" {{ old('class') == 'XI AKL' ? 'selected' : '' }}>XI AKL (Akuntansi & Keuangan)</option>
                                        <option value="XI Tata Busana" {{ old('class') == 'XI Tata Busana' ? 'selected' : '' }}>XI Tata Busana</option>
                                    </optgroup>

                                    {{-- KELOMPOK KELAS XII --}}
                                    <optgroup label="--- KELAS XII ---">
                                        <option value="XII RPL" {{ old('class') == 'XII RPL' ? 'selected' : '' }}>XII RPL (Rekayasa Perangkat Lunak)</option>
                                        <option value="XII TKJ" {{ old('class') == 'XII TKJ' ? 'selected' : '' }}>XII TKJ (Teknik Komputer & Jaringan)</option>
                                        <option value="XII BDP" {{ old('class') == 'XII BDP' ? 'selected' : '' }}>XII BDP (Bisnis Daring & Pemasaran)</option>
                                        <option value="XII OTKP" {{ old('class') == 'XII OTKP' ? 'selected' : '' }}>XII OTKP (Otomatisasi & Tata Kelola)</option>
                                        <option value="XII AKL" {{ old('class') == 'XII AKL' ? 'selected' : '' }}>XII AKL (Akuntansi & Keuangan)</option>
                                        <option value="XII Tata Busana" {{ old('class') == 'XII Tata Busana' ? 'selected' : '' }}>XII Tata Busana</option>
                                    </optgroup>
                                </select>
                                
                                {{-- Ikon Panah Custom --}}
                                <div class="absolute inset-y-0 right-0 flex items-center pr-5 pointer-events-none text-slate-400 group-hover:text-orange-500 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        {{-- Input Email --}}
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 ml-1">Email Address</label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                   class="w-full px-5 py-3.5 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-orange-600/10 focus:border-orange-500 transition-all font-semibold text-slate-700 outline-none placeholder-slate-300 text-sm"
                                   placeholder="nama@siswa.smk">
                        </div>

                        {{-- Input Password dengan Toggle Mata --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 ml-1">Password</label>
                                <div class="relative group">
                                    <input type="password" name="password" id="password_field" required
                                           class="w-full pl-5 pr-12 py-3.5 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-orange-600/10 focus:border-orange-500 transition-all font-semibold text-slate-700 outline-none placeholder-slate-300 text-sm"
                                           placeholder="••••••••">
                                    <button type="button" id="toggle_password" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-orange-600 focus:outline-none transition-colors duration-300">
                                        <svg id="eye_open" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg id="eye_closed" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 ml-1">Konfirmasi</label>
                                <div class="relative group">
                                    <input type="password" name="password_confirmation" id="password_confirmation_field" required
                                           class="w-full pl-5 pr-12 py-3.5 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-orange-600/10 focus:border-orange-500 transition-all font-semibold text-slate-700 outline-none placeholder-slate-300 text-sm"
                                           placeholder="••••••••">
                                    <button type="button" id="toggle_password_confirmation" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-orange-600 focus:outline-none transition-colors duration-300">
                                        <svg id="eye_open_conf" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg id="eye_closed_conf" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Tombol --}}
                        <button type="submit" class="relative overflow-hidden w-full py-4 mt-6 bg-gradient-to-r from-orange-600 to-orange-500 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] hover:from-slate-900 hover:to-slate-800 transition-all duration-500 shadow-[0_10px_20px_rgba(234,88,12,0.3)] hover:shadow-[0_15px_25px_rgba(15,23,42,0.4)] active:scale-95 group z-10">
                            <div class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-500 -z-10"></div>
                            <span class="inline-block group-hover:translate-x-1 transition-transform">Daftar Sekarang</span>
                        </button>
                    </form>

                    <p class="mt-8 text-center text-sm font-medium text-slate-400">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="text-orange-600 font-black hover:text-slate-900 transition-colors underline decoration-2 decoration-orange-100 hover:decoration-slate-900 underline-offset-4">
                            Masuk di sini
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- SCRIPTS (SISTEM TIDAK DIUBAH SAMA SEKALI) --}}
    <script>
        // 1. PREVIEW FOTO PROFIL
        function previewAvatar(event) {
            const reader = new FileReader();
            reader.onload = function(){
                const output = document.getElementById('avatarPreview');
                const placeholder = document.getElementById('avatarPlaceholder');
                output.src = reader.result;
                output.classList.remove('hidden');
                placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(event.target.files[0]);
        }

        // 2. AUTO-SLIDE LOGIC
        document.addEventListener('DOMContentLoaded', () => {
            const slides = document.querySelectorAll('.register-slide');
            const dots = document.querySelectorAll('.register-dot');
            let currentSlide = 0;

            function showSlide(index) {
                slides.forEach((slide, i) => {
                    slide.classList.replace('opacity-100', 'opacity-0');
                    // Reset Dots
                    dots[i].classList.replace('bg-orange-500', 'bg-white/20');
                    dots[i].classList.replace('w-12', 'w-3');
                    dots[i].classList.remove('shadow-lg', 'shadow-orange-500/50');
                });

                slides[index].classList.replace('opacity-0', 'opacity-100');
                // Active Dot
                dots[index].classList.replace('bg-white/20', 'bg-orange-500');
                dots[index].classList.replace('w-3', 'w-12');
                dots[index].classList.add('shadow-lg', 'shadow-orange-500/50');
            }

            function nextSlide() {
                currentSlide = (currentSlide + 1) % slides.length;
                showSlide(currentSlide);
            }

            setInterval(nextSlide, 5000);

            // 3. TOGGLE PASSWORD LOGIC
            function setupPasswordToggle(toggleBtnId, fieldId, eyeOpenId, eyeClosedId) {
                const toggleBtn = document.getElementById(toggleBtnId);
                const field = document.getElementById(fieldId);
                const eyeOpen = document.getElementById(eyeOpenId);
                const eyeClosed = document.getElementById(eyeClosedId);

                if(toggleBtn && field) {
                    toggleBtn.addEventListener('click', function() {
                        const isPassword = field.type === 'password';
                        field.type = isPassword ? 'text' : 'password';
                        
                        if (isPassword) {
                            eyeOpen.classList.add('hidden');
                            eyeClosed.classList.remove('hidden');
                        } else {
                            eyeOpen.classList.remove('hidden');
                            eyeClosed.classList.add('hidden');
                        }
                    });
                }
            }

            setupPasswordToggle('toggle_password', 'password_field', 'eye_open', 'eye_closed');
            setupPasswordToggle('toggle_password_confirmation', 'password_confirmation_field', 'eye_open_conf', 'eye_closed_conf');
        });
    </script>
</body>
</html>