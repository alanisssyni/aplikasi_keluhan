<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function showLogin()
{
    if (Session::has('user')) {
        return redirect()->route('dashboard.index');
    }

    return view('login');
}
    public function actionLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $admin = DB::table('admins')
            ->where('username', $request->username)
            ->first();

        if ($admin && Hash::check($request->password, $admin->password)) {

            // 🔥 SIMPAN SESSION DENGAN CARA YANG KONSISTEN
            session([
                'user' => $admin,
                'role' => 'admin'
            ]);

            return redirect()->route('dashboard.index')
                ->with('success', 'Login berhasil');
        }

        return back()->with('error', 'Username atau password salah');
    }

    public function actionLogout()
    {
        // 🔥 hapus session
        session()->flush();

        return redirect()->route('login')
            ->withHeaders([
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => '0',
            ]);
    }
}