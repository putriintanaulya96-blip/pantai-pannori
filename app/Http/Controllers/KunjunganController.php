<?php

namespace App\Http\Controllers;

use App\Http\Requests\KunjunganRequest;
use App\Models\JenisTiket;
use App\Models\Kunjungan;
use App\Models\ObjekWisata;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KunjunganController extends Controller
{
    public function __construct(private RetribusiController $retribusi)
    {
    }

    public function index(Request $request): View
    {
        $kunjungan = Kunjungan::with('user')
            ->when($request->query('q'), fn ($q, $kata) => $q->where('asal_daerah', 'like', "%{$kata}%"))
            ->when($request->query('tanggal'), fn ($q, $tanggal) => $q->whereDate('tanggal_kunjungan', $tanggal))
            ->orderByDesc('tanggal_kunjungan')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('kunjungan.index', compact('kunjungan'));
    }

    public function create(): View
    {
        return view('kunjungan.form', [
            'kunjungan' => null,
            'jenisTiket' => JenisTiket::orderBy('nama_tiket')->get(),
            'riwayat' => $this->riwayat(),
        ]);
    }

    public function store(KunjunganRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $data = $request->validated();

            $kunjungan = Kunjungan::create([
                'objek_wisata_id' => ObjekWisata::utama()->id,
                'user_id' => $request->user()->id,
                'tanggal_kunjungan' => $data['tanggal_kunjungan'],
                'jumlah_pengunjung' => $data['jumlah_pengunjung'],
                'asal_daerah' => $data['asal_daerah'],
                'total_retribusi' => 0,
            ]);

            $this->retribusi->simpan($kunjungan, $data['tiket']);
        });

        return redirect()->route('kunjungan.index')->with('sukses', 'Data kunjungan dan retribusi berhasil disimpan.');
    }

    public function show(Kunjungan $kunjungan): View
    {
        $kunjungan->load(['user', 'retribusi.jenisTiket']);

        return view('kunjungan.show', compact('kunjungan'));
    }

    public function edit(Kunjungan $kunjungan): View
    {
        $kunjungan->load('retribusi');

        return view('kunjungan.form', [
            'kunjungan' => $kunjungan,
            'jenisTiket' => JenisTiket::orderBy('nama_tiket')->get(),
            'riwayat' => $this->riwayat(),
        ]);
    }

    public function update(KunjunganRequest $request, Kunjungan $kunjungan): RedirectResponse
    {
        DB::transaction(function () use ($request, $kunjungan) {
            $data = $request->validated();

            $kunjungan->update([
                'tanggal_kunjungan' => $data['tanggal_kunjungan'],
                'jumlah_pengunjung' => $data['jumlah_pengunjung'],
                'asal_daerah' => $data['asal_daerah'],
            ]);

            $this->retribusi->simpan($kunjungan, $data['tiket']);
        });

        return redirect()->route('kunjungan.index')->with('sukses', 'Data kunjungan berhasil diperbarui.');
    }

    /** Hanya Admin (dibatasi di routes/web.php). Baris retribusi ikut terhapus (cascade). */
    public function destroy(Kunjungan $kunjungan): RedirectResponse
    {
        $kunjungan->delete();

        return redirect()->route('kunjungan.index')->with('sukses', 'Data kunjungan berhasil dihapus.');
    }

    private function riwayat()
    {
        return Kunjungan::orderByDesc('tanggal_kunjungan')->orderByDesc('id')->limit(6)->get();
    }
}
