<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        return view('laporan.index', $this->susun($request));
    }

    /**
     * Cetak PDF memakai barryvdh/laravel-dompdf bila paket terpasang.
     * Jika belum terpasang, halaman laporan siap cetak dibuka dan dialog cetak browser
     * muncul otomatis (pilih "Simpan sebagai PDF").
     */
    public function cetak(Request $request)
    {
        $data = $this->susun($request);

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            return \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.pdf', $data)
                ->setPaper('a4')
                ->download('laporan-kunjungan-'.$data['berkas'].'.pdf');
        }

        return view('laporan.pdf', $data + ['otomatisCetak' => true]);
    }

    private function susun(Request $request): array
    {
        $request->validate([
            'periode' => ['nullable', 'in:harian,bulanan,tahunan'],
            'tanggal' => ['nullable', 'date'],
            'bulan' => ['nullable', 'date_format:Y-m'],
            'tahun' => ['nullable', 'integer', 'between:2000,2100'],
        ]);

        $periode = $request->input('periode') ?: 'bulanan';
        $tanggal = $request->input('tanggal') ?: now()->toDateString();
        $bulan = $request->input('bulan') ?: now()->format('Y-m');
        $tahun = (int) ($request->input('tahun') ?: now()->year);

        if ($periode === 'harian') {
            $mulai = Carbon::parse($tanggal)->startOfDay();
            $selesai = $mulai->copy()->endOfDay();
            $judul = 'harian: '.$mulai->translatedFormat('j F Y');
            $berkas = $mulai->format('Y-m-d');
        } elseif ($periode === 'tahunan') {
            $mulai = Carbon::create($tahun, 1, 1)->startOfDay();
            $selesai = $mulai->copy()->endOfYear();
            $judul = 'tahunan: '.$tahun;
            $berkas = (string) $tahun;
        } else {
            $mulai = Carbon::parse($bulan.'-01')->startOfDay();
            $selesai = $mulai->copy()->endOfMonth();
            $judul = 'bulanan: '.$mulai->translatedFormat('F Y');
            $berkas = $mulai->format('Y-m');
        }

        // Laporan tidak punya tabel sendiri: dibaca dari tabel kunjungan (total_retribusi dari tabel retribusi).
        $data = Kunjungan::with('user')
            ->whereBetween('tanggal_kunjungan', [$mulai->toDateString(), $selesai->toDateString()])
            ->orderBy('tanggal_kunjungan')
            ->orderBy('id')
            ->get();

        return [
            'periode' => $periode,
            'tanggal' => $tanggal,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'judul' => $judul,
            'berkas' => $berkas,
            'data' => $data,
            'totalPengunjung' => (int) $data->sum('jumlah_pengunjung'),
            'totalRetribusi' => (float) $data->sum('total_retribusi'),
        ];
    }
}
