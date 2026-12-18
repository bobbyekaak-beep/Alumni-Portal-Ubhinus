<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('pengguna.index', ['users' => User::orderBy('name')->get()]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(User::ROLES)],
        ]);

        // mencegah admin menurunkan role dirinya sendiri sampai tidak ada admin lagi
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Role akun Anda sendiri tidak dapat diubah.');
        }

        $user->update($data);

        return back()->with('success', 'Role '.$user->name.' diubah menjadi '.$data['role'].'.');
    }
}
