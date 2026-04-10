@extends('layouts.admin')

@section('content')

    {{-- 1. HEADER DASHBOARD --}}
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Dashboard <span class="text-orange-600 italic">Overview</span></h1>
            <p class="text-slate-500 text-sm font-medium mt-1">Pantau sirkulasi dan manajemen perpustakaan secara real-time.</p>
        </div>
        <div class="px-4 py-2 bg-white rounded-2xl shadow-sm border border-slate-100 flex items-center gap-3">
            <div class="w-2 h-2 bg-emerald-500 rounded-full animate-ping"></div>
            <p class="text-xs font-bold text-slate-600 uppercase tracking-widest">{{ date('l, d F Y') }}</p>
        </div>
    </div>

    {{-- 2. BANNER HERO --}}
    <div class="relative overflow-hidden rounded-[2.5rem] bg-[#0F172A] shadow-xl group min-h-[300px] flex items-center mb-10 border border-slate-800">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&q=80&w=2000"
                 class="w-full h-full object-cover opacity-20 transform group-hover:scale-105 transition-transform duration-1000 mix-blend-overlay"
                 alt="Library Admin">
            <div class="absolute inset-0 bg-gradient-to-r from-[#0F172A] via-[#0F172A]/90 to-transparent"></div>
        </div>

        <div class="relative z-10 px-10 py-12 md:px-16 lg:w-2/3">
            <h2 class="text-3xl md:text-4xl font-black text-white leading-tight tracking-tight">
                Kelola Koleksi <br> <span class="text-orange-500 italic">Lebih Efisien!</span> 🚀
            </h2>
            <p class="mt-4 text-slate-400 text-sm md:text-base leading-relaxed max-w-md font-medium">
                Panel kendali khusus Administrator. Tambah koleksi buku, pantau peminjaman, dan kelola laporan dalam satu tempat.
            </p>

            <div class="mt-8 flex flex-wrap gap-4">
                <a href="{{ route('admin.books.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-orange-600 hover:bg-orange-500 text-white font-bold rounded-xl transition-all shadow-lg shadow-orange-900/40 group/btn">
                    <span>+ Tambah Buku Baru</span>
                </a>
                <a href="{{ route('admin.rentals.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-white/10 hover:bg-white/20 text-white font-bold rounded-xl transition-all backdrop-blur-md border border-white/10">
                    Cek Transaksi
                </a>
            </div>
        </div>
    </div>

    {{-- 3. STATS CARDS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-50 rounded-full transition-transform group-hover:scale-150 duration-500 z-0"></div>
            <div class="relative z-10 flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Koleksi</p>
                    <h3 class="text-4xl font-black text-slate-800 tracking-tighter">{{ $totalBooks }}</h3>
                </div>
                <div class="w-14 h-14 bg-indigo-600 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-200">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.25c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18c-2.305 0-4.408.867-6 2.292m0-14.25v14.25" /></svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
             <div class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-50 rounded-full transition-transform group-hover:scale-150 duration-500 z-0"></div>
             <div class="relative z-10 flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Anggota</p>
                    <h3 class="text-4xl font-black text-slate-800 tracking-tighter">{{ $totalUsers }}</h3>
                </div>
                <div class="w-14 h-14 bg-emerald-600 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-200">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
                </div>
             </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
             <div class="absolute -right-4 -top-4 w-24 h-24 bg-orange-50 rounded-full transition-transform group-hover:scale-150 duration-500 z-0"></div>
             <div class="relative z-10 flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Sedang Dipinjam</p>
                    <h3 class="text-4xl font-black text-slate-800 tracking-tighter">{{ $activeRentals }}</h3>
                </div>
                <div class="w-14 h-14 bg-orange-600 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-orange-200">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
             </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
             <div class="absolute -right-4 -top-4 w-24 h-24 bg-purple-50 rounded-full transition-transform group-hover:scale-150 duration-500 z-0"></div>
             <div class="relative z-10 flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Sirkulasi</p>
                    <h3 class="text-4xl font-black text-slate-800 tracking-tighter">{{ $totalRentals }}</h3>
                </div>
                <div class="w-14 h-14 bg-purple-600 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-purple-200">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 14.25v2.25m3-4.5v4.5m3-6.75v6.75m3-9v9M6 20.25h12A2.25 2.25 0 0020.25 18V6a2.25 2.25 0 00-2.25-2.25H6A2.25 2.25 0 003.75 6v12A2.25 2.25 0 006 20.25z" /></svg>
                </div>
             </div>
        </div>
    </div>

    {{-- 4. CHARTS GRID --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">
        {{-- Tren Peminjaman Chart --}}
        <div class="lg:col-span-2 bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
                <div>
                    <h3 class="text-lg font-black text-slate-800 tracking-tight uppercase italic">Tren Peminjaman</h3>
                    <p class="text-xs text-slate-400 font-medium">Aktivitas sirkulasi peminjaman buku</p>
                </div>

                {{-- FORM FILTER BULAN (AJAX READY) --}}
                <div class="flex items-center gap-3">
                    <label for="monthFilter" class="text-[10px] font-black text-slate-400 uppercase tracking-widest hidden sm:block">Pilih Bulan:</label>
                    <div class="relative">
                        <input type="month" id="monthFilter"
                               value="{{ isset($selectedMonth) ? $selectedMonth : now()->format('Y-m') }}"
                               class="bg-slate-50 border border-slate-200 text-slate-700 text-xs font-bold rounded-xl pl-4 pr-3 py-2.5 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none cursor-pointer shadow-sm transition-all hover:bg-slate-100">
                    </div>
                </div>
            </div>

            <div class="h-[300px] w-full overflow-x-auto custom-scrollbar pb-2">
                <div style="min-width: 800px; height: 100%;">
                    <canvas id="borrowingTrendChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Kategori Populer Chart --}}
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
            <div class="mb-8 text-center">
                <h3 class="text-lg font-black text-slate-800 tracking-tight uppercase italic">Kategori Populer</h3>
                <p class="text-xs text-slate-400 font-medium">Distribusi buku berdasarkan kategori</p>
            </div>
            <div class="h-[250px] w-full flex justify-center">
                <canvas id="categoryDistributionChart"></canvas>
            </div>
        </div>
    </div>

    {{-- 5. QUICK ACTIONS & ALERTS (3 KOLOM) --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-10">

        {{-- KOLOM 1: Antrian Peminjaman --}}
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-lg font-black text-slate-800 tracking-tight uppercase italic">Antrian Baru</h3>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Menunggu konfirmasi</p>
                </div>
                <a href="{{ route('admin.rentals.index') }}" class="text-[9px] font-black text-orange-600 hover:text-white bg-orange-50 hover:bg-orange-600 px-3 py-1.5 rounded-lg uppercase tracking-widest transition-colors">Semua</a>
            </div>

            <div class="space-y-3">
                @forelse($pendingRentals as $rental)
                    <div class="flex items-center gap-3 p-3 rounded-2xl border border-slate-100 hover:bg-slate-50 transition-colors">
                        <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center font-black flex-shrink-0">
                            {{ substr($rental->user->name ?? 'U', 0, 1) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="text-xs font-bold text-slate-800 truncate">{{ $rental->user->name ?? 'Anonim' }}</h4>
                            {{-- MENAMPILKAN KELAS DI ANTRIAN --}}
                            <p class="text-[9px] text-orange-600 font-black uppercase tracking-widest">{{ $rental->user->kelas ?? 'Belum Diatur' }}</p>
                            <p class="text-[10px] text-slate-500 truncate mt-0.5">{{ $rental->book->title ?? 'Buku Dihapus' }}</p>
                        </div>
                        <span class="text-[9px] font-black text-slate-400 uppercase flex-shrink-0">{{ $rental->created_at->diffForHumans(null, true, true) }}</span>
                    </div>
                @empty
                    <div class="text-center py-6 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Tidak ada antrian</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- KOLOM 2: SISWA TERLAMBAT (WARNING CARD) --}}
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-red-100 relative overflow-hidden">
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-red-50 rounded-full blur-xl z-0"></div>
            <div class="flex justify-between items-center mb-6 relative z-10">
                <div>
                    <h3 class="text-lg font-black text-red-600 tracking-tight uppercase italic">Terlambat</h3>
                    <p class="text-[10px] text-red-400/80 font-bold uppercase tracking-widest">Melewati batas waktu</p>
                </div>
                <a href="{{ route('admin.rentals.index') }}" class="text-[9px] font-black text-red-600 hover:text-white bg-red-50 hover:bg-red-600 px-3 py-1.5 rounded-lg uppercase tracking-widest transition-colors">Semua</a>
            </div>

            <div class="space-y-3 relative z-10">
                @forelse($lateReturns as $late)
                 @php
                        $lateDays = (int) \Carbon\Carbon::parse($late->return_date)->startOfDay()->diffInDays(now()->startOfDay());
                        $lateDays = $lateDays == 0 ? 1 : $lateDays;
                        $fine = $lateDays * 1000;
                    @endphp
                    <div class="flex items-center gap-3 p-3 rounded-2xl border border-red-100 bg-red-50/30 hover:bg-red-50 transition-colors">
                        <div class="w-10 h-10 rounded-xl bg-red-100 text-red-600 flex items-center justify-center font-black flex-shrink-0 shadow-sm border border-red-200/50">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="text-xs font-bold text-slate-800 truncate">{{ $late->user->name ?? 'Anonim' }}</h4>
                            {{-- MENAMPILKAN KELAS DI KOTAK TERLAMBAT --}}
                            <p class="text-[9px] text-red-500 font-black uppercase tracking-widest">{{ $late->user->kelas ?? 'Belum Diatur' }}</p>
                            <p class="text-[10px] text-slate-500 truncate mt-0.5">{{ $late->book->title ?? '-' }}</p>
                        </div>
                        <div class="flex flex-col items-end flex-shrink-0">
                            <span class="text-[10px] font-black text-red-600 uppercase">{{ $lateDays }} Hari</span>
                            <span class="text-[9px] font-bold text-red-400">Rp{{ number_format($fine, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-6 bg-emerald-50 rounded-2xl border border-dashed border-emerald-200">
                        <p class="text-[10px] font-black text-emerald-600 uppercase tracking-widest">✨ Semua Aman</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- KOLOM 3: BUKU TERPOPULER --}}
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-lg font-black text-slate-800 tracking-tight uppercase italic">Buku Favorit</h3>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Paling banyak dipinjam</p>
                </div>
            </div>

            <div class="space-y-3">
                @forelse($topBooks as $book)
                    <div class="flex items-center gap-3 p-3 rounded-2xl border border-slate-100 hover:bg-slate-50 transition-colors">
                        @if($book->cover)
                            <img src="{{ asset('storage/' . $book->cover) }}" class="w-8 h-10 object-cover rounded-md shadow-sm border border-slate-200 flex-shrink-0">
                        @else
                            <div class="w-8 h-10 bg-slate-200 rounded-md flex items-center justify-center text-[7px] text-slate-400 font-bold flex-shrink-0">No Cover</div>
                        @endif

                        <div class="flex-1 min-w-0">
                            <h4 class="text-xs font-bold text-slate-800 truncate">{{ $book->title }}</h4>
                            <p class="text-[9px] text-slate-400 uppercase font-black tracking-wider mt-0.5">{{ $book->category->name ?? 'Umum' }}</p>
                        </div>
                        <div class="flex flex-col items-center bg-slate-100 px-3 py-1.5 rounded-xl border border-slate-200 flex-shrink-0">
                            <span class="text-xs font-black text-slate-800 leading-none">{{ $book->borrowings_count }}x</span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-6 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Belum ada data</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    {{-- SCRIPTS --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Set default font for charts
        Chart.defaults.font.family = "'Inter', sans-serif";
        Chart.defaults.color = '#94a3b8';

        // Inisialisasi Line Chart
        const ctxTrend = document.getElementById('borrowingTrendChart').getContext('2d');
        let trendChart = new Chart(ctxTrend, {
            type: 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Buku Dipinjam',
                    data: @json($chartData),
                    borderColor: '#ea580c',
                    backgroundColor: 'rgba(234, 88, 12, 0.1)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#ea580c',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        padding: 12,
                        titleFont: { size: 13, weight: 'bold' },
                        bodyFont: { size: 12 },
                        displayColors: false,
                        cornerRadius: 8,
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f1f5f9', drawBorder: false },
                        ticks: { stepSize: 1, padding: 10 }
                    },
                    x: {
                        grid: { display: false, drawBorder: false },
                        ticks: { padding: 10, maxRotation: 45, minRotation: 0 }
                    }
                }
            }
        });

        // AJAX Handle Filter Bulan
        const monthFilterInput = document.getElementById('monthFilter');

        if(monthFilterInput) {
            monthFilterInput.addEventListener('change', function() {
                const selectedMonth = this.value;
                const url = `{{ route('admin.dashboard') }}?month=${selectedMonth}`;

                // Tambahkan efek loading visual pada canvas
                document.getElementById('borrowingTrendChart').style.opacity = '0.3';

                fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    // Update data chart
                    trendChart.data.labels = data.labels;
                    trendChart.data.datasets[0].data = data.data;
                    trendChart.update();

                    // Kembalikan opacity
                    document.getElementById('borrowingTrendChart').style.opacity = '1';
                })
                .catch(error => {
                    console.error('Gagal mengambil data chart:', error);
                    document.getElementById('borrowingTrendChart').style.opacity = '1';
                });
            });
        }

        // Doughnut Chart: Kategori
        const ctxCat = document.getElementById('categoryDistributionChart').getContext('2d');
        new Chart(ctxCat, {
            type: 'doughnut',
            data: {
                labels: @json($catLabels),
                datasets: [{
                    data: @json($catTotals),
                    backgroundColor: ['#4f46e5', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899', '#3b82f6', '#f43f5e'],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true, padding: 20, font: { size: 11 } }
                    },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        padding: 10,
                        bodyFont: { size: 13 },
                        cornerRadius: 8,
                    }
                },
                cutout: '75%'
            }
        });
    </script>
@endsection