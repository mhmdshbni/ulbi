<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ruangan;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            // Sinkronisasi status ruangan berdasarkan peminjaman aktif
            $this->sinkronisasiStatusRuangan();

            // Total semua ruangan
            $totalRuangan = Ruangan::count();
            
            // Peminjaman aktif (status dipinjam)
            $peminjamanAktif = Peminjaman::where('status', 'dipinjam')->count();

            // Daftar peminjaman aktif untuk ditampilkan
            $peminjamanAktifList = Peminjaman::with('ruangan')
                ->where('status', 'dipinjam')
                ->orderBy('tanggal_peminjaman', 'desc')
                ->orderBy('waktu_mulai', 'desc')
                ->get();

            // Ruangan yang sedang dipinjam
            $ruanganDipinjam = Ruangan::where('status', 'sedang dipinjam')->count();
            
            // Ruangan yang tersedia
            $ruanganTersedia = Ruangan::where('status', 'tersedia')->count();

            // Daftar ruangan tersedia
            $ruanganTersediaList = Ruangan::where('status', 'tersedia')->get();

            return view('dashboard', compact(
                'totalRuangan',
                'peminjamanAktif',
                'peminjamanAktifList',
                'ruanganTersedia',
                'ruanganDipinjam',
                'ruanganTersediaList'
            ));

        } catch (\Exception $e) {
            Log::error('Dashboard error: ' . $e->getMessage());
            
            // Fallback data dengan penanganan error yang lebih baik
            $totalRuangan = 0;
            $ruanganTersedia = 0;
            
            try {
                $totalRuangan = Ruangan::count();
                $ruanganTersedia = Ruangan::where('status', 'tersedia')->count();
            } catch (\Exception $e2) {
                Log::error('Fallback data error: ' . $e2->getMessage());
            }
            
            return view('dashboard', [
                'totalRuangan' => $totalRuangan,
                'peminjamanAktif' => 0,
                'peminjamanAktifList' => collect(),
                'ruanganTersedia' => $ruanganTersedia,
                'ruanganDipinjam' => 0,
                'ruanganTersediaList' => collect()
            ]);
        }
    }

    private function sinkronisasiStatusRuangan()
    {
        try {
            // Ambil semua ruangan
            $ruangan = Ruangan::all();

            foreach ($ruangan as $r) {
                // Cek apakah ruangan memiliki peminjaman aktif
                $peminjamanAktif = Peminjaman::where('id_ruangan', $r->id_ruangan)
                    ->where('status', 'dipinjam')
                    ->exists();

                if ($peminjamanAktif && $r->status != 'sedang dipinjam') {
                    // Update ke sedang dipinjam
                    $r->update(['status' => 'sedang dipinjam']);
                } elseif (!$peminjamanAktif && $r->status != 'tersedia') {
                    // Update ke tersedia
                    $r->update(['status' => 'tersedia']);
                }
            }
        } catch (\Exception $e) {
            Log::error('Sinkronisasi status error: ' . $e->getMessage());
        }
    }
}