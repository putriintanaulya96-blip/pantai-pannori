<?php

namespace App\Http\Controllers;

use App\Models\GaleriWisata;
use App\Models\ObjekWisata;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriWisataController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'judul_foto' => ['required', 'string', 'max:100'],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'foto.required' => 'File foto wajib dipilih.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $path = $request->file('foto')->store('galeri', 'public');

        GaleriWisata::create([
            'objek_wisata_id' => ObjekWisata::utama()->id,
            'judul_foto' => $data['judul_foto'],
            'file_foto' => $path,
        ]);

        return redirect()->route('wisata.index')->with('sukses', 'Foto galeri berhasil ditambahkan.');
    }

    public function destroy(GaleriWisata $galeri): RedirectResponse
    {
        Storage::disk('public')->delete($galeri->file_foto);
        $galeri->delete();

        return redirect()->route('wisata.index')->with('sukses', 'Foto galeri berhasil dihapus.');
    }
}
