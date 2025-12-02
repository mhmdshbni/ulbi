@extends('layouts.app')

@section('title', 'Daftar Ruangan')
@section('page-title', 'Daftar Ruangan')
<link rel="stylesheet" href="{{ asset('css/ruangan.css') }}">

@section('content')
<div class="container">
    <div class="header-section">
        <h2>Daftar Ruangan</h2>
        <a href="{{ route('ruangan.create') }}" class="btn-add">
            <i class="fas fa-plus"></i> Tambah Ruangan
        </a>
    </div>

    <!-- Notifikasi -->
    @if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
    </div>
    @endif

    <div class="table-container">
        <table class="room-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Ruangan</th>
                    <th>Kapasitas</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($ruangan as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>

                    <td>{{ $item->nama_ruangan }}</td>

                    <td class="text-center">{{ $item->kapasitas }} orang</td>

                    <td>{{ $item->lokasi ?? 'Tidak ditentukan' }}</td>

                    <td>
                        @php
                        $statusConfig = [
                        'tersedia' => [
                        'class' => 'available',
                        'text' => 'Tersedia',
                        'icon' => 'fa-check-circle'
                        ],
                        'sedang dipinjam' => [
                        'class' => 'occupied',
                        'text' => 'Sedang Dipinjam',
                        'icon' => 'fa-clock'
                        ]
                        ];
                        $status = $statusConfig[$item->status] ?? $statusConfig['tersedia'];
                        @endphp

                        <span class="status-badge status-{{ $status['class'] }}">
                            <i class="fas {{ $status['icon'] }}"></i>
                            {{ $status['text'] }}
                        </span>
                    </td>

                    <td class="action-buttons">
                        <a href="{{ route('ruangan.show', $item->id_ruangan) }}" class="btn-action btn-view" title="Detail">
                            <i class="fas fa-eye"></i>
                        </a>

                        <a href="{{ route('ruangan.edit', $item->id_ruangan) }}" class="btn-action btn-edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>

                        <!-- Tombol Hapus SweetAlert -->
                        <button type="button"
                            class="btn-action btn-delete"
                            title="Hapus"
                            onclick="hapusRuangan('{{ $item->id_ruangan }}', '{{ $item->status }}')">
                            <i class="fas fa-trash"></i>
                        </button>

                        <!-- Form Hapus (Hidden) -->
                        <form id="form-hapus-{{ $item->id_ruangan }}"
                            action="{{ route('ruangan.destroy', $item->id_ruangan) }}"
                            method="POST"
                            hidden>
                            @csrf
                            @method('DELETE')
                        </form>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="7" class="text-center no-data">
                        <i class="fas fa-door-open"></i>
                        <p>Tidak ada data ruangan</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function hapusRuangan(id, status) {

        Swal.fire({
            title: "Konfirmasi Hapus",
            text: "Apakah anda yakin ingin menghapus ruangan ini?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Ya, Hapus",
            cancelButtonText: "Batal",
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
        }).then((result) => {

            if (result.isConfirmed) {

                // Jika sedang dipinjam → tidak boleh
                if (status === "sedang dipinjam") {
                    Swal.fire({
                        title: "Gagal!",
                        text: "Data dengan status sedang dipinjam tidak bisa dihapus.",
                        icon: "error",
                        confirmButtonText: "OK"
                    });
                    return;
                }

                // Jika tersedia → hapus + notif sukses auto close
                document.getElementById("form-hapus-" + id).submit();

                Swal.fire({
                    title: "Berhasil!",
                    text: "Data berhasil dihapus.",
                    icon: "success",
                    showConfirmButton: false,
                    timer: 3000
                });
            }
        });
    }
</script>

<style>
    .alert {
        padding: 12px 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .alert-success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .alert-error {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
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

    .status-occupied {
        background-color: #fff3cd;
        color: #856404;
        border: 1px solid #ffeaa7;
    }

    .btn-action:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
</style>

@endsection