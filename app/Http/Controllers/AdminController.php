<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $admins = Admin::all();
        return view('home.admin.index', compact('admins'));
    }

    public function create()
    {
        return view('home.admin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|max:45',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|min:6',
        ]);

        Admin::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => bcrypt($request->password), // ✔ FIX: pakai bcrypt
        ]);

        return redirect()->route('admin.index')
            ->with('success', 'Data berhasil ditambah');
    }

    public function edit($id)
    {
        $admin = Admin::findOrFail($id);
        return view('home.admin.edit', compact('admin'));
    }

    public function update(Request $request, $id)
    {
        $admin = Admin::findOrFail($id);

        $request->validate([
            'username' => 'required|max:45',
            'email' => 'required|email|unique:admins,email,' . $id . ',id',
            'password' => 'nullable|min:6',
        ]);

        $data = [
            'username' => $request->username,
            'email' => $request->email,
        ];

        // ✔ FIX: password di-hash kalau diisi
        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        $admin->update($data);

        return redirect()->route('admin.index')
            ->with('success', 'Data berhasil diubah');
    }

    public function destroy($id)
    {
        $admin = Admin::findOrFail($id);
        $admin->delete();

        return redirect()->route('admin.index')
            ->with('success', 'Data berhasil dihapus');
    }
}