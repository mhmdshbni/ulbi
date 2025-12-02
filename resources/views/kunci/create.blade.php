@extends('layouts.app')

@section('title', 'Tambah Kunci')
@section('page-title', 'Tambah Kunci Baru')

@section('content')
<link rel="stylesheet" href="{{ asset('css/kunci.css') }}">

<div class="container">
    <div class="header-section">
        <h2>Tambah Kunci Baru</h2>
        <a href="{{ route('kunci.index') }}" class="btn-add">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- Notifikasi -->
    @if($errors->any())
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <div>
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <div class="form-container">
        <form action="{{ route('kunci.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="nomor_kunci">Nomor Kunci *</label>
                <input type="text" name="nomor_kunci" id="nomor_kunci" 
                       class="form-control" value="{{ old('nomor_kunci') }}" 
                       placeholder="Masukkan nomor kunci" required>
                <small class="form-text">Contoh: K001, K002, dll.</small>
            </div>

            <div class="form-group">
                <label for="status">Status *</label>
                <select name="status" id="status" class="form-control" required>
                    <option value="tersedia" {{ old('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="dipinjam" {{ old('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Kunci
                </button>
                <a href="{{ route('kunci.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<style>
.form-container {
    background: white;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    max-width: 600px;
    margin: 0 auto;
}

.form-group {
    margin-bottom: 25px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
}

.form-control {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 1rem;
    transition: border-color 0.3s;
}

.form-control:focus {
    outline: none;
    border-color: #FF6B00;
    box-shadow: 0 0 0 2px rgba(255, 107, 0, 0.1);
}

.form-text {
    display: block;
    margin-top: 5px;
    color: #666;
    font-size: 0.85rem;
}

.form-actions {
    display: flex;
    gap: 15px;
    margin-top: 30px;
}

.btn {
    padding: 12px 24px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-weight: 500;
    transition: all 0.3s;
}

.btn-primary {
    background: #FF6B00;
    color: white;
}

.btn-primary:hover {
    background: #E55A00;
    transform: translateY(-1px);
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #545b62;
    transform: translateY(-1px);
}
</style>
@endsection