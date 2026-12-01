<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users', ['users' => User::orderBy('name')->get()]);
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|max:100', 'email' => 'required|email|unique:users',
            'password' => 'required|min:8', 'role' => 'required|in:super_admin,receptionist',
        ]);
        User::create($d);
        return back()->with('ok', 'Pengguna ditambahkan.');
    }

    public function destroy(Request $r, User $user)
    {
        abort_if($user->id === $r->user()->id, 422, 'Tidak bisa menghapus akun sendiri.');
        $user->delete();
        return back()->with('ok', 'Pengguna dihapus.');
    }
}
