<?php

namespace App\Http\Controllers;

use App\Http\Requests\FasilitasRequest;
use App\Models\Fasilitas;
use App\Models\ObjekWisata;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FasilitasController extends Controller
{
    public function index(Request $request): View
    {
        $fasilitas = Fasilitas::query()
            ->when($request->query('q'), fn ($q, $kata) => $q->where('nama_fasilitas', 'like', "%{$kata}%"))
            ->when($request->query('kondisi'), fn ($q, $kondisi) => $q->where('kondisi', $kondisi))
            ->orderBy('nama_fasilitas')
            ->paginate(10)
            ->withQueryString();

        return view('fasilitas.index', compact('fasilitas'));
    }

    public function create(): View
    {
        return view('fasilitas.form', ['fasilitas' => null]);
    }

    public function store(FasilitasRequest $request): RedirectResponse
    {
        Fasilitas::create($request->validated() + ['objek_wisata_id' => ObjekWisata::utama()->id]);

        return redirect()->route('fasilitas.index')->with('sukses', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Fasilitas $fasilitas): View
    {
        return view('fasilitas.form', compact('fasilitas'));
    }

    public function update(FasilitasRequest $request, Fasilitas $fasilitas): RedirectResponse
    {
        $fasilitas->update($request->validated());

        return redirect()->route('fasilitas.index')->with('sukses', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Fasilitas $fasilitas): RedirectResponse
    {
        $fasilitas->delete();

        return redirect()->route('fasilitas.index')->with('sukses', 'Fasilitas berhasil dihapus.');
    }
}
