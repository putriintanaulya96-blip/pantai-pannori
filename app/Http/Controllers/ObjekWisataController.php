<?php

namespace App\Http\Controllers;

use App\Http\Requests\ObjekWisataRequest;
use App\Models\ObjekWisata;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ObjekWisataController extends Controller
{
    /** Profil objek wisata dan galeri foto ditampilkan dalam satu halaman. */
    public function index(): View
    {
        $wisata = ObjekWisata::utama();
        $galeri = $wisata->galeri()->latest()->get();

        return view('wisata.index', compact('wisata', 'galeri'));
    }

    public function update(ObjekWisataRequest $request, ObjekWisata $wisata): RedirectResponse
    {
        $wisata->update($request->validated());

        return redirect()->route('wisata.index')->with('sukses', 'Profil wisata berhasil disimpan.');
    }
}
