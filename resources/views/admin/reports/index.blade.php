@extends('layouts.admin')

@section('content')

    @php
        // Proteksi error jika variabel tidak dikirim dari Controller
        $tab = $tab ?? request('tab', 'pending');
        $search = $search ?? request('search', '');
        $pendingCount = $pendingCount ?? \App\Models\Report::where('status', 'pending')->count();
        $resolvedCount = $resolvedCount ?? \App\Models\Report::where('status', 'resolved')->count();
    @endphp

<div class="max-w-7xl mx-auto px-4 mb-24">
    {{-- HEADER & SEARCH BAR --}}
    <div class="mb-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight uppercase italic">Kotak Masuk <span class="text-orange-600">Laporan</span></h1>
            <p class="text-slate-500 text-sm font-medium mt-1">Pantau keluhan, masukan, dan laporan dari siswa di sini.</p>
        </div>

        {{-- Form Pencarian --}}
        <form action="{{ route('admin.reports.index') }}" method="GET" class="w-full lg:w-auto flex items-center gap-3">
            {{-- Pertahankan tab yang sedang aktif --}}
            <input type="hidden" name="tab" value="{{ $tab }}">

            <div class="relative w-full lg:w-72">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, keluhan, atau tipe..."
                       class="w-full pl-10 pr-4 py-3 rounded-2xl border border-slate-200 bg-white text-sm font-medium focus:outline-none focus:ring-2 focus:ring-orange-500 transition-all shadow-sm">
            </div>
          
        </form>
    </div>

    {{-- TAB PEMISAH (MENUNGGU vs SELESAI) --}}
    <div class="flex items-center gap-4 mb-8 border-b border-slate-200 pb-4 overflow-x-auto no-scrollbar">
        <a href="{{ request()->fullUrlWithQuery(['tab' => 'pending', 'page' => 1]) }}"
           class="flex items-center gap-2 px-6 py-3 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all {{ $tab == 'pending' ? 'bg-orange-100 text-orange-600 border border-orange-200 shadow-sm' : 'bg-white text-slate-400 hover:bg-slate-50 border border-slate-100' }}">
            <div class="w-2 h-2 rounded-full {{ $tab == 'pending' ? 'bg-orange-500 animate-pulse' : 'bg-slate-300' }}"></div>
            Menunggu Penanganan ({{ $pendingCount }})
        </a>

        <a href="{{ request()->fullUrlWithQuery(['tab' => 'resolved', 'page' => 1]) }}"
           class="flex items-center gap-2 px-6 py-3 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all {{ $tab == 'resolved' ? 'bg-emerald-100 text-emerald-600 border border-emerald-200 shadow-sm' : 'bg-white text-slate-400 hover:bg-slate-50 border border-slate-100' }}">
            <div class="w-2 h-2 rounded-full {{ $tab == 'resolved' ? 'bg-emerald-500' : 'bg-slate-300' }}"></div>
            Selesai Diatasi ({{ $resolvedCount }})
        </a>
    </div>

    {{-- DAFTAR LAPORAN --}}
    <div class="flex flex-col gap-6 mb-10">
        @forelse($reports as $report)
            <div class="bg-white rounded-[2rem] p-6 md:p-8 shadow-sm border {{ $report->status == 'pending' ? 'border-orange-200 shadow-orange-900/5' : 'border-slate-100' }} transition-all relative overflow-hidden">

                {{-- Label Garis Kiri untuk status --}}
                <div class="absolute left-0 top-0 bottom-0 w-2 {{ $report->status == 'pending' ? 'bg-orange-500' : 'bg-emerald-500' }}"></div>

                <div class="flex flex-col md:flex-row gap-6 items-start justify-between ml-4">
                    {{-- Info User & Tipe --}}
                    <div class="flex-1 w-full">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center font-black text-slate-600 shadow-sm shrink-0">
                                {{ substr($report->user->name ?? '?', 0, 1) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-bold text-sm text-slate-900 truncate">{{ $report->user->name ?? 'User Dihapus' }}</h3>
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">{{ $report->created_at->diffForHumans() }}</p>
                            </div>

                            {{-- Badge Tipe Laporan --}}
                            @php
                                $badgeColor = 'bg-slate-100 text-slate-600';
                                if($report->type == 'akun') $badgeColor = 'bg-blue-100 text-blue-600';
                                elseif($report->type == 'buku') $badgeColor = 'bg-purple-100 text-purple-600';
                                elseif($report->type == 'sistem') $badgeColor = 'bg-red-100 text-red-600';
                                elseif($report->type == 'ulasan') $badgeColor = 'bg-amber-100 text-amber-600';
                            @endphp

                            <span class="ml-4 px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest shrink-0 {{ $badgeColor }}">
                                Kategori: {{ $report->type }}
                            </span>
                        </div>

                        {{-- Isi Pesan --}}
                        <div class="bg-slate-50 rounded-2xl p-5 border border-slate-100 text-sm text-slate-700 font-medium leading-relaxed mb-4">
                            "{{ $report->message }}"
                        </div>

                        {{-- Jika laporannya terkait buku --}}
                        @if($report->book)
                            <div class="inline-flex items-center gap-2 px-4 py-2 bg-orange-50 rounded-xl border border-orange-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.25c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18c-2.305 0-4.408.867-6 2.292m0-14.25v14.25" />
                                </svg>
                                <span class="text-[10px] font-black text-orange-700 uppercase tracking-widest">Terkait Buku: {{ $report->book->title }}</span>
                            </div>
                        @endif
                    </div>

                    {{-- Status & Aksi --}}
                    <div class="flex flex-col items-end gap-3 w-full md:w-[160px] shrink-0">
                        @if($report->status == 'pending')
                            <span class="px-4 py-1.5 bg-orange-100 text-orange-600 rounded-lg text-[10px] font-black uppercase tracking-widest border border-orange-200">
                                Menunggu
                            </span>
                            <form id="resolve-form-{{ $report->id }}" action="{{ route('admin.reports.resolve', $report->id) }}" method="POST" class="w-full">
                                @csrf
                                @method('PATCH')
                                <button type="button" onclick="confirmResolve({{ $report->id }}, 'resolve')" class="w-full py-3 bg-slate-900 text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-emerald-500 transition-all shadow-lg active:scale-95 text-center">
                                    Tandai Selesai
                                </button>
                            </form>
                        @else
                            <span class="px-4 py-1.5 bg-emerald-50 text-emerald-600 rounded-lg text-[10px] font-black uppercase tracking-widest border border-emerald-200 flex items-center justify-center gap-1 w-full">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                                Selesai
                            </span>
                            
                            {{-- Tombol Batal Selesai & Hapus Permanen --}}
                            <div class="flex gap-2 w-full mt-1">
                                <form id="unresolve-form-{{ $report->id }}" action="{{ route('admin.reports.resolve', $report->id) }}" method="POST" class="w-1/2">
                                    @csrf
                                    @method('PATCH')
                                    <button type="button" onclick="confirmResolve({{ $report->id }}, 'unresolve')" class="w-full py-2 bg-white text-slate-400 border border-slate-200 rounded-xl text-[9px] font-black uppercase tracking-widest hover:bg-slate-50 hover:text-orange-600 hover:border-orange-200 transition-all active:scale-95 text-center" title="Batal Selesai">
                                        Batal
                                    </button>
                                </form>
                                
                                <form id="delete-form-{{ $report->id }}" action="{{ route('admin.reports.destroy', $report->id) }}" method="POST" class="w-1/2">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete({{ $report->id }})" class="w-full py-2 bg-white text-slate-400 border border-slate-200 rounded-xl text-[9px] font-black uppercase tracking-widest hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition-all active:scale-95 text-center" title="Hapus Permanen">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="py-20 text-center bg-white rounded-[3rem] border-4 border-dashed border-slate-100 flex flex-col items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 text-slate-200 mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <h3 class="text-xl font-black text-slate-800 tracking-tight uppercase italic mb-2">
                    {{ $search ? 'Data Tidak Ditemukan' : 'Belum Ada Laporan' }}
                </h3>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">
                    {{ $search ? 'Coba gunakan kata kunci pencarian yang lain.' : 'Sistem berjalan dengan lancar.' }}
                </p>
                @if($search)
                    <a href="{{ route('admin.reports.index', ['tab' => $tab]) }}" class="mt-6 px-6 py-2 rounded-xl border border-slate-200 text-slate-500 text-xs font-bold hover:bg-slate-50">Reset Pencarian</a>
                @endif
            </div>
        @endempty
    </div>

    {{-- PAGINASI --}}
    <div class="mt-6">
        {{ $reports->links() }}
    </div>
</div>

{{-- SCRIPT SWEETALERT UNTUK KONFIRMASI --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Konfirmasi Selesai / Batal Selesai
    function confirmResolve(reportId, actionType) {
        let titleText = actionType === 'resolve' ? 'Tandai Selesai?' : 'Batalkan Status Selesai?';
        let descText = actionType === 'resolve' ? 'Pastikan laporan ini memang sudah ditangani.' : 'Laporan ini akan dikembalikan ke daftar Menunggu Penanganan.';
        let btnColor = actionType === 'resolve' ? '#10b981' : '#ea580c'; // Hijau atau Orange
        let formId = actionType === 'resolve' ? 'resolve-form-' : 'unresolve-form-';

        Swal.fire({
            title: titleText,
            text: descText,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: btnColor,
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'YA, LANJUTKAN!',
            cancelButtonText: 'BATAL',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-[2.5rem] p-8',
                confirmButton: 'rounded-xl font-black px-6 py-3 uppercase text-[10px] tracking-widest shadow-lg',
                cancelButton: 'rounded-xl font-black px-6 py-3 uppercase text-[10px] tracking-widest'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Memproses...',
                    html: 'Menyimpan perubahan status.',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading() }
                });
                document.getElementById(formId + reportId).submit();
            }
        })
    }

    // Konfirmasi Hapus Laporan Permanen
    function confirmDelete(reportId) {
        Swal.fire({
            title: 'Hapus Permanen?',
            text: 'Laporan ini akan dihapus sepenuhnya dari sistem dan tidak dapat dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444', // Merah
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'YA, HAPUS!',
            cancelButtonText: 'BATAL',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-[2.5rem] p-8',
                confirmButton: 'rounded-xl font-black px-6 py-3 uppercase text-[10px] tracking-widest shadow-lg shadow-red-500/30',
                cancelButton: 'rounded-xl font-black px-6 py-3 uppercase text-[10px] tracking-widest'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Menghapus...',
                    html: 'Laporan sedang dihapus.',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading() }
                });
                document.getElementById('delete-form-' + reportId).submit();
            }
        })
    }
</script>
@endsection