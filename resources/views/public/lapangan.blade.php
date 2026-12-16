<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Lapangan | Lapanganyuk</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <style>
        :root {
            --deep-blue: #143D60;
            --teal-blue: #27667B;
            --soft-green: #A0C878;
            --light-lime: #DDEB9D;
            --page-bg: #f7faef;
        }

        body {
            background: var(--page-bg);
            color: var(--deep-blue);
        }

        .navbar,
        footer {
            background: var(--deep-blue);
        }

        .navbar {
            padding: 18px 0;
        }

        .navbar-brand {
            color: white;
            font-size: 25px;
            letter-spacing: 1px;
        }

        .navbar-brand:hover,
        .nav-link:hover,
        .nav-link.active {
            color: var(--light-lime);
        }

        .nav-link {
            color: white;
            margin-left: 15px;
            font-weight: 500;
        }

        .navbar-toggler {
            border-color: rgba(255,255,255,.5);
        }

        .navbar-toggler-icon {
            filter: brightness(0) invert(1);
        }

        .field-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            transition: .3s;
        }

        .field-card:hover {
            transform: translateY(-5px);
        }

        .field-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .field-card .badge {
            background: var(--soft-green);
            color: var(--deep-blue);
            padding: 6px 10px;
            font-size: 12px;
        }

        .field-status {
            margin-top: 4px;
            margin-bottom: 10px;
        }

        .btn-detail {
            display: block;
            width: 100%;
            margin-top: 8px;
            padding: 10px;
            background: var(--soft-green);
            color: var(--deep-blue);
            border-radius: 8px;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            transition: .3s;
        }

        .btn-detail:hover {
            background: var(--deep-blue);
            color: white;
        }

        footer {
            color: white;
        }

        @media (max-width: 768px) {
            .nav-link {
                margin-left: 0;
                padding: 10px 0;
            }

            .field-image {
                height: 200px;
            }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            LAPANGANYUK
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('lapangan.index') }}">
                        Daftar Lapangan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('about') }}">About Us</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('contact') }}">Contact Us</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.login') }}">
                        Login Admin
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold">Daftar Lapangan Olahraga</h1>
        <p class="text-secondary">
            Pilih fasilitas olahraga sesuai kebutuhanmu.
        </p>
    </div>

    <div class="row g-4">
        @forelse ($lapangans as $lapangan)
            <div class="col-md-4">
                <div class="card field-card shadow-sm h-100">
                    <img
                        src="{{ route('lapangan.gambar', basename($lapangan->gambar)) }}"
                        class="field-image"
                        alt="{{ $lapangan->nama_lapangan }}"
                    >

                    <div class="card-body d-flex flex-column">
                        <h5 class="fw-bold">
                            {{ $lapangan->nama_lapangan }}
                        </h5>

                        <p class="mb-1">
                            Jenis: {{ $lapangan->jenis }}
                        </p>

                        <p class="mb-2">
                            Lokasi: {{ $lapangan->lokasi }}
                        </p>

                        <div class="field-status">
                            <span class="badge rounded-pill">
                                {{ $lapangan->kondisi }}
                            </span>
                        </div>

                        <a
                            href="{{ route('lapangan.show', $lapangan->id_lapangan) }}"
                            class="btn-detail"
                        >
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <h5>Belum ada data lapangan.</h5>
                <p class="text-secondary">
                    Silakan kunjungi kembali nanti.
                </p>
            </div>
        @endforelse
    </div>
</main>

<footer class="py-4 text-center">
    © 2026 Lapanganyuk. All Rights Reserved.
</footer>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>