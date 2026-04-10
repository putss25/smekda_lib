@extends('layouts.admin')

@section('content')
<div class="mb-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
    <div>
        <h1 class="text-3xl font-black text-slate-800 tracking-tight italic uppercase">Moderasi <span class="text-orange-600">Ulasan</span></h1>
        <p class="text-slate-500 text-sm font-medium mt-1">Kelola suara siswa untuk menjaga kualitas konten perpustakaan.</p>
    </div>

    {{-- SEARCH BAR ULASAN --}}
    <form action="{{ route('admin.reviews.index') }}" method="GET" class="w-full lg:w-80">
        <div class="relative group">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama siswa atau isi ulasan..."
                   class="w-full pl-12 pr-5 py-3 bg-white border border-slate-200 rounded-2xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all font-semibold text-slate-700 shadow-sm outline-none placeholder-slate-400">
            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-orange-500 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </span>
        </div>
    </form>
</div>

<div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-100 overflow-hidden mb-20">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100 text-[10px] font-black uppercase tracking-widest text-slate-400">
                    <th class="py-6 px-8 text-center w-20">No</th>
                    <th class="py-6 px-6">Siswa</th>
                    <th class="py-6 px-6">Judul Buku</th>
                    <th class="py-6 px-6 text-center">Rating</th>
                    <th class="py-6 px-6">Isi Ulasan</th>
                    <th class="py-6 px-8 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($reviews as $review)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="py-6 px-8 text-center font-bold text-slate-400">{{ $loop->iteration }}</td>
                    <td class="py-6 px-6">
                        <div class="font-black text-slate-800 text-sm">{{ $review->user->name }}</div>
                        {{-- KELAS SISWA DITAMBAHKAN DI SINI --}}
                        <div class="text-[10px] font-black text-orange-500 uppercase tracking-widest mt-0.5">{{ $review->user->class ?? 'Belum Diatur' }}</div>
                        <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">{{ $review->created_at->diffForHumans() }}</div>
                    </td>
                    <td class="py-6 px-6">
                        <span class="font-bold text-orange-600 text-sm italic">{{ $review->book->title ?? 'Buku Dihapus' }}</span>
                    </td>
                    <td class="py-6 px-6 text-center">
                        <span class="font-black text-amber-500 flex items-center justify-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4">
                                <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                            </svg>
                            {{ $review->rating }}.0
                        </span>
                    </td>
                    <td class="py-6 px-6 text-slate-500 text-xs italic leading-relaxed">
                        "{{ $review->comment }}"
                    </td>
                    <td class="py-6 px-8 text-right">
                        <form id="delete-form-{{ $review->id }}" action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="button" onclick="confirmDelete({{ $review->id }})" class="p-3 bg-red-50 text-red-500 hover:bg-red-500 hover:text-white rounded-xl transition-all shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-20 text-center text-slate-400 font-bold uppercase tracking-widest text-[10px]">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" class="w-16 h-16 mx-auto mb-4 opacity-20 text-slate-900">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3h9m-9 3h3m-6.75 4.125a3 3 0 0 0 3 3h10.5a3 3 0 0 0 3-3v-10.5a3 3 0 0 0-3-3H5.25a3 3 0 0 0-3 3v10.5a3 3 0 0 0 3 3Z" />
                        </svg>
                        @if(request('search'))
                            Tidak ada ulasan yang cocok dengan "{{ request('search') }}"
                        @else
                            Belum ada ulasan yang masuk.
                        @endif
                    </td>
                </tr>
                @endforelse
          </tbody>
        </table>
    </div>

    {{-- KODE PAGINATION --}}
    @if($reviews instanceof \Illuminate\Pagination\LengthAwarePaginator && $reviews->hasPages())
        <div class="p-6 border-t border-slate-100">
            {{ $reviews->links() }}
        </div>
    @endif

</div> {{-- Penutup dari div bg-white pembungkus utama --}}

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Ulasan?',
            text: "Ulasan ini akan dihapus secara permanen dari sistem.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ea580c',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-[2rem]',
                confirmButton: 'rounded-xl font-bold px-6 py-3',
                cancelButton: 'rounded-xl font-bold px-6 py-3'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        })
    }
</script>
@endsection