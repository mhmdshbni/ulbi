<form action="{{ isset($ruangan) ? route('ruangan.update', $ruangan->id_ruangan) : route('ruangan.store') }}" method="POST">
    @csrf
    @if(isset($ruangan))
        @method('PUT')
    @endif
    
    <div class="form-group">
        <label for="nama_ruangan">Nama Ruangan</label>
        <input type="text" name="nama_ruangan" id="nama_ruangan" class="form-control" 
               value="{{ old('nama_ruangan', $ruangan->nama_ruangan ?? '') }}" required>
    </div>

    <div class="form-group">
        <label for="kapasitas">Kapasitas</label>
        <input type="number" name="kapasitas" id="kapasitas" class="form-control" 
               value="{{ old('kapasitas', $ruangan->kapasitas ?? '') }}" required>
    </div>

    <div class="form-group">
        <label for="lokasi">Lokasi</label>
        <input type="text" name="lokasi" id="lokasi" class="form-control" 
               value="{{ old('lokasi', $ruangan->lokasi ?? '') }}">
    </div>

    @if(isset($ruangan))
    <div class="form-group">
        <label for="status">Status</label>
        <select name="status" id="status" class="form-control" required>
            <option value="dikembalikan" {{ (old('status', $ruangan->status) == 'dikembalikan') ? 'selected' : '' }}>
                Tersedia
            </option>
            <option value="dipinjami" {{ (old('status', $ruangan->status) == 'dipinjami') ? 'selected' : '' }}>
                Dipinjam
            </option>
        </select>
    </div>
    @endif

    <button type="submit" class="btn btn-primary">
        {{ isset($ruangan) ? 'Update' : 'Simpan' }}
    </button>
    <a href="{{ route('ruangan.index') }}" class="btn btn-secondary">Batal</a>
</form>