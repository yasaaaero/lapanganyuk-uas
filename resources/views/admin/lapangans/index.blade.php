@extends('layouts.admin')

@section('title', 'Data Lapangan')

@section('content')

<style>
    .dt-paging .pagination {
        gap: 5px;
        align-items: center;
    }

    .dt-paging .page-link {
        border: none;
        color: #293e5c;
        border-radius: 50%;
        min-width: 34px;
        height: 34px;
        text-align: center;
        padding: 6px;
        background: transparent;
    }

    .dt-paging .page-item.active .page-link {
        background-color: #293e5c;
        color: white;
    }

    .dt-paging .page-link:hover {
        background-color: #eaf0df;
        color: #293e5c;
    }

    .dt-paging .page-item.disabled .page-link {
        color: #adb5bd;
        background: transparent;
    }
</style>

<link rel="stylesheet" href="{{ asset('assets/css/dataTables.bootstrap5.min.css') }}">

<div class="admin-heading d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
        <h1>Data Lapangan</h1>
        <p class="text-secondary mb-0">
            Kelola informasi lapangan olahraga Lapanganyuk.
        </p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('admin.lapangans.pdf') }}" class="btn btn-danger">
            Cetak PDF
        </a>

        <a href="{{ route('admin.lapangans.create') }}" class="btn btn-green">
            + Tambah Lapangan
        </a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card admin-card">
    <div class="card-body p-4">

        <div class="table-responsive">
            <table id="tabelLapangan" class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Lapangan</th>
                        <th>Jenis</th>
                        <th>Lokasi</th>
                        <th>Kondisi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($lapangans as $lapangan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <img
                                    src="{{ asset('storage/' . $lapangan->gambar) }}"
                                    alt="{{ $lapangan->nama_lapangan }}"
                                    width="85"
                                    height="60"
                                    class="rounded"
                                    style="object-fit: cover;"
                                >
                            </td>

                            <td class="fw-semibold">
                                {{ $lapangan->nama_lapangan }}
                            </td>

                            <td>{{ $lapangan->jenis }}</td>

                            <td>{{ $lapangan->lokasi }}</td>

                            <td>
                                <span class="badge rounded-pill {{ $lapangan->kondisi == 'Baik' ? 'bg-success' : ($lapangan->kondisi == 'Perbaikan' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                    {{ $lapangan->kondisi }}
                                </span>
                            </td>

                            <td>
                                <div class="d-flex gap-2">
                                    <a
                                        href="{{ route('admin.lapangans.edit', $lapangan->id_lapangan) }}"
                                        class="btn btn-green btn-sm"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.lapangans.destroy', $lapangan->id_lapangan) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data lapangan ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">
                                Belum ada data lapangan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/dataTables.min.js') }}"></script>
<script src="{{ asset('assets/js/dataTables.bootstrap5.min.js') }}"></script>

<script>
    $(document).ready(function () {
        $('#tabelLapangan').DataTable({
            pageLength: 5,
            lengthMenu: [5, 10, 25, 50],
            pagingType: 'full_numbers',
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data tersedia",
                zeroRecords: "Data tidak ditemukan",
                emptyTable: "Belum ada data lapangan",
                paginate: {
                    first: "‹‹",
                    last: "››",
                    next: "›",
                    previous: "‹"
                }
            }
        });
    });
</script>

@endsection