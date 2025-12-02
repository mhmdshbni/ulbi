@extends('layouts.app')

@section('title', 'Daftar Peminjaman')
@section('page-title', 'Peminjaman Ruangan')
<link rel="stylesheet" href="{{ asset('css/peminjaman.css') }}">

@section('content')

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container">
    <div class="header-section">
        <h2>Daftar Peminjaman Ruangan</h2>
        <a href="{{ route('peminjaman.create') }}" class="btn-add">
            <i class="fas fa-plus"></i> Buat Peminjaman
        </a>
    </div>

    <!-- Alert sukses -->
    @if(session('success'))
        <script>
            Swal.fire({
                title: "Berhasil!",
                text: "{{ session('success') }}",
                icon: "success",
                timer: 3000,
                showConfirmButton: false
            });
        </script>
    @endif

    <!-- Alert error -->
    @if(session('error'))
        <script>
            Swal.fire({
                title: "Gagal!",
                text: "{{ session('error') }}",
                icon: "error",
                confirmButtonText: "OK"
            });
        </script>
    @endif

    <div class="table-container">
        <table class="peminjaman-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Ruangan</th>
                    <th>Tanggal</th>
                    <th>Waktu Mulai</th>
                    <th>Waktu Selesai</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($peminjaman as $index => $p)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>

                    <td>{{ $p->ruangan->nama_ruangan ?? 'Ruangan tidak ditemukan' }}</td>

                    <td>{{ \Carbon\Carbon::parse($p->tanggal_peminjaman)->format('d/m/Y') }}</td>

                    <td class="text-center">{{ \Carbon\Carbon::parse($p->waktu_mulai)->format('H:i') }}</td>

                    <td class="text-center">{{ \Carbon\Carbon::parse($p->waktu_selesai)->format('H:i') }}</td>

                    <td>{{ Str::limit($p->keperluan, 50) }}</td>

                    <td>
                        @php
                            $statusConfig = [
                                'dipinjam' => ['class' => 'active', 'text' => 'Dipinjam', 'icon' => 'fa-clock'],
                                'dikembalikan' => ['class' => 'completed', 'text' => 'Dikembalikan', 'icon' => 'fa-check-circle'],
                            ];
                            $status = $statusConfig[$p->status];
                        @endphp

                        <span class="status-badge status-{{ $status['class'] }}">
                            <i class="fas {{ $status['icon'] }}"></i> {{ $status['text'] }}
                        </span>
                    </td>

                    <td class="action-buttons">

                        <a href="{{ route('peminjaman.edit', $p->id_peminjaman) }}"
                           class="btn-action btn-edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>

                        <a href="{{ route('peminjaman.show', $p->id_peminjaman) }}"
                           class="btn-action btn-view" title="Detail">
                            <i class="fas fa-eye"></i>
                        </a>

                        <!-- TOMBOL HAPUS (selalu aktif) -->
                        <button class="btn-action btn-delete"
                                onclick="hapusData('{{ $p->id_peminjaman }}', '{{ $p->status }}')"
                                title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>

                        <form id="form-hapus-{{ $p->id_peminjaman }}" 
                              action="{{ route('peminjaman.destroy', $p->id_peminjaman) }}" 
                              method="POST" hidden>
                            @csrf
                            @method('DELETE')
                        </form>

                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center no-data">
                        <i class="fas fa-calendar-times"></i>
                        <p>Tidak ada data peminjaman</p>
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>

<!-- SWEETALERT SCRIPT -->
<script>
    function hapusData(id, status) {

        Swal.fire({
            title: "Konfirmasi Hapus",
            text: "Apakah anda yakin ingin menghapus data peminjaman ini?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Ya, Hapus",
            cancelButtonText: "Batal",
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
        }).then((result) => {

            if (result.isConfirmed) {

                // Jika status dipinjam → tidak boleh dihapus
                if (status === "dipinjam") {
                    Swal.fire({
                        title: "Gagal!",
                        text: "Data dengan status dipinjam tidak bisa dihapus.",
                        icon: "error",
                        confirmButtonText: "OK"
                    });
                    return;
                }

                // Jika status dikembalikan → submit form
                document.getElementById("form-hapus-" + id).submit();
            }

        });
    }
</script>

@endsection
