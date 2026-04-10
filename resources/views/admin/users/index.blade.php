@extends('layouts.admin')

@section('content')

    <div class="mb-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight italic">Manajemen <span class="text-orange-600">Anggota</span></h1>
            <p class="text-slate-500 text-sm font-medium mt-1">Total terdapat {{ $users instanceof \Illuminate\Pagination\LengthAwarePaginator ? $users->total() : $users->count() }} siswa yang terdaftar di sistem.</p>
        </div>

        <div class="flex flex-col md:flex-row items-center gap-4 w-full lg:w-auto">
            {{-- SEARCH BAR ANGGOTA --}}
            <form action="{{ route('admin.users.index') }}" method="GET" class="w-full md:w-80">
                <div class="relative group">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari nama atau email siswa..."
                           class="w-full pl-12 pr-5 py-3 bg-white border border-slate-200 rounded-2xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all font-semibold text-slate-700 shadow-sm outline-none placeholder-slate-400">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-orange-500 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                </div>
            </form>

            <div class="flex items-center gap-3 px-5 py-3 bg-white rounded-2xl shadow-sm border border-slate-100 w-full md:w-auto justify-center">
                <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></div>
                <span class="text-xs font-black uppercase tracking-widest text-slate-600">Siswa Aktif</span>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden mb-20">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="py-6 px-8 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 text-center w-20">No</th>
                        <th class="py-6 px-4 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Profil Siswa</th>
                        <th class="py-6 px-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 text-center">Status</th>
                        <th class="py-6 px-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Tanggal Gabung</th>
                        <th class="py-6 px-8 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 text-right">Kelola</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($users as $user)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="py-6 px-8 text-center font-bold text-slate-400">{{ $loop->iteration }}</td>

                        <td class="py-6 px-4">
                            <div class="flex items-center gap-4">
                                <div class="relative">
                                    @if($user->photo)
                                        <img src="{{ asset('storage/' . $user->photo) }}" class="w-12 h-12 rounded-2xl object-cover border-2 border-white shadow-md group-hover:scale-110 transition-transform">
                                    @else
                                        <div class="w-12 h-12 rounded-2xl bg-orange-100 text-orange-600 flex items-center justify-center font-black text-sm border border-orange-200 shadow-sm uppercase">
                                            {{ substr($user->name, 0, 2) }}
                                        </div>
                                    @endif
                                    <div class="absolute -bottom-1 -right-1 w-3 h-3 bg-emerald-500 rounded-full border-2 border-white shadow-sm"></div>
                                </div>

                                <div>
                                    <div class="font-black text-slate-800 leading-tight">{{ $user->name }}</div>
                                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">{{ $user->email }}</div>
                                    {{-- KELAS SISWA DITAMPILKAN DI SINI --}}
                                    <div class="text-[10px] font-black text-orange-500 uppercase tracking-widest mt-1">{{ $user->class ?? 'Belum Diatur' }}</div>
                                </div>
                            </div>
                        </td>

                        <td class="py-6 px-6 text-center">
                            <span class="inline-flex items-center px-3 py-1 rounded-lg bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-widest border border-emerald-100">
                                Aktif
                            </span>
                        </td>

                        <td class="py-6 px-6">
                            <div class="text-xs font-bold text-slate-600">
                                {{ $user->created_at->format('d M Y') }}
                            </div>
                            <div class="text-[10px] text-slate-400 font-medium">Jam: {{ $user->created_at->format('H:i') }}</div>
                        </td>

                        <td class="py-6 px-8 text-right">
                            <div class="flex items-center justify-end gap-2">
                                {{-- TOMBOL EDIT KELAS --}}
                                <button type="button" onclick="openEditClassModal({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ $user->class }}')" class="inline-flex items-center gap-2 p-2.5 bg-white border border-slate-200 text-slate-400 hover:text-orange-600 hover:border-orange-200 hover:bg-orange-50 rounded-xl transition-all shadow-sm active:scale-95 group/btn">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 group-hover/btn:rotate-12 transition-transform">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.89 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.89l12.683-12.683z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 7.125L16.862 4.487" />
                                    </svg>
                                </button>

                                {{-- TOMBOL HAPUS --}}
                                <button type="button" onclick="handleDeleteUser({{ $user->id }}, '{{ addslashes($user->name) }}')" class="inline-flex items-center gap-2 p-2.5 bg-white border border-slate-200 text-slate-400 hover:text-red-600 hover:border-red-200 hover:bg-red-50 rounded-xl transition-all shadow-sm active:scale-95 group/btn">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 group-hover/btn:rotate-12 transition-transform">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                    </svg>
                                </button>
                                <form id="delete-user-form-{{ $user->id }}" action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-20 text-center">
                            <div class="flex flex-col items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" class="w-16 h-16 mb-4 opacity-20 text-slate-900">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-3.833-6.247 4.125 4.125 0 0 0-3.833 6.247ZM15 19.128a9.38 9.38 0 0 1-2.625.372 9.337 9.337 0 0 1-4.121-.952 4.125 4.125 0 0 1 3.833-6.247 4.125 4.125 0 0 1 3.833 6.247ZM15 19.128v.003c0 .545-.455.997-1 1h-4c-.545 0-1-.455-1-1v-.003M7.5 14.25a4.125 4.125 0 1 0 0-8.25 4.125 4.125 0 0 0 0 8.25ZM16.5 14.25a4.125 4.125 0 1 0 0-8.25 4.125 4.125 0 0 0 0 8.25Z" />
                                </svg>
                                <p class="text-slate-400 font-black uppercase tracking-widest text-xs">
                                    @if(request('search'))
                                        Tidak ada siswa yang cocok dengan "{{ request('search') }}"
                                    @else
                                        Belum ada siswa yang bergabung
                                    @endif
                                </p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
           </table>
        </div>

        {{-- KODE PAGINATION ANGGOTA --}}
        @if($users instanceof \Illuminate\Pagination\LengthAwarePaginator && $users->hasPages())
            <div class="p-6 border-t border-slate-100">
                {{ $users->links() }}
            </div>
        @endif
    </div> 

    {{-- MODAL EDIT KELAS (BARU) --}}
    <div id="editClassModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeEditClassModal()"></div>
        <div class="relative w-full max-w-md bg-white rounded-[2.5rem] p-8 shadow-2xl z-10 border border-slate-100">
            <h3 class="text-2xl font-black text-slate-800 mb-1">Edit Kelas Siswa</h3>
            <p id="editModalStudentName" class="text-xs text-orange-600 mb-6 font-bold uppercase tracking-widest"></p>

            <form id="editClassForm" method="POST" action="">
                @csrf
                @method('PUT')
                
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 ml-1">Pilih Kelas Baru</label>
                    <div class="relative group">
                        <select name="class" id="editClassSelect" required
                                class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:bg-white focus:ring-4 focus:ring-orange-600/10 focus:border-orange-500 transition-all font-semibold text-slate-700 outline-none appearance-none cursor-pointer text-sm shadow-sm">
                            <option value="" disabled>Pilih Tingkat & Jurusan...</option>
                            
                            <optgroup label="--- KELAS X ---">
                                <option value="X RPL">X RPL (Rekayasa Perangkat Lunak)</option>
                                <option value="X TKJ">X TKJ (Teknik Komputer & Jaringan)</option>
                                <option value="X BDP">X BDP (Bisnis Daring & Pemasaran)</option>
                                <option value="X OTKP">X OTKP (Otomatisasi & Tata Kelola)</option>
                                <option value="X AKL">X AKL (Akuntansi & Keuangan)</option>
                                <option value="X Tata Busana">X Tata Busana</option>
                            </optgroup>
                            <optgroup label="--- KELAS XI ---">
                                <option value="XI RPL">XI RPL (Rekayasa Perangkat Lunak)</option>
                                <option value="XI TKJ">XI TKJ (Teknik Komputer & Jaringan)</option>
                                <option value="XI BDP">XI BDP (Bisnis Daring & Pemasaran)</option>
                                <option value="XI OTKP">XI OTKP (Otomatisasi & Tata Kelola)</option>
                                <option value="XI AKL">XI AKL (Akuntansi & Keuangan)</option>
                                <option value="XI Tata Busana">XI Tata Busana</option>
                            </optgroup>
                            <optgroup label="--- KELAS XII ---">
                                <option value="XII RPL">XII RPL (Rekayasa Perangkat Lunak)</option>
                                <option value="XII TKJ">XII TKJ (Teknik Komputer & Jaringan)</option>
                                <option value="XII BDP">XII BDP (Bisnis Daring & Pemasaran)</option>
                                <option value="XII OTKP">XII OTKP (Otomatisasi & Tata Kelola)</option>
                                <option value="XII AKL">XII AKL (Akuntansi & Keuangan)</option>
                                <option value="XII Tata Busana">XII Tata Busana</option>
                            </optgroup>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-5 pointer-events-none text-slate-400 group-hover:text-orange-500 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>

                <div class="flex gap-3 mt-8">
                    <button type="button" onclick="closeEditClassModal()" class="w-1/3 py-3 bg-slate-100 text-slate-500 rounded-xl font-bold text-xs uppercase tracking-wider hover:bg-slate-200 transition-colors">Batal</button>
                    <button type="submit" class="w-2/3 py-3 bg-orange-600 text-white rounded-xl font-black text-xs uppercase tracking-widest hover:bg-slate-900 transition-colors shadow-lg shadow-orange-500/30">Simpan Kelas</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // SCRIPT EDIT KELAS
        function openEditClassModal(id, name, currentClass) {
            document.getElementById('editModalStudentName').innerText = "Siswa: " + name;
            document.getElementById('editClassForm').action = "/admin/users/" + id + "/class";
            
            // Set value dropdown jika sudah ada kelasnya
            let select = document.getElementById('editClassSelect');
            if(currentClass && currentClass !== '') {
                select.value = currentClass;
            } else {
                select.value = "";
            }

            document.getElementById('editClassModal').classList.replace('hidden', 'flex');
        }

        function closeEditClassModal() {
            document.getElementById('editClassModal').classList.replace('flex', 'hidden');
        }

        // SCRIPT DELETE USER
        function handleDeleteUser(id, name) {
            Swal.fire({
                title: 'Hapus Anggota?',
                html: `Akun <b>${name}</b> akan dihapus permanen. <br> Seluruh riwayat peminjaman mungkin akan terdampak.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, Hapus Akun!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-[2rem]',
                    confirmButton: 'rounded-xl font-bold px-6 py-3',
                    cancelButton: 'rounded-xl font-bold px-6 py-3'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-user-form-' + id).submit();
                }
            })
        }
    </script>
@endsection