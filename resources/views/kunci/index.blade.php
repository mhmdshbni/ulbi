@extends('layouts.app')

@section('title', 'Data Kunci')
@section('page-title', 'Manajemen Kunci')

@section('content')
<link rel="stylesheet" href="{{ asset('css/kunci.css') }}">

<div class="container">
    <div class="header-section">
        <h2>Data Kunci</h2>
        <a href="{{ route('kunci.create') }}" class="btn-add">
            <i class="fas fa-plus"></i> Tambah Kunci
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
        <table class="kunci-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Kunci</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kunci as $index => $k)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">
                        <span class="key-badge">
                            <i class="fas fa-key"></i>
                            {{ $k->nomor_kunci }}
                        </span>
                    </td>
                    <td>
                        @php
                        $statusConfig = [
                            'tersedia' => ['class' => 'available', 'text' => 'Tersedia', 'icon' => 'fa-check-circle'],
                            'dipinjam' => ['class' => 'borrowed', 'text' => 'Dipinjam', 'icon' => 'fa-clock']
                        ];
                        $status = $statusConfig[$k->status] ?? $statusConfig['tersedia'];
                        @endphp
                        <span class="status-badge status-{{ $status['class'] }}">
                            <i class="fas {{ $status['icon'] }}"></i> {{ $status['text'] }}
                        </span>
                    </td>
                    <td class="action-buttons">
                        <a href="{{ route('kunci.show', $k->id_kunci) }}" class="btn-action btn-view" title="Detail">
                            <i class="fas fa-eye"></i>
                        </a>
                        
                        @if($k->status !== 'dipinjam')
                        <a href="{{ route('kunci.edit', $k->id_kunci) }}" class="btn-action btn-edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        @else
                        <button class="btn-action btn-edit" title="Tidak dapat edit - kunci sedang dipinjam" disabled style="opacity: 0.5; cursor: not-allowed;">
                            <i class="fas fa-edit"></i>
                        </button>
                        @endif
                        
                        @if($k->status !== 'dipinjam')
                        <button type="button" class="btn-action btn-delete" title="Hapus" onclick="hapus(`{{ $k->id_kunci }}`)">
                            <i class="fas fa-trash"></i>
                        </button>
                        @else
                        <button class="btn-action btn-delete" title="Tidak dapat hapus - kunci sedang dipinjam" disabled style="opacity: 0.5; cursor: not-allowed;">
                            <i class="fas fa-trash"></i>
                        </button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center no-data">
                        <i class="fas fa-key"></i>
                        <p>Tidak ada data kunci</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script>
function hapus(id) {
    Swal.fire({
        title: 'Konfirmasi Hapus',
        text: 'Apakah Anda yakin ingin menghapus kunci ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        customClass: {
            popup: 'sweet-alert-popup'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/kunci/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Data kunci berhasil dihapus.',
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false,
                    customClass: {
                        popup: 'sweet-alert-popup'
                    }
                }).then(() => {
                    location.reload();
                });
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error!',
                    text: 'Terjadi kesalahan saat menghapus data.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    customClass: {
                        popup: 'sweet-alert-popup'
                    }
                });
            });
        }
    });
}
</script>
@endsection