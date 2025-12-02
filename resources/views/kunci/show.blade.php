@extends('layouts.app')

@section('title', 'Detail Kunci')
@section('page-title', 'Detail Kunci')

@section('content')
<link rel="stylesheet" href="{{ asset('css/kunci.css') }}">

<div class="container">
    <div class="header-section">
        <h2>Detail Kunci</h2>
        <a href="{{ route('kunci.index') }}" class="btn-add">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="detail-container">
        <div class="detail-card">
            <div class="detail-header">
                <i class="fas fa-key"></i>
                <h3>Informasi Kunci</h3>
            </div>
            
            <div class="detail-body">
                <div class="detail-row">
                    <span class="detail-label">ID Kunci:</span>
                    <span class="detail-value">{{ $k->id_kunci }}</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Nomor Kunci:</span>
                    <span class="detail-value key-badge-large">
                        <i class="fas fa-key"></i>
                        {{ $k->nomor_kunci }}
                    </span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Status:</span>
                    <span class="detail-value">
                        @php
                        $statusConfig = [
                            'tersedia' => ['class' => 'available', 'text' => 'Tersedia', 'icon' => 'fa-check-circle'],
                            'dipinjam' => ['class' => 'borrowed', 'text' => 'Dipinjam', 'icon' => 'fa-clock']
                        ];
                        $status = $statusConfig[$k->status] ?? $statusConfig['tersedia'];
                        @endphp
                        <span class="status-badge status-{{ $status['class'] }} large">
                            <i class="fas {{ $status['icon'] }}"></i> {{ $status['text'] }}
                        </span>
                    </span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Dibuat:</span>
                    <span class="detail-value">
                        {{ \Carbon\Carbon::parse($k->created_at)->format('d M Y H:i') }}
                    </span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Diupdate:</span>
                    <span class="detail-value">
                        {{ \Carbon\Carbon::parse($k->updated_at)->format('d M Y H:i') }}
                    </span>
                </div>
            </div>
            
            <div class="detail-actions">
                <a href="{{ route('kunci.edit', $k->id_kunci) }}" class="btn-action btn-edit" title="Edit">
                    <i class="fas fa-edit"></i> Edit Kunci
                </a>
                <a href="{{ route('kunci.index') }}" class="btn-action btn-view" title="Kembali">
                    <i class="fas fa-list"></i> Daftar Kunci
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.detail-container {
    max-width: 600px;
    margin: 0 auto;
}

.detail-card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    overflow: hidden;
}

.detail-header {
    background: #FF6B00;
    color: white;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
}

.detail-header i {
    font-size: 1.5rem;
}

.detail-header h3 {
    margin: 0;
    font-size: 1.3rem;
}

.detail-body {
    padding: 30px;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 0;
    border-bottom: 1px solid #f0f0f0;
}

.detail-row:last-child {
    border-bottom: none;
}

.detail-label {
    font-weight: 600;
    color: #333;
}

.detail-value {
    color: #666;
}

.key-badge-large {
    background: #FFF3E0;
    color: #E55A00;
    padding: 8px 16px;
    border-radius: 6px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border: 1px solid #FFB74D;
}

.status-badge.large {
    padding: 8px 16px;
    font-size: 0.9rem;
}

.detail-actions {
    padding: 20px;
    background: #f8f9fa;
    display: flex;
    gap: 15px;
    justify-content: center;
    border-top: 1px solid #e0e0e0;
}

.detail-actions .btn-action {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s;
}

.detail-actions .btn-edit {
    background: #FF6B00;
    color: white;
}

.detail-actions .btn-edit:hover {
    background: #E55A00;
    transform: translateY(-1px);
}

.detail-actions .btn-view {
    background: #6c757d;
    color: white;
}

.detail-actions .btn-view:hover {
    background: #545b62;
    transform: translateY(-1px);
}
</style>
@endsection