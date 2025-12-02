<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['ruangan'])->get();
        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        // Sesuaikan dengan enum yang ada di database: 'dikembalikan' = tersedia
        $ruangan = Ruangan::where('status', 'dikembalikan')->get();
        return view('peminjaman.create', compact('ruangan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_ruangan' => 'required',
            'nomor_kunci' => 'required|string|max:20',
            'tanggal_peminjaman' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required',
            'nama_peminjam' => 'required|string|max:255',
        ]);

        // Cek bentrok jadwal ruangan
        $cekBentrokRuangan = Peminjaman::where('id_ruangan', $request->id_ruangan)
            ->where('tanggal_peminjaman', $request->tanggal_peminjaman)
            ->where('status', 'dipinjam')
            ->where(function ($query) use ($request) {
                $query->whereBetween('waktu_mulai', [$request->waktu_mulai, $request->waktu_selesai])
                      ->orWhereBetween('waktu_selesai', [$request->waktu_mulai, $request->waktu_selesai])
                      ->orWhere(function ($q) use ($request) {
                          $q->where('waktu_mulai', '<=', $request->waktu_mulai)
                            ->where('waktu_selesai', '>=', $request->waktu_selesai);
                      });
            })
            ->exists();

        if ($cekBentrokRuangan) {
            return back()->with('error', 'Ruangan sudah dipinjam di waktu tersebut!');
        }

        // Buat peminjaman
        $peminjaman = Peminjaman::create([
            'id_ruangan' => $request->id_ruangan,
            'nomor_kunci' => $request->nomor_kunci,
            'tanggal_peminjaman' => $request->tanggal_peminjaman,
            'waktu_mulai' => $request->waktu_mulai,
            'waktu_selesai' => $request->waktu_selesai,
            'nama_peminjam' => $request->nama_peminjam,
            'status' => 'dipinjam'
        ]);

        // Update status ruangan menjadi 'dipinjam' (sesuai enum di database)
        Ruangan::where('id_ruangan', $request->id_ruangan)
               ->update(['status' => 'dipinjam']);

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil diajukan');
    }

    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::where('id_peminjaman', $id)->firstOrFail();
        
        // Update status peminjaman menjadi dikembalikan
        $peminjaman->update(['status' => 'dikembalikan']);

        // Cek apakah ruangan masih dipinjam di peminjaman lain
        $ruanganMasihDipinjam = Peminjaman::where('id_ruangan', $peminjaman->id_ruangan)
            ->where('status', 'dipinjam')
            ->where('id_peminjaman', '!=', $id)
            ->exists();

        // Update status ruangan menjadi 'dikembalikan' (tersedia)
        if (!$ruanganMasihDipinjam) {
            Ruangan::where('id_ruangan', $peminjaman->id_ruangan)
                   ->update(['status' => 'dikembalikan']);
        }

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dikembalikan');
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::where('id_peminjaman', $id)->firstOrFail();
        $idRuangan = $peminjaman->id_ruangan;
        
        $peminjaman->delete();

        // Cek apakah ruangan masih dipinjam
        $ruanganMasihDipinjam = Peminjaman::where('id_ruangan', $idRuangan)
            ->where('status', 'dipinjam')
            ->exists();

        // Update status ruangan jika tidak ada peminjaman aktif
        if (!$ruanganMasihDipinjam) {
            Ruangan::where('id_ruangan', $idRuangan)
                   ->update(['status' => 'dikembalikan']);
        }

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dihapus');
    }

    public function show($id)
    {
        $peminjaman = Peminjaman::with(['ruangan'])
            ->where('id_peminjaman', $id)
            ->firstOrFail();
        return view('peminjaman.show', compact('peminjaman'));
    }

    public function edit($id)
    {
        $peminjaman = Peminjaman::with(['ruangan'])
            ->where('id_peminjaman', $id)
            ->firstOrFail();
        
        // Untuk edit, tampilkan semua ruangan yang statusnya 'dikembalikan' (tersedia)
        // atau ruangan yang sedang dipinjam oleh peminjaman ini
        $ruangan = Ruangan::where('status', 'dikembalikan')
            ->orWhere('id_ruangan', $peminjaman->id_ruangan)
            ->get();
        
        return view('peminjaman.edit', compact('peminjaman', 'ruangan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_ruangan' => 'required',
            'nomor_kunci' => 'required|string|max:20',
            'tanggal_peminjaman' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required',
            'nama_peminjam' => 'required|string|max:255',
            'status' => 'required|in:dipinjam,dikembalikan'
        ]);

        $peminjaman = Peminjaman::where('id_peminjaman', $id)->firstOrFail();
        
        // Simpan data lama untuk pengecekan
        $oldRuanganId = $peminjaman->id_ruangan;
        $oldStatus = $peminjaman->status;
        
        // Update peminjaman
        $peminjaman->update([
            'id_ruangan' => $request->id_ruangan,
            'nomor_kunci' => $request->nomor_kunci,
            'tanggal_peminjaman' => $request->tanggal_peminjaman,
            'waktu_mulai' => $request->waktu_mulai,
            'waktu_selesai' => $request->waktu_selesai,
            'nama_peminjam' => $request->nama_peminjam,
            'status' => $request->status
        ]);
        
        // Handle perubahan status dan relasi
        $this->handleStatusUpdate($peminjaman, $oldRuanganId, $oldStatus);

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil diperbarui');
    }

    private function handleStatusUpdate($peminjaman, $oldRuanganId, $oldStatus)
    {
        // Jika status berubah dari dipinjam ke dikembalikan
        if ($oldStatus == 'dipinjam' && $peminjaman->status == 'dikembalikan') {
            // Update status ruangan lama menjadi 'dikembalikan' (tersedia)
            $ruanganLamaMasihDipinjam = Peminjaman::where('id_ruangan', $oldRuanganId)
                ->where('status', 'dipinjam')
                ->where('id_peminjaman', '!=', $peminjaman->id_peminjaman)
                ->exists();

            if (!$ruanganLamaMasihDipinjam) {
                Ruangan::where('id_ruangan', $oldRuanganId)
                       ->update(['status' => 'dikembalikan']);
            }
        }

        // Jika ruangan berubah
        if ($oldRuanganId != $peminjaman->id_ruangan) {
            // Update ruangan lama menjadi 'dikembalikan' jika tidak ada peminjaman aktif
            $ruanganLamaMasihDipinjam = Peminjaman::where('id_ruangan', $oldRuanganId)
                ->where('status', 'dipinjam')
                ->exists();
                
            if (!$ruanganLamaMasihDipinjam) {
                Ruangan::where('id_ruangan', $oldRuanganId)
                       ->update(['status' => 'dikembalikan']);
            }
            
            // Update ruangan baru menjadi 'dipinjam' jika status masih dipinjam
            if ($peminjaman->status == 'dipinjam') {
                Ruangan::where('id_ruangan', $peminjaman->id_ruangan)
                       ->update(['status' => 'dipinjam']);
            }
        }

        // Handle status ruangan baru berdasarkan status peminjaman
        if ($peminjaman->status == 'dipinjam') {
            Ruangan::where('id_ruangan', $peminjaman->id_ruangan)
                   ->update(['status' => 'dipinjam']);
        } else {
            // Cek apakah ruangan masih dipinjam oleh peminjaman lain
            $ruanganMasihDipinjam = Peminjaman::where('id_ruangan', $peminjaman->id_ruangan)
                ->where('status', 'dipinjam')
                ->where('id_peminjaman', '!=', $peminjaman->id_peminjaman)
                ->exists();

            if (!$ruanganMasihDipinjam) {
                Ruangan::where('id_ruangan', $peminjaman->id_ruangan)
                       ->update(['status' => 'dikembalikan']);
            }
        }
    }
}