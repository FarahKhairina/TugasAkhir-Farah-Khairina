<?php

namespace App\Http\Controllers\Utama;

use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;

class ProfilController extends Controller
{
    /**
     * Menampilkan form edit profil
     */
    public function edit()
    {
        $user = Auth::user()->load('pelanggan');
        return view('tokoonline.updateprofil', compact('user'));
    }

    /**
     * Memperbarui data profil pengguna
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        
        // Validasi data input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:pria,wanita,lainnya',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'alamat_alternatif' => 'nullable|string',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'provinsi' => 'nullable|string|max:100',
            'kota' => 'nullable|string|max:100',
            'kecamatan' => 'nullable|string|max:100',
            'kode_pos' => 'nullable|string|max:10',
        ]);

        // Gunakan transaction untuk memastikan konsistensi data
        DB::transaction(function () use ($user, $validated, $request) {
            // Update data dasar user
            $user->update(['name' => $validated['name']]);
            
            // Siapkan data pelanggan
            $pelangganData = [
                'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
                'telepon' => $validated['telepon'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
                'alamat_alternatif' => $validated['alamat_alternatif'] ?? null,
                'provinsi' => $validated['provinsi'] ?? null,
                'kota' => $validated['kota'] ?? null,
                'kecamatan' => $validated['kecamatan'] ?? null,
                'kode_pos' => $validated['kode_pos'] ?? null,
            ];
            
            // Handle upload foto profil jika ada
            if ($request->hasFile('foto_profil')) {
                $this->handlePhotoUpload($user, $request->file('foto_profil'));
                $pelangganData['foto_profil'] = $this->storePhoto($request->file('foto_profil'));
            }
            
            // Update atau buat data pelanggan
            if ($user->pelanggan) {
                $user->pelanggan()->update($pelangganData);
            } else {
                $user->pelanggan()->create($pelangganData);
            }
        });

        return redirect()->route('profile.edit')
               ->with('success', 'Profil berhasil diperbarui!');
    }
    
    /**
     * Menghandle upload foto profil (hapus yang lama jika ada)
     */
    protected function handlePhotoUpload($user, $photoFile)
    {
        if ($user->pelanggan && $user->pelanggan->foto_profil) {
            Storage::disk('public')->delete($user->pelanggan->foto_profil);
        }
    }
    
    /**
     * Menyimpan foto profil ke storage
     */
    protected function storePhoto($photoFile)
    {
        return $photoFile->store('profile-photos', 'public');
    }
}