@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="admin-heading">
    <h1>Dashboard Admin</h1>
    <p class="text-secondary mb-0">
        Selamat datang kembali, {{ session('admin_name') }}!
    </p>
</div>

<div class="row g-4">

    <div class="col-md-6 col-xl-3">
        <div class="card admin-card h-100">
            <div class="card-body p-4">
                <p class="text-secondary mb-2">Total Lapangan</p>
                <h2 class="fw-bold">{{ $totalLapangan }}</h2>
                <p class="mb-0 text-secondary">Seluruh data lapangan</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card admin-card h-100">
            <div class="card-body p-4">
                <p class="text-secondary mb-2">Kondisi Baik</p>
                <h2 class="fw-bold text-success">{{ $lapanganBaik }}</h2>
                <p class="mb-0 text-secondary">Lapangan siap digunakan</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card admin-card h-100">
            <div class="card-body p-4">
                <p class="text-secondary mb-2">Dalam Perbaikan</p>
                <h2 class="fw-bold text-warning">{{ $lapanganPerbaikan }}</h2>
                <p class="mb-0 text-secondary">Lapangan sedang diperbaiki</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card admin-card h-100">
            <div class="card-body p-4">
                <p class="text-secondary mb-2">Tidak Aktif</p>
                <h2 class="fw-bold text-danger">{{ $lapanganTidakAktif }}</h2>
                <p class="mb-0 text-secondary">Lapangan tidak tersedia</p>
            </div>
        </div>
    </div>

</div>

<div class="card admin-card mt-4">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-2">Pengelolaan Lapangan</h5>

        <p class="text-secondary">
            Kelola informasi lapangan olahraga, mulai dari menambahkan
            data, memperbarui informasi, mengubah deskripsi, hingga
            menghapus data lapangan.
        </p>

        <a href="{{ route('admin.lapangans.index') }}" class="btn btn-green">
            Kelola Data Lapangan
        </a>
    </div>
</div>

@endsection