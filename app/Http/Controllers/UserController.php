<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::orderBy('role')->orderBy('name')->get();

        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        return view('users.form', ['akun' => null]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        User::create($request->validated());

        return redirect()->route('users.index')->with('sukses', 'Akun berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('users.form', ['akun' => $user]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        // Kata sandi dikosongkan = tidak diganti.
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('sukses', 'Akun berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')->with('gagal', 'Akun yang sedang dipakai tidak dapat dihapus.');
        }

        if ($user->kunjungan()->exists()) {
            return redirect()->route('users.index')
                ->with('gagal', 'Akun tidak dapat dihapus karena sudah tercatat pada data kunjungan.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('sukses', 'Akun berhasil dihapus.');
    }
}
