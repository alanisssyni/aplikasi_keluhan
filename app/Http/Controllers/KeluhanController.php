<?php

namespace App\Http\Controllers;

use App\Models\Keluhan;
use App\Models\Peserta;
use Illuminate\Http\Request;

class KeluhanController extends Controller
{
    public function index(Request $request)
    {
        $query = Keluhan::with('peserta');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('jenis_keluhan', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi_keluhan', 'like', '%' . $search . '%')
                  ->orWhereHas('peserta', function ($p) use ($search) {
                      $p->where('nama_peserta', 'like', '%' . $search . '%');
                  });
            });
        }

        $keluhans = $query->orderBy('tanggal_keluhan', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('home.keluhan.index', compact('keluhans'));
    }

    public function create()
    {
        $pesertas = Peserta::all();
        return view('home.keluhan.create', compact('pesertas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_peserta' => 'required|exists:pesertas,id',
            'jenis_keluhan' => 'required|string|max:100',
            'deskripsi_keluhan' => 'required|string',
            'tanggal_keluhan' => 'required|date', // ✔ FIX TAMBAH INI
        ]);

        Keluhan::create([
            'id_peserta' => $request->id_peserta,
            'id_admin' => auth()->id(),
            'tanggal_keluhan' => $request->tanggal_keluhan, // ✔ FIX UTAMA
            'jenis_keluhan' => $request->jenis_keluhan,
            'deskripsi_keluhan' => $request->deskripsi_keluhan,
            'status_keluhan' => 0,
        ]);

        return redirect()->route('keluhan.index')
            ->with('success', 'Data keluhan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $keluhan = Keluhan::findOrFail($id);
        $pesertas = Peserta::all();

        return view('home.keluhan.edit', compact('keluhan', 'pesertas'));
    }

    public function update(Request $request, $id)
    {
        $keluhan = Keluhan::findOrFail($id);

        $request->validate([
            'jenis_keluhan' => 'required|string|max:100',
            'deskripsi_keluhan' => 'required|string',
            'status_keluhan' => 'required|in:0,1,2',
        ]);

        $keluhan->update([
            'jenis_keluhan' => $request->jenis_keluhan,
            'deskripsi_keluhan' => $request->deskripsi_keluhan,
            'status_keluhan' => (int) $request->status_keluhan,
        ]);

        return redirect()->route('keluhan.index')
            ->with('success', 'Data keluhan berhasil diubah');
    }

    public function destroy($id)
    {
        $keluhan = Keluhan::findOrFail($id);

        if ($keluhan->status_keluhan == 1) {
            return redirect()->route('keluhan.index')
                ->with('error', 'Keluhan yang sedang diproses tidak bisa dihapus');
        }

        $keluhan->delete();

        return redirect()->route('keluhan.index')
            ->with('success', 'Data keluhan berhasil dihapus');
    }

    public function updateStatus($id)
    {
        $keluhan = Keluhan::findOrFail($id);

        if ($keluhan->status_keluhan == 0) {
            $keluhan->status_keluhan = 1;
        } elseif ($keluhan->status_keluhan == 1) {
            $keluhan->status_keluhan = 2;
        } else {
            $keluhan->status_keluhan = 0;
        }

        $keluhan->save();

        return back()->with('success', 'Status berhasil diupdate');
    }

    public function show($id)
    {
        $keluhan = Keluhan::with('peserta')
            ->findOrFail($id);

        return view('home.keluhan.show', compact('keluhan'));
    }

    public function cetak(Request $request)
    {
        $query = Keluhan::with('peserta');

        $dari = $request->dari;
        $sampai = $request->sampai;

        if ($dari && $sampai) {
            $query->whereBetween('tanggal_keluhan', [$dari, $sampai]);
        }

        $keluhans = $query->orderBy('tanggal_keluhan', 'desc')->get();

        return view('home.keluhan.cetak', compact('keluhans', 'dari', 'sampai'));
    }
}