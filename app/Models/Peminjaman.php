<?php
// app/Models/Peminjaman.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;
    protected $table = 'peminjaman';
    protected $fillable = [
        'id_ruangan',
        'nomor_kunci', // ganti dari id_kunci
        'tanggal_peminjaman',
        'waktu_mulai',
        'waktu_selesai',
        'nama_peminjam', // tambahkan ini
        'status'
    ];

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'id_ruangan');
    }

    // Hapus relasi ke kunci
}
