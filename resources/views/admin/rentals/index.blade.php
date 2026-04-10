@extends('layouts.admin')

@section('content')
{{-- Letakkan di bawah judul Manajemen Sirkulasi Buku --}}
<div class="mb-10 flex justify-between items-center">
    <h1 class="text-3xl font-black text-slate-800 tracking-tight italic uppercase">
        Manajemen <span class="text-orange-600">Sirkulasi Buku</span>
    </h1>
    {{-- Tombol Cetak Transaksi --}}
    <a href="{{ route('admin.rentals.print') }}" target="_blank" class="px-6 py-3 bg-slate-800 text-white rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-orange-600 transition-all shadow-xl shadow-slate-900/20">
        🖨️ Cetak Laporan
    </a>
</div>

{{-- 1. TABEL PENDING (ANTRIAN KONFIRMASI) --}}
<div class="mb-16">
    <h2 class="text-sm font-black text-slate-400 uppercase tracking-[0.2em] mb-6 flex items-center gap-3">
        <span class="w-2 h-2 bg-orange-500 rounded-full"></span> Antrian Konfirmasi
    </h2>
    <div class="bg-white rounded-[2.5rem] shadow-xl border border-orange-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-orange-50/50 border-b border-orange-100 text-[10px] font-black uppercase text-slate-400">
                    <tr>
                        <th class="p-6">Siswa</th>
                        <th class="p-6">Buku</th>
                        <th class="p-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($pendingRentals as $pending)
                    <tr class="hover:bg-orange-50/10 transition-colors">
                        <td class="p-6">
                            <div class="font-black text-slate-800 text-sm">{{ $pending->user->name }}</div>
                            {{-- INFO KELAS SISWA (BARU) --}}
                            <div class="text-[9px] font-black text-orange-600 uppercase tracking-widest mt-0.5">{{ $pending->user->class ?? 'Belum Diatur' }}</div>
                            <div class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1.5">{{ $pending->created_at->diffForHumans() }}</div>
                        </td>
                        <td class="p-6 font-bold text-orange-600 italic text-sm">{{ $pending->book->title }}</td>
                        <td class="p-6 text-right">
                            <div class="flex justify-end gap-2">
                                <form action="{{ route('admin.rentals.approve', $pending->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-5 py-2.5 bg-emerald-500 text-white rounded-xl text-[10px] font-black uppercase shadow-lg shadow-emerald-500/20 hover:bg-emerald-600 transition-all active:scale-95">Setujui</button>
                                </form>
                                <form action="{{ route('admin.rentals.reject', $pending->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-5 py-2.5 bg-red-500 text-white rounded-xl text-[10px] font-black uppercase shadow-lg shadow-red-500/20 hover:bg-red-600 transition-all active:scale-95">Tolak</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="p-16 text-center text-slate-400 font-bold italic">Tidak ada permintaan baru.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- 2. TABEL BORROWED (PEMINJAMAN AKTIF) --}}
<div class="mt-12">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
        <h2 class="text-sm font-black text-slate-400 uppercase tracking-[0.2em] flex items-center gap-3">
            <span class="w-2 h-2 bg-indigo-500 rounded-full"></span> Peminjaman Aktif
        </h2>

        {{-- SEARCH BAR KHUSUS PEMINJAMAN --}}
        <form action="{{ route('admin.rentals.index') }}" method="GET" class="w-full md:w-72">
            <div class="relative group">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari peminjam atau buku..."
                       class="w-full pl-10 pr-4 py-2 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 transition-all text-xs font-bold shadow-sm outline-none">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-indigo-500 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
            </div>
        </form>
    </div>
    <div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 border-b border-slate-100 text-[10px] font-black uppercase text-slate-400">
                    <tr>
                        <th class="p-6">Peminjam</th>
                        <th class="p-6">Buku</th>
                        <th class="p-6">Deadline</th>
                        <th class="p-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($activeBorrowings as $item)
                    <tr class="hover:bg-slate-50/50 group transition-colors">
                        <td class="p-6">
                            <div class="font-black text-slate-800 text-sm">{{ $item->user->name }}</div>
                            {{-- INFO KELAS SISWA (BARU) --}}
                            <div class="text-[9px] font-black text-indigo-500 uppercase tracking-widest mt-0.5">{{ $item->user->class ?? 'Belum Diatur' }}</div>
                        </td>
                        <td class="p-6 font-bold text-slate-600 italic text-sm group-hover:text-orange-600 transition-colors">{{ $item->book->title }}</td>
                        <td class="p-6">
                            <span class="px-3 py-1.5 rounded-full bg-red-50 text-red-600 text-[10px] font-black border border-red-100 uppercase tracking-tighter">
                                {{ \Carbon\Carbon::parse($item->return_date)->format('d M Y') }}
                            </span>
                        </td>
                        <td class="p-6 text-right">
                            {{-- TOMBOL PEMICU SWEETALERT --}}
                            <button type="button" onclick="handleReturn({{ $item->id }})" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl text-[10px] font-black uppercase shadow-lg shadow-indigo-900/20 transition-all active:scale-95">
                                Selesai Pinjam
                            </button>

                            {{-- FORM TERSEMBUNYI --}}
                            <form id="return-form-{{ $item->id }}" action="{{ route('admin.rentals.return', $item->id) }}" method="POST" class="hidden">
                                @csrf @method('PATCH')
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="p-16 text-center text-slate-400 font-bold italic text-sm">Belum ada buku yang sedang dipinjam.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- KODE PAGINATION UNTUK PEMINJAMAN AKTIF --}}
    @if($activeBorrowings instanceof \Illuminate\Pagination\LengthAwarePaginator && $activeBorrowings->hasPages())
        <div class="p-6 border-t border-slate-100">
            {{ $activeBorrowings->links() }}
        </div>
    @endif
</div>

{{-- WAJIB: SCRIPT JAVASCRIPT --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function handleReturn(id) {
        Swal.fire({
            title: 'Buku Dikembalikan?',
            text: "Pastikan fisik buku sudah diterima dalam kondisi baik.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4f46e5', // Indigo-600
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Ya, Selesai!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-[2rem]',
                confirmButton: 'rounded-xl font-bold px-6 py-3',
                cancelButton: 'rounded-xl font-bold px-6 py-3'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Mencari form berdasarkan ID unik dan mengirimkannya
                const form = document.getElementById('return-form-' + id);
                if (form) {
                    form.submit();
                } else {
                    console.error('Form tidak ditemukan untuk ID: ' + id);
                }
            }
        })
    }
</script>
@endsection