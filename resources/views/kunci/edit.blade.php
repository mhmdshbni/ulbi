@extends('layouts.app')

@section('title', 'Edit Kunci')
@section('page-title', 'Edit Data Kunci')

@section('content')
<link rel="stylesheet" href="{{ asset('css/kunci.css') }}">

<div class="container">
    <div class="header-section">
        <h2>Edit Data Kunci</h2>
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

    @if($k->status === 'dipinjam')
    <div class="alert alert-error">
        <i class="fas fa-exclamation-triangle"></i>
        <strong>Peringatan:</strong> Kunci sedang dipinjam, tidak dapat diedit.
    </div>
    @endif

    <div class="form-container">
        <form action="{{ route('kunci.update', $k->id_kunci) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="nomor_kunci">Nomor Kunci *</label>
                <input type="text" name="nomor_kunci" id="nomor_kunci" 
                       class="form-control" value="{{ old('nomor_kunci', $k->nomor_kunci) }}" 
                       placeholder="Masukkan nomor kunci" 
                       {{ $k->status === 'dipinjam' ? 'readonly' : 'required' }}>
                <small class="form-text">Contoh: K001, K002, dll.</small>
            </div>

            <div class="form-group">
                <label for="status">Status *</label>
                <select name="status" id="status" class="form-control" {{ $k->status === 'dipinjam' ? 'disabled' : 'required' }}>
                    <option value="tersedia" {{ old('status', $k->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="dipinjam" {{ old('status', $k->status) == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                </select>
                @if($k->status === 'dipinjam')
                <input type="hidden" name="status" value="dipinjam">
                @endif
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary" {{ $k->status === 'dipinjam' ? 'disabled' : '' }}>
                    <i class="fas fa-save"></i> Update Kunci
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

.form-control:read-only,
.form-control:disabled {
    background-color: #f8f9fa;
    cursor: not-allowed;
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

.btn-primary:hover:not(:disabled) {
    background: #E55A00;
    transform: translateY(-1px);
}

.btn-primary:disabled {
    background: #ccc;
    cursor: not-allowed;
    transform: none;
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