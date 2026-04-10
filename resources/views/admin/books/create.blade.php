@extends('layouts.admin')

@section('content')

    <div class="mb-10 max-w-5xl mx-auto px-4">
        <a href="{{ route('admin.books.index') }}" class="group inline-flex items-center text-sm font-bold text-slate-500 hover:text-orange-600 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 mr-2 transition-transform group-hover:-translate-x-1">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            Kembali ke Data Buku
        </a>
        <h1 class="text-3xl font-black text-slate-800 tracking-tight mt-4 italic">Tambah <span class="text-orange-600">Buku Baru</span></h1>
        <p class="text-slate-500 text-sm font-medium mt-1">Lengkapi informasi koleksi buku SMKN 2 Purwakarta.</p>

        {{-- ALERT ERROR VALIDASI --}}
    @if ($errors->any())
        <div class="max-w-5xl mx-auto px-4 mb-6 mt-6">
            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-2xl shadow-sm">
                <div class="flex items-center gap-3 mb-2">
                    <span class="text-xl">⚠️</span>
                    <h3 class="text-sm font-black text-red-800 uppercase tracking-widest">Gagal Menyimpan Data!</h3>
                </div>
                <ul class="list-disc list-inside text-xs text-red-600 font-medium ml-8 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden max-w-5xl mx-auto mb-20">
        <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" class="p-8 md:p-12" id="bookForm">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">

                <div class="lg:col-span-2 space-y-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label class="text-xs font-black uppercase tracking-widest text-slate-400 ml-1">Judul Buku</label>
                            <input type="text" name="title" value="{{ old('title') }}" placeholder="Masukkan judul lengkap" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-orange-500 transition-all font-semibold text-slate-700" required>
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-black uppercase tracking-widest text-slate-400 ml-1">Penulis</label>
                            <input type="text" name="author" value="{{ old('author') }}" placeholder="Nama penulis" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-orange-500 transition-all font-semibold text-slate-700" required>
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-black uppercase tracking-widest text-slate-400 ml-1">Penerbit</label>
                            <input type="text" name="publisher" value="{{ old('publisher') }}" placeholder="Nama penerbit" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-orange-500 transition-all font-semibold text-slate-700" required>
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-black uppercase tracking-widest text-slate-400 ml-1">Kategori</label>
                            <div class="relative">
                                <select name="category_id" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-orange-500 transition-all font-bold text-slate-700 appearance-none cursor-pointer" required>
                                    <option value="" disabled selected>-- Pilih Kategori --</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        {{-- TAHUN TERBIT --}}
                        <div class="space-y-2">
                            <label class="text-xs font-black uppercase tracking-widest text-slate-400 ml-1">Tahun Terbit</label>
                            <input type="number" name="year" value="{{ old('year') }}" min="1900" max="{{ date('Y') }}"
                                   class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-orange-500 transition-all font-semibold text-slate-700"
                                   placeholder="Contoh: 2024" required>
                        </div>
                        
                        {{-- POSISI RAK BUKU (BARU) --}}
                        <div class="space-y-2">
                            <label class="text-xs font-black uppercase tracking-widest text-slate-400 ml-1">Posisi Rak</label>
                            <input type="text" name="rack" value="{{ old('rack') }}"
                                   class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-orange-500 transition-all font-semibold text-slate-700"
                                   placeholder="Contoh: Rak 2A / B-01" required>
                        </div>

                        {{-- SINOPSIS BUKU --}}
                        <div class="md:col-span-2 space-y-2">
                            <label class="text-xs font-black uppercase tracking-widest text-slate-400 ml-1">Sinopsis Buku</label>
                            <textarea name="description" rows="6"
                                      class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-orange-500 outline-none text-sm italic shadow-sm"
                                      placeholder="Tuliskan ringkasan cerita buku di sini...">{{ old('description') }}</textarea>
                        </div>
                    </div>

                    <div class="space-y-2 max-w-[200px]">
                        <label class="text-xs font-black uppercase tracking-widest text-slate-400 ml-1">Jumlah Stok</label>
                        <div class="flex items-center bg-slate-50 rounded-2xl px-4">
                            <span class="text-lg">📦</span>
                            <input type="number" name="stock" value="{{ old('stock', 5) }}" min="1" class="w-full bg-transparent border-none py-4 focus:ring-0 font-black text-slate-700 text-xl" required>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <label class="text-xs font-black uppercase tracking-widest text-slate-400 ml-1">Sampul Buku</label>
                    <div class="relative group h-full max-h-[350px] aspect-[3/4] mx-auto lg:mx-0">
                        <div class="w-full h-full rounded-[2rem] bg-slate-50 border-2 border-dashed border-slate-200 flex flex-col items-center justify-center p-6 text-center transition-all group-hover:border-orange-400 group-hover:bg-orange-50/50 relative overflow-hidden">

                            <img id="imagePreview" class="absolute inset-0 w-full h-full object-cover hidden z-10">

                            <div id="uploadPlaceholder" class="relative z-0">
                                <div class="text-4xl mb-4 group-hover:scale-110 transition-transform duration-300">🖼️</div>
                                <p class="text-xs font-bold text-slate-400 group-hover:text-orange-600">Klik untuk upload cover</p>
                            </div>

                            <input type="file" name="cover" id="coverInput" class="absolute inset-0 opacity-0 cursor-pointer z-20" onchange="previewImage(event)" accept="image/*">
                        </div>
                        <p class="text-[10px] text-slate-400 mt-4 text-center font-medium italic">Format: JPG, PNG. Max 2MB.</p>
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row justify-end gap-4 mt-12 pt-10 border-t border-slate-100">
                <button type="button" onclick="resetForm()" class="px-8 py-4 bg-slate-100 text-slate-500 rounded-2xl font-bold text-sm hover:bg-slate-200 transition-all uppercase tracking-widest active:scale-95">
                    Reset Form
                </button>
                <button type="submit" class="px-10 py-4 bg-orange-600 text-white rounded-2xl font-black text-sm uppercase tracking-[0.15em] hover:bg-orange-500 transition-all shadow-xl shadow-orange-900/20 active:scale-95">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>

    <script>
        function previewImage(event) {
            const input = event.target;
            const reader = new FileReader();

            reader.onload = function(){
                const preview = document.getElementById('imagePreview');
                const placeholder = document.getElementById('uploadPlaceholder');

                preview.src = reader.result;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
            };

            if (input.files && input.files[0]) {
                reader.readAsDataURL(input.files[0]);
            }
        }

        function resetForm() {
            // Reset Input Teks
            document.getElementById('bookForm').reset();

            // Reset Preview Gambar
            const preview = document.getElementById('imagePreview');
            const placeholder = document.getElementById('uploadPlaceholder');

            preview.src = "";
            preview.classList.add('hidden');
            placeholder.classList.remove('hidden');
        }
    </script>

@endsection