@php
    if(request('layout') == 'admin') {
        $layout = 'layouts.admin';
    } elseif(request('layout') == 'student') {
        $layout = 'layouts.student';
    } elseif(Auth::user()->role == 'admin' || Auth::user()->usertype == 'admin') {
        $layout = 'layouts.admin';
    } else {
        $layout = 'layouts.student';
    }
@endphp

@extends($layout)

@section('content')

    <div class="mb-10 max-w-4xl mx-auto px-4">
        <h1 class="text-3xl font-black text-slate-800 tracking-tight italic">Informasi <span class="text-orange-600">Profil</span></h1>
        <p class="text-slate-500 text-sm font-medium mt-1">Kelola identitas diri dan keamanan akun SMEKDA Library Anda.</p>
    </div>

    <div class="max-w-4xl mx-auto space-y-10 mb-20 px-4">
        
        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
            <div class="p-8 md:p-12">
                <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-10">
                    @csrf
                    @method('patch')

                    <div class="flex flex-col md:flex-row gap-12 items-center md:items-start">
                        <div class="space-y-4 flex flex-col items-center">
                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Foto Profil</label>
                            <div class="relative group">
                                <div class="absolute inset-0 bg-orange-500 rounded-full blur-xl opacity-10 group-hover:opacity-30 transition-opacity"></div>
                                <div class="relative w-36 h-36 rounded-[2.5rem] overflow-hidden border-4 border-white shadow-2xl bg-slate-100">
                                    <img id="avatarPreview" 
                                         src="{{ $user->photo ? asset('storage/' . $user->photo) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=f97316&color=fff' }}" 
                                         class="w-full h-full object-cover">
                                    
                                    <label for="photoInput" class="absolute inset-0 bg-black/50 flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition-all cursor-pointer backdrop-blur-sm">
                                        <span class="text-white text-[10px] font-black uppercase tracking-widest">Ubah Foto</span>
                                        <input type="file" name="photo" id="photoInput" class="hidden" onchange="previewAvatar(event)" accept="image/*">
                                    </label>
                                </div>
                            </div>
                            @error('photo') <p class="text-red-500 text-[10px] font-bold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex-1 w-full space-y-6">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Nama Lengkap</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                                       class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-orange-600 transition-all font-bold text-slate-700 shadow-sm" required>
                                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Alamat Email</label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" 
                                       class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-orange-600 transition-all font-bold text-slate-700 shadow-sm" required>
                                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            {{-- Pengecekan Kondisi: Hanya tampil jika BUKAN admin --}}
                            @if(Auth::user()->role != 'admin' && Auth::user()->usertype != 'admin')
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Kelas Saat Ini</label>
                                <div class="relative">
                                    {{-- Asumsi nama kolom di database kamu adalah 'kelas', sesuaikan jika namanya beda (misal: 'class') --}}
                                    <input type="text" value="{{ $user->kelas ?? 'Belum ada kelas' }}" 
                                           class="w-full px-6 py-4 bg-slate-200 border-none rounded-2xl font-bold text-slate-500 cursor-not-allowed shadow-sm opacity-80" 
                                           readonly disabled>
                                    
                                    <div class="absolute inset-y-0 right-0 pr-6 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                    </div>
                                </div>
                                
                                <p class="text-orange-600 text-[11px] font-bold mt-2 ml-1 flex items-center gap-1.5">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Ada kesalahan kelas? Silakan laporkan ke Admin untuk melakukan perubahan.
                                </p>
                            </div>
                            @endif

                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center gap-4 pt-8 border-t border-slate-50">
                        <button type="submit" class="w-full sm:w-max px-10 py-4 bg-orange-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-orange-500 transition-all shadow-xl shadow-orange-900/20 active:scale-95">
                            Simpan Perubahan
                        </button>
                        @if (session('status') === 'profile-updated')
                            <p class="text-emerald-500 text-xs font-bold animate-bounce">✓ Profil Berhasil Diperbarui!</p>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
            <div class="p-8 md:p-12">
                <div class="mb-8">
                    <h2 class="text-xl font-black text-slate-800 tracking-tight italic">Keamanan <span class="text-orange-600">Akun</span></h2>
                    <p class="text-slate-400 text-xs font-medium mt-1">Gunakan kata sandi yang kuat untuk melindungi akun Anda.</p>
                </div>
                
                <form method="post" action="{{ route('password.update') }}" class="space-y-8">
                    @csrf
                    @method('put')

                    <div class="grid grid-cols-1 gap-8">
                        {{-- Current Password --}}
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Password Saat Ini</label>
                            <div class="relative group">
                                <input type="password" name="current_password" id="current_password_field" class="w-full px-6 py-4 pr-12 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-orange-600 transition-all shadow-sm">
                                <button type="button" id="toggle_current_password" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-orange-600 focus:outline-none transition-colors duration-300">
                                    <svg id="eye_open_curr" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg id="eye_closed_curr" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                    </svg>
                                </button>
                            </div>
                            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1 text-xs text-red-500 font-bold" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            {{-- New Password --}}
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Password Baru</label>
                                <div class="relative group">
                                    <input type="password" name="password" id="password_field" class="w-full px-6 py-4 pr-12 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-orange-600 transition-all shadow-sm">
                                    <button type="button" id="toggle_password" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-orange-600 focus:outline-none transition-colors duration-300">
                                        <svg id="eye_open_new" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg id="eye_closed_new" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                        </svg>
                                    </button>
                                </div>
                                <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1 text-xs text-red-500 font-bold" />
                            </div>

                            {{-- Confirm New Password --}}
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Konfirmasi Password Baru</label>
                                <div class="relative group">
                                    <input type="password" name="password_confirmation" id="password_confirmation_field" class="w-full px-6 py-4 pr-12 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-orange-600 transition-all shadow-sm">
                                    <button type="button" id="toggle_password_confirmation" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-orange-600 focus:outline-none transition-colors duration-300">
                                        <svg id="eye_open_conf" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg id="eye_closed_conf" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                        </svg>
                                    </button>
                                </div>
                                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1 text-xs text-red-500 font-bold" />
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center gap-4 pt-8 border-t border-slate-50">
                        <button type="submit" class="w-full sm:w-max px-10 py-4 bg-slate-900 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-800 transition-all shadow-xl active:scale-95">
                            Update Password
                        </button>
                        @if (session('status') === 'password-updated')
                            <p class="text-emerald-500 text-xs font-bold animate-bounce">✓ Password Berhasil Diubah!</p>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // 1. PREVIEW FOTO PROFIL
        function previewAvatar(event) {
            const input = event.target;
            const reader = new FileReader();
            
            reader.onload = function(){
                const output = document.getElementById('avatarPreview');
                output.src = reader.result;
            };
            
            if (input.files && input.files[0]) {
                reader.readAsDataURL(input.files[0]);
            }
        }

        // 2. TOGGLE PASSWORD LOGIC
        document.addEventListener('DOMContentLoaded', () => {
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

            // Inisialisasi untuk ketiga field password
            setupPasswordToggle('toggle_current_password', 'current_password_field', 'eye_open_curr', 'eye_closed_curr');
            setupPasswordToggle('toggle_password', 'password_field', 'eye_open_new', 'eye_closed_new');
            setupPasswordToggle('toggle_password_confirmation', 'password_confirmation_field', 'eye_open_conf', 'eye_closed_conf');
        });
    </script>

@endsection