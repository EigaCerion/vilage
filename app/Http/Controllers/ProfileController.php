<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        $profile = Profile::first(); // ambil profil desa (1 record saja)
        return view('pages.profil', compact('profile'));
    }

    /**
     * Halaman edit profil desa (dashboard admin)
     */
    public function edit()
    {
        $profile = Profile::firstOrFail();
        return view('admin.profil-desa.edit', compact('profile'));
    }

    /**
     * Update data profil desa
     */

    public function update(Request $request)
    {
        $profile = Profile::firstOrFail();
        $request->validate([
            'nama_desa'   => 'required|string|max:255',
            'sejarah'     => 'nullable|string',
            'visi'        => 'nullable|string',
            'misi'        => 'nullable|string',
            'geografis'   => 'nullable|string',
            'demografi'   => 'nullable|string',
            'alamat'      => 'nullable|string',
            'telepon'     => 'nullable|string',
            'email'       => 'nullable|email',
            'logo'        => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048',
            'map_embed'   => 'nullable|string', // peta iframe
        ]);


        // hapus logo lama jika ada
        if ($profile->logo && Storage::disk('public')->exists($profile->logo)) {
            Storage::disk('public')->delete($profile->logo);
        }

        // simpan logo baru
        $path = $request->file('logo')->storeAs(
            'logos', // folder
            'logo.' . $request->file('logo')->getClientOriginalExtension(), // nama file tetap logo.png
            'public' // disk
        );
        $validated['logo'] = $path;

        // update data profil
        $profile->update($validated);
        return redirect()
            ->route('profil-desa.edit')
            ->with('success', 'Profil desa berhasil diperbarui');
    }
}
