<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - E-Library SMKN 2 Purwakarta</title>
    <link rel="icon" href="{{ asset('images/logo-smekda.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-[#FDF8F0] font-sans antialiased flex min-h-screen overflow-hidden">

    <div class="flex flex-1">
        <div class="flex-1 flex flex-col justify-center px-8 md:px-20 lg:px-32 bg-[#FDF8F0] z-10 relative">

            <div class="max-w-md w-full mx-auto">
                <div class="mb-10 flex flex-col items-center md:items-start text-center md:text-left">
                    <div class="w-16 h-16 bg-slate-900 rounded-[1.5rem] flex items-center justify-center text-white shadow-2xl mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>

                    <h1 class="text-3xl md:text-4xl font-black text-slate-900 tracking-tighter uppercase italic leading-tight">
                        Buat <br> <span class="text-orange-600">Password Baru</span>
                    </h1>
                    <p class="text-slate-500 text-sm font-medium mt-3 italic opacity-80 leading-relaxed">
                        Silakan tentukan kata sandi baru yang kuat untuk keamanan akun Anda.
                    </p>
                </div>

                <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
                    @csrf

                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Email Terdaftar</label>
                        <input type="email" name="email" value="{{ old('email', $request->email) }}" required readonly
                               class="w-full px-6 py-4 bg-slate-100 border-none rounded-2xl font-bold text-slate-400 shadow-inner cursor-not-allowed">
                        <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-red-500 font-bold" />
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Password Baru</label>
                        <input type="password" name="password" required autofocus autocomplete="new-password"
                               class="w-full px-6 py-4 bg-white border-none rounded-2xl focus:ring-2 focus:ring-orange-600 transition-all font-bold text-slate-700 shadow-sm outline-none">
                        <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-red-500 font-bold" />
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" required autocomplete="new-password"
                               class="w-full px-6 py-4 bg-white border-none rounded-2xl focus:ring-2 focus:ring-orange-600 transition-all font-bold text-slate-700 shadow-sm outline-none">
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-xs text-red-500 font-bold" />
                    </div>

                    <button type="submit" class="w-full py-5 mt-4 bg-orange-600 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] hover:bg-slate-900 transition-all shadow-xl shadow-orange-900/20 active:scale-95 group">
                        <span class="inline-block group-hover:translate-x-1 transition-transform">Perbarui Password</span>
                    </button>
                </form>
            </div>
        </div>

        <div class="hidden lg:block lg:flex-1 relative overflow-hidden bg-slate-900 border-l border-white/5">
            <img src="https://images.unsplash.com/photo-1516979187457-637abb4f9353?q=80&w=2070&auto=format&fit=crop"
                 class="absolute inset-0 h-full w-full object-cover opacity-40 transform hover:scale-110 transition-transform duration-[10s]"
                 alt="Books Visual">

            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/20 to-transparent"></div>

            <div class="absolute bottom-20 left-20 right-20">
                <div class="w-12 h-1.5 bg-orange-600 rounded-full mb-8"></div>
                <h2 class="text-5xl font-black text-white leading-tight italic tracking-tighter drop-shadow-2xl">
                    "Keamanan <br> <span class="text-orange-500 underline decoration-4 underline-offset-8">Prioritas Kami.</span>"
                </h2>
                <p class="mt-8 text-slate-300 font-medium leading-relaxed max-w-sm text-lg opacity-90 drop-shadow-lg">
                    Pastikan kata sandi Anda unik dan kuat untuk melindungi seluruh riwayat literasi Anda di E-Library SMEKDA.
                </p>
            </div>
        </div>
    </div>

</body>
</html>
