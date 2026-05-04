<?php 

namespace App\Http\Controllers;

use App\Models\Peserta;
use Illuminate\Http\Request;

class PesertaController extends Controller
{
    public function index(Request $request)
    {
        $query = Peserta::query();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_peserta', 'like', '%' . $request->search . '%')
                  ->orWhere('nik', 'like', '%' . $request->search . '%');
            });
        }

        $pesertas = $query->paginate(10)->withQueryString();

        return view('home.peserta.index', compact('pesertas'));
    }

    public function create()
    {
        return view('home.peserta.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik' => ['required', 'digits:16', 'unique:pesertas,nik'],
            'nama_peserta' => ['required', 'max:100'],
            'alamat' => ['required'],
            'no_telp' => ['required', 'max:15', 'unique:pesertas,no_telp'],
            'email' => ['nullable', 'email', 'unique:pesertas,email'],
            'no_bpjs' => ['required','digits:13','unique:pesertas,no_bpjs'],
            'kelas_bpjs' => ['required', 'in:1,2,3'], // 🔥 tambah
            'status' => ['required', 'in:0,1'],
        ]);

        Peserta::create($request->all());

        return redirect()->route('peserta.index')
            ->with('success', 'Data peserta berhasil ditambah');
    }

    public function edit($id)
    {
        $peserta = Peserta::findOrFail($id);
        return view('home.peserta.edit', compact('peserta'));
    }

    public function update(Request $request, $id)
    {
        $peserta = Peserta::findOrFail($id);

        $request->validate([
            'nik' => ['required', 'digits:16', 'unique:pesertas,nik,' . $id],
            'nama_peserta' => ['required', 'max:100'],
            'alamat' => ['required'],
            'no_telp' => ['required', 'max:15', 'unique:pesertas,no_telp,' . $id],
            'email' => ['nullable', 'email', 'unique:pesertas,email,' . $id],
            'no_bpjs' => ['required', 'unique:pesertas,no_bpjs,' . $id], // 🔥 tambah
            'kelas_bpjs' => ['required', 'in:1,2,3'], // 🔥 tambah
            'status' => ['required', 'in:0,1'],
        ]);

        $peserta->update($request->all());

        return redirect()->route('peserta.index')
            ->with('success', 'Data peserta berhasil diubah');
    }

    public function destroy($id)
    {
        $peserta = Peserta::findOrFail($id);
        $peserta->delete();

        return redirect()->route('peserta.index')
            ->with('success', 'Data peserta berhasil dihapus');
    }

    public function riwayatKeluhan($id)
    {
        $peserta = Peserta::with('keluhan')->findOrFail($id);

        return view('home.peserta.riwayat', compact('peserta'));
    }
}