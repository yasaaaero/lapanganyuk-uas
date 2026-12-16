@extends('layouts.admin')

@section('title', 'Edit Lapangan')

@section('content')

<div class="admin-heading">
    <h1>Edit Lapangan</h1>
    <p class="text-secondary mb-0">
        Perbarui informasi lapangan olahraga Lapanganyuk.
    </p>
</div>

<div class="card admin-card">
    <div class="card-body p-4">

        <form action="{{ route('admin.lapangans.update', $lapangan->id_lapangan) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label fw-semibold">Gambar Lapangan</label>

                <div class="mb-3">
                    <img
                        src="{{ asset('storage/' . $lapangan->gambar) }}"
                        alt="{{ $lapangan->nama_lapangan }}"
                        width="180"
                        height="120"
                        class="rounded"
                        style="object-fit: cover;"
                    >
                </div>

                <input
                    type="file"
                    name="gambar"
                    class="form-control"
                    accept="image/*"
                >

                <small class="text-secondary">
                    Kosongkan jika tidak ingin mengganti gambar.
                </small>

                @error('gambar')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Lapangan</label>

                <input
                    type="text"
                    name="nama_lapangan"
                    class="form-control"
                    value="{{ old('nama_lapangan', $lapangan->nama_lapangan) }}"
                    required
                >

                @error('nama_lapangan')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Jenis Olahraga</label>

                <select name="jenis" class="form-select" required>
                    <option value="">Pilih Jenis Olahraga</option>
                    @foreach (['Futsal', 'Basket', 'Badminton', 'Tenis', 'Voli', 'Sepak Bola', 'Padel'] as $jenis)
                        <option
                            value="{{ $jenis }}"
                            {{ old('jenis', $lapangan->jenis) == $jenis ? 'selected' : '' }}
                        >
                            {{ $jenis }}
                        </option>
                    @endforeach
                </select>

                @error('jenis')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Lokasi Lapangan</label>

                <input
                    type="text"
                    name="lokasi"
                    class="form-control"
                    value="{{ old('lokasi', $lapangan->lokasi) }}"
                    required
                >

                @error('lokasi')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Kondisi Lapangan</label>

                <select name="kondisi" class="form-select" required>
                    <option value="">Pilih Kondisi</option>
                    @foreach (['Baik', 'Perbaikan', 'Tidak Aktif'] as $kondisi)
                        <option
                            value="{{ $kondisi }}"
                            {{ old('kondisi', $lapangan->kondisi) == $kondisi ? 'selected' : '' }}
                        >
                            {{ $kondisi }}
                        </option>
                    @endforeach
                </select>

                @error('kondisi')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Deskripsi Lapangan</label>

                <textarea
                    name="deskripsi"
                    class="form-control"
                    rows="5"
                    placeholder="Jelaskan fasilitas, ukuran, kapasitas, dan informasi lapangan lainnya..."
                >{{ old('deskripsi', $lapangan->deskripsi) }}</textarea>

                @error('deskripsi')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-green">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.lapangans.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>

    </div>
</div>

@endsection