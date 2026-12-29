<?php

namespace App\Http\Controllers;

use App\Models\JenisTiket;
use App\Models\ObjekWisata;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        // Satu halaman untuk semua: info wisata untuk wisatawan + form login untuk pengelola.
        $wisata = ObjekWisata::utama();
        $galeri = collect(); // galeri foto tidak ditampilkan di halaman publik
        $fasilitas = $wisata->fasilitas()->where('kondisi', '!=', 'rusak berat')->orderBy('nama_fasilitas')->get();
        $tiket = JenisTiket::orderBy('nama_tiket')->get();

        return view('auth.login', compact('wisata', 'galeri', 'fasilitas', 'tiket'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'peran' => ['required', 'in:admin,petugas'],
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'peran.required' => 'Pilih akses peran terlebih dahulu.',
            'peran.in' => 'Peran yang dipilih tidak valid.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (! Auth::attempt(['email' => $data['email'], 'password' => $data['password']], $request->boolean('ingat'))) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi salah.'])
                ->onlyInput('email', 'peran');
        }

        if (Auth::user()->role !== $data['peran']) {
            Auth::logout();

            return back()
                ->withErrors(['peran' => 'Akun ini tidak terdaftar sebagai peran yang dipilih.'])
                ->onlyInput('email', 'peran');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('beranda'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}