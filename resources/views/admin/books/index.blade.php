@extends('layouts.admin')

@section('content')

    <div class="mb-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight italic">Manajemen <span class="text-orange-600">Koleksi Buku</span></h1>
        <p class="text-slate-500 text-sm font-medium mt-1">Total terdapat {{ $books->count() }} judul buku di perpustakaan.</p>
        </div>

        {{-- ACTION BUTTONS & SEARCH BAR --}}
        <div class="flex flex-col md:flex-row items-center gap-4 w-full lg:w-auto">

            {{-- SEARCH BAR --}}
            <form action="{{ route('admin.books.index') }}" method="GET" class="w-full md:w-72">
                <div class="relative group">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari judul atau penulis..."
                           class="w-full pl-12 pr-5 py-3 bg-white border border-slate-200 rounded-2xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all font-semibold text-slate-700 shadow-sm outline-none placeholder-slate-400">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-orange-500 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                </div>
            </form>

            <div class="flex items-center gap-3 w-full md:w-auto">
                <a href="{{ route('admin.books.print') }}" target="_blank" class="flex-1 md:flex-none flex items-center justify-center gap-2 bg-white text-slate-700 px-5 py-3 rounded-2xl font-bold shadow-sm border border-slate-200 hover:bg-slate-50 transition-all active:scale-95 text-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.844l.892-1.689a3.375 3.375 0 015.776 0l.892 1.689m-9.317 0h12.742m-12.742 0l1.117 8.375A2.25 2.25 0 005.441 21h13.118a2.25 2.25 0 002.235-1.953l1.117-8.375M7.5 7.5h9m-9 4.5h9m-9-9.5l.892-1.689a3.375 3.375 0 015.776 0l.892 1.689" /></svg>
                    <span>Cetak</span>
                </a>

                <a href="{{ route('admin.books.create') }}" class="flex-1 md:flex-none flex items-center justify-center gap-2 bg-orange-600 text-white px-6 py-3 rounded-2xl font-black shadow-lg shadow-orange-900/20 hover:bg-orange-500 transition-all active:scale-95 text-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    <span>Tambah</span>
                </a>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden mb-20">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="py-6 px-8 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 text-center w-20">No</th>
                        <th class="py-6 px-4 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Preview</th>
                        <th class="py-6 px-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Detail Buku</th>
                        <th class="py-6 px-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 text-center">Rating</th>
                        <th class="py-6 px-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Kategori</th>
                        <th class="py-6 px-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 text-center">Stok</th>
                        <th class="py-6 px-8 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 text-right">Kelola</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($books as $book)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="py-6 px-8 text-center font-bold text-slate-400">{{ $loop->iteration }}</td>

                        {{-- PREVIEW --}}
                        <td class="py-6 px-4">
                            @if($book->cover)
                                <img src="{{ asset('storage/' . $book->cover) }}" class="w-14 h-20 object-cover rounded-xl shadow-md border-2 border-white group-hover:scale-110 transition-transform">
                            @else
                                <div class="w-14 h-20 bg-slate-100 rounded-xl flex items-center justify-center text-[10px] font-bold text-slate-400 uppercase">No Cover</div>
                            @endif
                        </td>

                        {{-- DETAIL --}}
                        <td class="py-6 px-6">
                            <div class="font-black text-slate-800 text-base leading-tight group-hover:text-orange-600 transition-colors">{{ $book->title }}</div>
                            <div class="flex flex-col gap-1.5 mt-1.5">
                                <span class="text-xs font-semibold text-slate-500 flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 bg-slate-300 rounded-full"></span> {{ $book->author }}
                                </span>
                                {{-- INFO POSISI RAK DITAMBAHKAN DI SINI --}}
                                <span class="text-[9px] font-black uppercase tracking-widest text-orange-600 flex items-center gap-1 bg-orange-50 border border-orange-100 px-2 py-1 rounded-md w-max">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3 h-3"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h1.5M20.25 6A2.25 2.25 0 0018 3.75h-1.5M3.75 18A2.25 2.25 0 006 20.25h1.5M20.25 18A2.25 2.25 0 0118 20.25h-1.5M8.25 9h7.5M8.25 15h7.5" /></svg>
                                    Posisi: {{ $book->rack ?? 'Belum Diatur' }}
                                </span>
                            </div>
                        </td>

                        {{-- DATA RATING --}}
                        <td class="py-6 px-6 text-center">
                            <div class="flex flex-col items-center">
                                <span class="font-black text-orange-600 text-sm flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5"><path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" /></svg>
                                    {{ $book->averageRating() }}
                                </span>
                                <span class="text-[9px] font-bold text-slate-400 uppercase tracking-tighter">({{ $book->reviews->count() }} Ulasan)</span>
                            </div>
                        </td>

                        {{-- KATEGORI --}}
                        <td class="py-6 px-6">
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-indigo-50 text-indigo-600 text-[10px] font-black uppercase tracking-widest border border-indigo-100">
                                {{ $book->category->name ?? 'Tanpa Kategori' }}
                            </span>
                        </td>

                        {{-- STOK --}}
                        <td class="py-6 px-6 text-center">
                            <div class="inline-flex flex-col items-center">
                                <span class="text-lg font-black {{ $book->stock < 1 ? 'text-red-500' : 'text-slate-800' }}">{{ $book->stock }}</span>
                                <span class="text-[9px] font-black uppercase tracking-tighter {{ $book->stock < 1 ? 'text-red-300' : 'text-slate-400' }}">Unit</span>
                            </div>
                        </td>

                        {{-- KELOLA --}}
                        <td class="py-6 px-8">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.books.edit', $book->id) }}" class="p-2.5 bg-white border border-slate-200 text-slate-400 hover:text-orange-600 hover:border-orange-200 hover:bg-orange-50 rounded-xl transition-all shadow-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                                </a>

                                <button type="button" onclick="handleDelete({{ $book->id }})" class="p-2.5 bg-white border border-slate-200 text-slate-400 hover:text-red-600 hover:border-red-200 hover:bg-red-50 rounded-xl transition-all shadow-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                                </button>

                                <form id="delete-form-{{ $book->id }}" action="{{ route('admin.books.destroy', $book->id) }}" method="POST" class="hidden">
                                    @csrf @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-20 text-center text-slate-400 font-bold uppercase tracking-widest text-xs">
                            @if(request('search'))
                                Tidak ada buku yang cocok dengan kata kunci "{{ request('search') }}"
                            @else
                                Belum ada data koleksi buku
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
           </table>
        </div>

        {{-- KODE PAGINATION --}}
        @if($books instanceof \Illuminate\Pagination\LengthAwarePaginator && $books->hasPages())
            <div class="p-6 border-t border-slate-100">
                {{ $books->links() }}
            </div>
        @endif

    </div> 
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function handleDelete(id) {
            Swal.fire({
                title: 'Hapus Koleksi?',
                text: "Buku ini akan dihapus permanen dari sistem.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ea580c',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: { popup: 'rounded-[2rem]', confirmButton: 'rounded-xl font-bold px-6 py-3' }
            }).then((result) => { if (result.isConfirmed) { document.getElementById('delete-form-' + id).submit(); } })
        }
    </script>
@endsection