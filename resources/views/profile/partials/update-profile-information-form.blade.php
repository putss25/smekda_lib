<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            Informasi Profil
        </h2>
        <p class="mt-1 text-sm text-gray-600">
            Perbarui informasi profil, foto, dan alamat email akun Anda.
        </p>
    </header>

    {{-- Form tersembunyi untuk verifikasi email --}}
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    {{-- SATU Form Utama untuk semua data profil --}}
    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        {{-- 1. Input Foto Profil --}}
        <div>
            <x-input-label for="photo" value="Foto Profil" />
            <div class="flex items-center gap-4 mt-2">
                @if($user->photo)
                    <img src="{{ asset('storage/' . $user->photo) }}" class="w-20 h-20 rounded-full object-cover border-2 border-orange-500 shadow-md">
                @else
                    <div class="w-20 h-20 rounded-full bg-gray-200 flex items-center justify-center text-3xl shadow-inner text-gray-400">👤</div>
                @endif
                
                <input type="file" name="photo" id="photo" class="text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100 transition">
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('photo')" />
        </div>

        {{-- 2. Input Nama --}}
        <div>
            <x-input-label for="name" value="Nama Lengkap" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full rounded-lg" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        {{-- 3. Input Email --}}
        <div>
            <x-input-label for="email" value="Alamat Email" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full rounded-lg" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2">
                    <p class="text-sm text-gray-800">
                        Alamat email Anda belum diverifikasi.
                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 focus:outline-none">
                            Klik di sini untuk mengirim ulang email verifikasi.
                        </button>
                    </p>
                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            Tautan verifikasi baru telah dikirim.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        {{-- 4. Tombol Simpan --}}
        <div class="flex items-center gap-4">
            <button type="submit" class="bg-gray-900 text-white px-8 py-2.5 rounded-lg font-bold hover:bg-orange-600 hover:shadow-lg transform hover:-translate-y-0.5 transition-all">
                Simpan Perubahan
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)" class="text-sm text-green-600 font-bold flex items-center gap-1">
                    <span class="text-lg">✅</span> Berhasil disimpan.
                </p>
            @endif
        </div>
    </form>
</section>