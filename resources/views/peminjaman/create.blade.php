<form action="/peminjaman" method="POST">
    @csrf
    
    <!-- Input Nama Peminjam -->
    <div class="form-group">
        <label for="nama_peminjam">Nama Peminjam</label>
        <input type="text" name="nama_peminjam" id="nama_peminjam" class="form-control" required>
    </div>

    <!-- Dropdown Ruangan -->
    <div class="form-group">
        <label for="ruangan_id">Ruangan</label>
        <select name="ruangan_id" id="ruangan_id" class="form-control" required>
            <option value="">Pilih Ruangan</option>
            @foreach($ruangan as $item)
                <option value="{{ $item->id }}">{{ $item->nama_ruangan }}</option>
            @endforeach
        </select>
    </div>

    <!-- Input Manual Nomor Kunci -->
    <div class="form-group">
        <label for="nomor_kunci">Nomor Kunci</label>
        <input type="text" name="nomor_kunci" id="nomor_kunci" class="form-control" required>
    </div>

    <!-- Status Kunci -->
    <div class="form-group">
        <label for="status_kunci">Status Kunci</label>
        <select name="status_kunci" id="status_kunci" class="form-control" required>
            <option value="tersedia">Tersedia</option>
            <option value="dipinjam">Dipinjam</option>
        </select>
    </div>

    <!-- Tanggal -->
    <div class="form-group">
        <label for="tanggal_pinjam">Tanggal Pinjam</label>
        <input type="datetime-local" name="tanggal_pinjam" id="tanggal_pinjam" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="tanggal_kembali">Tanggal Kembali</label>
        <input type="datetime-local" name="tanggal_kembali" id="tanggal_kembali" class="form-control" required>
    </div>

    <!-- Keterangan -->
    <div class="form-group">
        <label for="keterangan">Keterangan</label>
        <textarea name="keterangan" id="keterangan" class="form-control" rows="3"></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Simpan Peminjaman</button>
</form>