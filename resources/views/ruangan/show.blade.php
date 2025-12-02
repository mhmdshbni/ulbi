@extends('layouts.app')

@section('content')
<div class="container">

    <h3 class="mb-3">Detail Ruangan</h3>

    <div class="card mb-4">
        <div class="card-body">
            <h5>{{ $ruangan->nama_ruangan }}</h5>
            <p><strong>Kapasitas:</strong> {{ $ruangan->kapasitas }} orang</p>
            <p><strong>Fasilitas:</strong> {{ $ruangan->fasilitas ?? '-' }}</p>
            <p><strong>Lokasi:</strong> {{ $ruangan->lokasi ?? '-' }}</p>
            <p><strong>Status:</strong> 
                <span class="badge bg-{{ $ruangan->status == 'tersedia' ? 'success' : 'danger' }}">
                    {{ ucfirst($ruangan->status) }}
                </span>
            </p>
        </div>
    </div>

    <h4>Riwayat Peminjaman</h4>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Peminjam</th>
                <th>Tgl Peminjaman</th>
                <th>Jam</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($peminjaman as $p)
                <tr>
                    <td>{{ $p->nama_peminjam }}</td>
                    <td>{{ $p->tanggal_peminjaman }}</td>
                    <td>{{ $p->waktu_mulai }} - {{ $p->waktu_selesai }}</td>
                    <td>
                        <span class="badge bg-{{ $p->status == 'dipinjam' ? 'warning' : 'success' }}">
                            {{ ucfirst($p->status) }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Belum ada riwayat peminjaman</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('ruangan.index') }}" class="btn btn-secondary mt-3">Kembali</a>

</div>
@endsection
