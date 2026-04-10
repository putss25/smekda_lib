@extends('layouts.admin')

@section('content')
<div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h1 class="text-3xl font-black text-slate-800 tracking-tight italic uppercase">
            Manajemen <span class="text-orange-600">Kategori Buku</span>
        </h1>
        <p class="text-slate-500 text-sm font-medium mt-1">Kelola kategori perpustakaan agar koleksi lebih terorganisir.</p>
    </div>

    {{-- SEARCH BAR --}}
    <form action="{{ route('admin.categories.index') }}" method="GET" class="w-full md:w-auto">
        <div class="relative group">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kategori..."
                   class="w-full md:w-80 pl-12 pr-5 py-4 bg-white border border-slate-100 rounded-2xl shadow-sm focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all font-bold text-slate-700 outline-none">
            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-orange-500 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </span>
        </div>
    </form>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-20">
    {{-- 1. FORM TAMBAH KATEGORI --}}
    <div class="lg:col-span-1">
        <div class="bg-white rounded-[2rem] shadow-xl border border-slate-100 p-8 sticky top-6">
            <h2 class="text-sm font-black text-slate-800 uppercase tracking-widest mb-6 flex items-center gap-2">
                <span class="w-2 h-2 bg-orange-50 rounded-full"></span> Tambah Baru
            </h2>

            <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-6">
                @csrf
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Nama Kategori</label>
                    <input type="text" name="name" placeholder="Misal: Komik, Biografi..."
                           class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-orange-500 transition-all font-bold text-slate-700 outline-none @error('name') ring-2 ring-red-500 @enderror" value="{{ old('name') }}" required>

                    @error('name')
                        <p class="text-red-500 text-[10px] font-bold mt-2 ml-1 uppercase italic">* {!! $message !!}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full py-4 bg-orange-600 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] hover:bg-slate-900 transition-all shadow-xl shadow-orange-900/20 active:scale-95 group">
                    <span class="inline-block group-hover:translate-x-1 transition-transform">Simpan Kategori</span>
                </button>
            </form>
        </div>
    </div>

    {{-- 2. TABEL DAFTAR KATEGORI --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="py-6 px-8 text-[10px] font-black uppercase tracking-widest text-slate-400">Nama Kategori</th>
                            <th class="py-6 px-6 text-[10px] font-black uppercase tracking-widest text-slate-400 text-center">Jumlah Buku</th>
                            <th class="py-6 px-8 text-[10px] font-black uppercase tracking-widest text-slate-400 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($categories as $category)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="py-6 px-8">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-orange-50 rounded-xl flex items-center justify-center text-orange-600 font-black text-xs">
                                        {{ strtoupper(substr($category->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-black text-slate-800 text-base leading-tight">{{ $category->name }}</p>
                                        <p class="text-[10px] text-slate-400 font-bold tracking-widest uppercase mt-1 italic">{{ $category->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-6 px-6 text-center">
                                <span class="bg-slate-100 text-slate-600 px-3 py-1 rounded-lg text-[10px] font-black">
                                    {{ $category->books_count }} BUKU
                                </span>
                            </td>
                            <td class="py-6 px-8 text-right">
                                <div class="flex justify-end gap-2">
                                    <button type="button"
                                            onclick="openEditModal({{ $category->id }}, '{{ $category->name }}')"
                                            class="p-3 text-slate-300 hover:text-orange-500 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>

                                    <button type="button" onclick="handleDeleteCategory({{ $category->id }})" class="p-3 text-slate-300 hover:text-red-500 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>

                                    <form id="delete-category-form-{{ $category->id }}" action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="hidden">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="p-20 text-center">
                                <div class="text-4xl mb-4">🔍</div>
                                <h3 class="text-sm font-black text-slate-400 uppercase tracking-widest italic">Kategori tidak ditemukan</h3>
                                @if(request('search'))
                                    <a href="{{ route('admin.categories.index') }}" class="text-orange-600 text-[10px] font-black uppercase underline mt-2 block">Reset Pencarian</a>
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- [TAMBAHAN] PAGINATION LINKS --}}
            <div class="px-8 py-6 bg-slate-50 border-t border-slate-100 pagination-container">
                {{ $categories->links() }}
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Style tambahan agar pagination rapi
    const paginationStyle = document.createElement('style');
    paginationStyle.innerHTML = `
        .pagination-container nav div:first-child { display: none; }
        .pagination-container nav span, .pagination-container nav a { border-radius: 12px !important; margin: 0 4px; font-weight: 800; font-size: 10px; text-transform: uppercase; }
        .pagination-container .relative.inline-flex.items-center.px-4.py-2 { background-color: #ea580c !important; color: white !important; border: none !important; }
    `;
    document.head.appendChild(paginationStyle);

    @if($errors->has('name'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal Menyimpan',
            text: '{!! $errors->first('name') !!}',
            confirmButtonColor: '#ea580c',
            customClass: { popup: 'rounded-[2rem]', confirmButton: 'rounded-xl font-bold px-6 py-3' }
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Aksi Ditolak',
            text: '{!! session('error') !!}',
            confirmButtonColor: '#ea580c',
            customClass: { popup: 'rounded-[2rem]', confirmButton: 'rounded-xl font-bold px-6 py-3' }
        });
    @endif

    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 2000,
            customClass: { popup: 'rounded-[2rem]' }
        });
    @endif

    function openEditModal(id, name) {
        const modal = document.getElementById('editCategoryModal');
        document.getElementById('edit_category_name').value = name;
        document.getElementById('editCategoryForm').action = `/admin/categories/${id}`;
        modal.classList.replace('hidden', 'flex');
    }

    function closeEditModal() {
        document.getElementById('editCategoryModal').classList.replace('flex', 'hidden');
    }

    function handleDeleteCategory(id) {
        Swal.fire({
            title: 'Hapus Kategori?',
            text: "Pastikan tidak ada buku yang menggunakan kategori ini.",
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
                document.getElementById('delete-category-form-' + id).submit();
            }
        })
    }
</script>

{{-- MODAL EDIT KATEGORI --}}
<div id="editCategoryModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeEditModal()"></div>
    <div class="relative w-full max-w-md bg-white rounded-[2.5rem] shadow-2xl p-10 overflow-hidden transform transition-all">
        <div class="absolute top-0 left-0 w-full h-2 bg-orange-600"></div>
        <h3 class="text-2xl font-black text-slate-800 italic uppercase mb-2">Edit <span class="text-orange-600">Kategori</span></h3>
        <p class="text-slate-500 text-sm font-medium mb-8 italic">Ubah nama kategori yang sudah ada.</p>
        <form id="editCategoryForm" method="POST" class="space-y-6">
            @csrf
            @method('PATCH')
            <div class="space-y-2">
                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Nama Kategori Baru</label>
                <input type="text" name="name" id="edit_category_name"
                       class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-orange-500 transition-all font-bold text-slate-700 outline-none" required>
            </div>
            <div class="flex gap-3 pt-4">
                <button type="button" onclick="closeEditModal()" class="flex-1 py-4 bg-slate-100 text-slate-500 rounded-2xl font-bold text-xs uppercase tracking-widest hover:bg-slate-200 transition-all">Batal</button>
                <button type="submit" class="flex-1 py-4 bg-orange-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-900 shadow-lg shadow-orange-900/20 transition-all">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
