<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Petugas;
use Illuminate\Support\Facades\Hash;

class PetugasAuthController extends Controller
{
    public function login(Request $request)
    {
        
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $petugas = Petugas::where('username', $request->username)->first();

        if ($petugas && Hash::check($request->password, $petugas->password)) {
            session([
                'petugas_logged_in' => true,
                'petugas_name' => $petugas->name
            ]);
            dd($petugas, session()->all());

            return redirect('/petugas/dashboard')->with('success', 'Berhasil login!');
        }

        return back()->withErrors(['msg' => 'Username atau password salah!'])->withInput();
    }
}
