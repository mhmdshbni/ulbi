@extends('layouts.app')

@section('title', 'Edit Peminjaman')
@section('page-title', 'Edit Peminjaman')

@section('content')

<div class="container">

    <div class="card">
        <div class="card-header">
            <h3>Edit Data Peminjaman</h3>
        </div>

        <div class="card-body">
            <form action="{{ route('peminjaman.update', $peminjaman->id_peminjaman) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Pilih Ruangan -->
                <div class="form-group mt-3">
                    <label>Ruangan</label>
                    <select name="id_ruangan" class="form-control" required>
                        @foreach($ruangan as $r)
                            <option value="{{ $r->id_ruangan }}" 
                                {{ $peminjaman->id_ruangan == $r->id_ruangan ? 'selected' : '' }}>
                                {{ $r->nama_ruangan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Tanggal -->
                <div class="form-group mt-3">
                    <label>Tanggal Peminjaman</label>
                    <input type="date" class="form-control" name="tanggal_peminjaman"
                        value="{{ $peminjaman->tanggal_peminjaman }}" required>
                </div>

                <!-- Waktu Mulai -->
                <div class="form-group mt-3">
                    <label>Waktu Mulai</label>
                    <input type="time" class="form-control" name="waktu_mulai"
                        value="{{ $peminjaman->waktu_mulai }}" required>
                </div>

                <!-- Waktu Selesai -->
                <div class="form-group mt-3">
                    <label>Waktu Selesai</label>
                    <input type="time" class="form-control" name="waktu_selesai"
                        value="{{ $peminjaman->waktu_selesai }}" required>
                </div>

                <!-- Keperluan -->
                <div class="form-group mt-3">
                    <label>Keperluan</label>
                    <textarea name="keperluan" class="form-control" rows="3" required>{{ $peminjaman->keperluan }}</textarea>
                </div>

                <!-- Status Peminjaman -->
                <div class="form-group mt-3">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                        <option value="dipinjam" {{ $peminjaman->status == 'dipinjam' ? 'selected' : '' }}>
                            Dipinjam
                        </option>
                        <option value="dikembalikan" {{ $peminjaman->status == 'dikembalikan' ? 'selected' : '' }}>
                            Dikembalikan
                        </option>
                    </select>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Kembali</a>
                </div>

            </form>
        </div>
    </div>

</div>

@endsection
