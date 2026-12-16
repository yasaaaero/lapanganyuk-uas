@extends('layouts.admin')

@section('title', 'Tambah Lapangan')

@section('content')

<div class="admin-heading">
    <h1>Tambah Lapangan</h1>
    <p class="text-secondary mb-0">
        Tambahkan informasi lapangan olahraga baru.
    </p>
</div>

<div class="card admin-card">
    <div class="card-body p-4">

        <form action="{{ route('admin.lapangans.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Gambar Lapangan</label>
                <input type="file" name="gambar" class="form-control" accept="image/*" required>
                @error('gambar')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Lapangan</label>
                <input type="text" name="nama_lapangan" class="form-control" value="{{ old('nama_lapangan') }}" placeholder="Contoh: Lapangan Futsal A" required>
                @error('nama_lapangan')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Jenis Olahraga</label>
                <select name="jenis" class="form-select" required>
                    <option value="">Pilih Jenis Olahraga</option>
                    <option value="Futsal" {{ old('jenis') == 'Futsal' ? 'selected' : '' }}>Futsal</option>
                    <option value="Basket" {{ old('jenis') == 'Basket' ? 'selected' : '' }}>Basket</option>
                    <option value="Badminton" {{ old('jenis') == 'Badminton' ? 'selected' : '' }}>Badminton</option>
                    <option value="Tenis" {{ old('jenis') == 'Tenis' ? 'selected' : '' }}>Tenis</option>
                    <option value="Voli" {{ old('jenis') == 'Voli' ? 'selected' : '' }}>Voli</option>
                    <option value="Sepak Bola" {{ old('jenis') == 'Sepak Bola' ? 'selected' : '' }}>Sepak Bola</option>
                    <option value="Padel" {{ old('jenis') == 'Padel' ? 'selected' : '' }}>Padel</option>
                </select>
                @error('jenis')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Lokasi</label>
                <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi') }}" placeholder="Contoh: Sawangan, Depok" required>
                @error('lokasi')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Kondisi Lapangan</label>
                <select name="kondisi" class="form-select" required>
                    <option value="">Pilih Kondisi</option>
                    <option value="Baik" {{ old('kondisi') == 'Baik' ? 'selected' : '' }}>Baik</option>
                    <option value="Perbaikan" {{ old('kondisi') == 'Perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                    <option value="Tidak Aktif" {{ old('kondisi') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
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
                >{{ old('deskripsi') }}</textarea>

                @error('deskripsi')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-green">
                    Simpan Lapangan
                </button>

                <a href="{{ route('admin.lapangans.index') }}" class="btn btn-secondary">
                    Batal
                </a>
            </div>

        </form>

    </div>
</div>

@endsection