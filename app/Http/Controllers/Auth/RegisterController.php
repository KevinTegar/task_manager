<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;


class RegisterController extends Controller
{
    public function show()
    {
        return view('register');
    }

    public function register(Request $request)
    {
    $validated = $request->validate([
        'nama' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|confirmed|min:8',
    ]);

    DB::beginTransaction();
    try {
        
        $user = User::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'client',
            'divisi' => 'client',
        ]);

        DB::commit();
        return redirect()->route('login')->with('success', 'Akun berhasil dibuat.');

    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Registrasi gagal: ' . $e->getMessage());
    }
    }
}
