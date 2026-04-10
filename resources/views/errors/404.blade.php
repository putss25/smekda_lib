<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan | SMEKDA.LIB</title>
    <link rel="icon" href="{{ asset('images/logo-smekda.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-cream-pro { background-color: #FAF7F2; }
    </style>
</head>
<body class="bg-cream-pro min-h-screen flex items-center justify-center p-6">

    <div class="max-w-5xl w-full bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 overflow-hidden border border-slate-100 grid lg:grid-cols-2">

        <div class="p-12 md:p-16 flex flex-col justify-center">
           <div class="flex items-center gap-3 mb-10">
    {{-- PAKAI IMG TAG --}}
    <img src="{{ asset('images/logo-smekda.png') }}" alt="Logo" class="w-10 h-10 object-contain">

    <div class="h-6 w-[1px] bg-slate-200 mx-1"></div> {{-- Garis pemisah pemanis --}}

    <span class="text-sm font-bold tracking-widest text-slate-400 uppercase">E-Library System</span>
</div>

            <h1 class="text-7xl font-extrabold text-slate-900 tracking-tighter mb-4">404</h1>
            <h2 class="text-2xl font-bold text-slate-800 mb-6 uppercase tracking-tight">Halaman Tidak Ditemukan</h2>

            <p class="text-slate-500 font-medium leading-relaxed mb-10 max-w-sm">
                Mohon maaf, tautan yang Anda tuju tidak tersedia atau telah dipindahkan dari pangkalan data kami.
            </p>

            <div class="flex flex-col sm:flex-row gap-4">
                <a href="/" class="inline-flex justify-center items-center px-8 py-4 bg-slate-900 text-white rounded-xl font-bold uppercase text-[10px] tracking-widest hover:bg-orange-600 transition-all shadow-lg active:scale-95">
                    Kembali ke Beranda
                </a>
                <button onclick="window.history.back()" class="inline-flex justify-center items-center px-8 py-4 bg-white border border-slate-200 text-slate-600 rounded-xl font-bold uppercase text-[10px] tracking-widest hover:border-slate-900 hover:text-slate-900 transition-all">
                    Kembali
                </button>
            </div>
        </div>

        <div class="hidden lg:block relative bg-slate-50">
            <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&q=80&w=1000"
                 class="w-full h-full object-cover grayscale hover:grayscale-0 transition-all duration-1000 opacity-90"
                 alt="Library Professional">
            <div class="absolute inset-0 bg-gradient-to-r from-white via-transparent to-transparent"></div>
        </div>
    </div>

</body>
</html>
