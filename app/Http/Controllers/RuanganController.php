<?php

namespace App\Http\Controllers;

use App\Models\Ruangan;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class RuanganController extends Controller
{
    public function index()
    {
        try {
            $ruangan = Ruangan::all();
            return view('ruangan.index', compact('ruangan'));
        } catch (\Exception $e) {
            return view('ruangan.index', ['ruangan' => collect()]);
        }
    }

    public function create()
    {
        return view('ruangan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_ruangan' => 'required',
            'kapasitas'    => 'required|numeric',
            'lokasi'       => 'nullable|string',
        ]);

        Ruangan::create([
            'nama_ruangan' => $request->nama_ruangan,
            'kapasitas'    => $request->kapasitas,
            'lokasi'       => $request->lokasi,
            'status'       => 'dikembalikan' // Ganti 'tersedia' menjadi 'dikembalikan'
        ]);

        return redirect()->route('ruangan.index')->with('success', 'Ruangan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $ruangan = Ruangan::where('id_ruangan', $id)->firstOrFail();
        return view('ruangan.edit', compact('ruangan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_ruangan' => 'required',
            'kapasitas'    => 'required|numeric',
            'lokasi'       => 'nullable|string',
            'status'       => 'required|in:dipinjami,dikembalikan' // Tambahkan validasi status
        ]);

        $ruangan = Ruangan::where('id_ruangan', $id)->firstOrFail();

        $ruangan->update([
            'nama_ruangan' => $request->nama_ruangan,
            'kapasitas'    => $request->kapasitas,
            'lokasi'       => $request->lokasi,
            'status'       => $request->status // Tambahkan update status
        ]);

        return redirect()->route('ruangan.index')->with('success', 'Ruangan berhasil diperbarui');
    }

    public function destroy($id)
    {
        // Cek apakah ruangan sedang dipinjam
        $ruanganDipinjam = Peminjaman::where('id_ruangan', $id)
            ->where('status', 'dipinjam')
            ->exists();

        if ($ruanganDipinjam) {
            return redirect()->route('ruangan.index')
                ->with('error', 'Tidak dapat menghapus ruangan yang sedang dipinjam!');
        }

        Ruangan::where('id_ruangan', $id)->delete();

        return redirect()->route('ruangan.index')->with('success', 'Ruangan berhasil dihapus');
    }

    public function show($id)
    {
        $ruangan = Ruangan::where('id_ruangan', $id)->firstOrFail();
        $peminjaman = Peminjaman::where('id_ruangan', $id)
            ->orderBy('tanggal_peminjaman', 'desc')
            ->orderBy('waktu_mulai', 'desc')
            ->get();
            
        return view('ruangan.show', compact('ruangan', 'peminjaman'));
    }
}