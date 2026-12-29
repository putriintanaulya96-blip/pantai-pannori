<?php

namespace App\Http\Controllers;

use App\Http\Requests\JenisTiketRequest;
use App\Models\JenisTiket;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class JenisTiketController extends Controller
{
    /** Admin dan Petugas dapat melihat daftar tarif; perubahan hanya oleh Admin (lihat routes/web.php). */
    public function index(): View
    {
        $tiket = JenisTiket::orderBy('nama_tiket')->get();

        return view('jenis-tiket.index', compact('tiket'));
    }

    public function create(): View
    {
        return view('jenis-tiket.form', ['tiket' => null]);
    }

    public function store(JenisTiketRequest $request): RedirectResponse
    {
        JenisTiket::create($request->validated());

        return redirect()->route('jenis-tiket.index')->with('sukses', 'Jenis tiket berhasil ditambahkan.');
    }

    public function edit(JenisTiket $jenisTiket): View
    {
        return view('jenis-tiket.form', ['tiket' => $jenisTiket]);
    }

    public function update(JenisTiketRequest $request, JenisTiket $jenisTiket): RedirectResponse
    {
        $jenisTiket->update($request->validated());

        return redirect()->route('jenis-tiket.index')->with('sukses', 'Jenis tiket berhasil diperbarui.');
    }

    public function destroy(JenisTiket $jenisTiket): RedirectResponse
    {
        // Foreign key retribusi -> jenis_tiket memakai restrict, jadi dicek dulu agar pesannya jelas.
        if ($jenisTiket->retribusi()->exists()) {
            return redirect()->route('jenis-tiket.index')
                ->with('gagal', 'Jenis tiket tidak dapat dihapus karena sudah dipakai pada data retribusi.');
        }

        $jenisTiket->delete();

        return redirect()->route('jenis-tiket.index')->with('sukses', 'Jenis tiket berhasil dihapus.');
    }
}
