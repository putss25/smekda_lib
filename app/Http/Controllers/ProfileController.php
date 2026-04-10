<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * FUNGSI KHUSUS: Pengecekan konfirmasi password hanya untuk Admin.
     * Menggantikan middleware yang sudah dihapus di Laravel 11/12.
     */
    private function requirePasswordForAdmin(Request $request)
    {
        // Cek apakah user sudah login dan usertype-nya admin
        if ($request->user() && $request->user()->usertype === 'admin') {
            $expected = config('auth.password_timeout', 10800); // Default 3 jam
            
            // Cek kapan terakhir kali admin mengonfirmasi password-nya
            if (time() - $request->session()->get('auth.password_confirmed_at', 0) > $expected) {
                // Jika sudah lewat batas waktu, arahkan kembali ke halaman konfirmasi password
                $request->session()->put('url.intended', $request->url());
                return redirect()->route('password.confirm');
            }
        }
        
        return false; // Jika lolos pengecekan atau user biasa, kembalikan false
    }

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request)
    {
        // Jalankan pengecekan password admin
        if ($redirect = $this->requirePasswordForAdmin($request)) {
            return $redirect;
        }

        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request)
    {
        // Jalankan pengecekan password admin
        if ($redirect = $this->requirePasswordForAdmin($request)) {
            return $redirect;
        }

        $user = $request->user();
        $data = $request->validated();

        // LOGIKA UPLOAD FOTO
        if ($request->hasFile('photo')) {
            // Hapus foto lama agar storage server tidak penuh
            if ($user->photo) {
                Storage::disk('public')->delete($user->photo);
            }
            
            // Simpan foto baru ke folder 'photos' di storage public
            $path = $request->file('photo')->store('photos', 'public');
            
            // Masukkan lokasi path ke dalam array data yang akan di-update
            $data['photo'] = $path;
        }

        // Update data user (termasuk foto jika ada pergantian)
        $user->fill($data);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }
    
    /**
     * Delete the user's account.
     */
    public function destroy(Request $request)
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}