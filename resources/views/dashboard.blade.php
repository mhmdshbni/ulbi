@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

<div class="dashboard-container">
    <!-- Header Dashboard -->
    <div class="dashboard-header">
        <h1>Selamat Datang di Dashboard</h1>
        <p>Ringkasan aktivitas dan statistik sistem peminjaman ruangan</p>
    </div>

    <!-- Statistik Cards -->
    <div class="card-container">
        <div class="dashboard-card">
            <div class="card-icon">
                <i class="fas fa-door-open"></i>
            </div>
            <div class="card-content">
                <h3>Total Ruangan</h3>
                <p class="card-value">{{ $totalRuangan ?? 0 }}</p>
                <p class="card-description">Semua ruangan</p>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="card-content">
                <h3>Ruangan Tersedia</h3>
                <p class="card-value">{{ $ruanganTersedia ?? 0 }}</p>
                <p class="card-description">Bisa dipinjam sekarang</p>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="card-content">
                <h3>Ruangan Dipakai</h3>
                <p class="card-value">{{ $ruanganDipinjam ?? 0 }}</p>
                <p class="card-description">Sedang digunakan</p>
            </div>
        </div>
    </div>

    <!-- Tabel Peminjaman Aktif -->
    <div class="table-section">
        <div class="section-header">
            <h2><i class="fas fa-list"></i> Peminjaman Sedang Berlangsung</h2>
            <a href="{{ route('peminjaman.index') }}" class="btn-view-all">Lihat Semua</a>
        </div>
        
        @if($peminjamanAktifList->count() > 0)
        <div class="table-responsive">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Ruangan</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Keperluan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($peminjamanAktifList as $peminjaman)
                    <tr>
                        <td>
                            <strong>{{ $peminjaman->ruangan->nama_ruangan ?? 'N/A' }}</strong>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($peminjaman->tanggal_peminjaman)->format('d M Y') }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($peminjaman->waktu_mulai)->format('H:i') }} - 
                            {{ \Carbon\Carbon::parse($peminjaman->waktu_selesai)->format('H:i') }}
                        </td>
                        <td>{{ Str::limit($peminjaman->keperluan, 50) }}</td>
                        <td>
                            <span class="status-badge status-dipinjam">
                                <i class="fas fa-clock"></i> Dipinjam
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-calendar-times"></i>
            <p>Tidak ada peminjaman yang sedang berlangsung</p>
        </div>
        @endif
    </div>

    <!-- Tabel Ruangan Tersedia -->
    <div class="table-section">
        <div class="section-header">
            <h2><i class="fas fa-door-open"></i> Ruangan Tersedia</h2>
            <a href="{{ route('ruangan.index') }}" class="btn-view-all">Lihat Semua</a>
        </div>
        
        @if($ruanganTersediaList->count() > 0)
        <div class="table-responsive">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Nama Ruangan</th>
                        <th>Kapasitas</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ruanganTersediaList as $ruangan)
                    <tr>
                        <td><strong>{{ $ruangan->nama_ruangan }}</strong></td>
                        <td>{{ $ruangan->kapasitas }} orang</td>
                        <td>{{ $ruangan->lokasi ?? '-' }}</td>
                        <td>
                            <span class="status-badge status-available">
                                <i class="fas fa-check-circle"></i> Tersedia
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-door-closed"></i>
            <p>Tidak ada ruangan yang tersedia saat ini</p>
        </div>
        @endif
    </div>
</div>

<!-- Tambahkan Font Awesome untuk ikon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
.table-section {
    background: white;
    border-radius: 10px;
    padding: 20px;
    margin-top: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.section-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #f0f0f0;
}

.section-header h2 {
    color: #2c3e50;
    margin: 0;
    font-size: 1.4rem;
    display: flex;
    align-items: center;
    gap: 10px;
}

.btn-view-all {
    background: #3498db;
    color: white;
    padding: 8px 16px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 0.9rem;
    transition: background 0.3s;
}

.btn-view-all:hover {
    background: #2980b9;
    color: white;
}

.btn-add-small {
    background: #27ae60;
    color: white;
    padding: 8px 16px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 0.9rem;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    margin-top: 10px;
}

.btn-add-small:hover {
    background: #219a52;
    color: white;
}

.dashboard-table {
    width: 100%;
    border-collapse: collapse;
}

.dashboard-table th,
.dashboard-table td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #e0e0e0;
}

.dashboard-table th {
    background-color: #f8f9fa;
    font-weight: 600;
    color: #2c3e50;
}

.dashboard-table tr:hover {
    background-color: #f8f9fa;
}

.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.status-available {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.status-dipinjam {
    background-color: #fff3cd;
    color: #856404;
    border: 1px solid #ffeaa7;
}

.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: #6c757d;
}

.empty-state i {
    font-size: 3rem;
    margin-bottom: 15px;
    color: #bdc3c7;
}

.empty-state p {
    margin: 0;
    font-size: 1.1rem;
}

.table-responsive {
    overflow-x: auto;
}

/* Card Styles */
.card-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.dashboard-card {
    background: white;
    border-radius: 10px;
    padding: 25px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    gap: 15px;
    transition: transform 0.3s;
}

.dashboard-card:hover {
    transform: translateY(-5px);
}

.card-icon {
    font-size: 2.5rem;
    color: #3498db;
}

.card-content h3 {
    margin: 0 0 10px 0;
    color: #2c3e50;
    font-size: 1rem;
}

.card-value {
    margin: 0;
    font-size: 2rem;
    font-weight: bold;
    color: #2c3e50;
}

.card-description {
    margin: 5px 0 0 0;
    color: #7f8c8d;
    font-size: 0.9rem;
}
</style>

@endsection