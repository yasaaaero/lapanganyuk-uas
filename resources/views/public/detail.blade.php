
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $lapangan->nama_lapangan }} | Lapanganyuk</title>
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
            min-height: 100vh;
            display: flex;
            flex-direction: column;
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

        .detail-section {
            flex: 1;
            display: flex;
            align-items: center;
        }

        .detail-card {
            background: white;
            border: none;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(20, 61, 96, .10);
        }

        .detail-image {
            width: 100%;
            height: 390px;
            object-fit: cover;
            border-radius: 12px;
        }

        .detail-title {
            color: var(--deep-blue);
            font-size: 30px;
            font-weight: 800;
        }

        .detail-description {
            color: #687987;
            line-height: 1.8;
            white-space: pre-line;
        }

        .detail-info {
            padding: 12px 0;
            border-bottom: 1px solid #e9eee3;
        }

        .status-badge {
            display: inline-block;
            padding: 7px 16px;
            border-radius: 20px;
            background: var(--soft-green);
            color: var(--deep-blue);
            font-weight: 600;
        }

        .btn-back {
            display: inline-block;
            padding: 10px 22px;
            background: var(--deep-blue);
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: .3s;
        }

        .btn-back:hover {
            background: var(--teal-blue);
            color: white;
        }

        footer {
            color: white;
        }

        @media (max-width: 768px) {
            .detail-image {
                height: 250px;
            }

            .detail-title {
                font-size: 24px;
            }

            .nav-link {
                margin-left: 0;
                padding: 10px 0;
            }

            .detail-section {
                padding-top: 30px;
                padding-bottom: 30px;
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
                    <a class="nav-link" href="{{ route('lapangan.index') }}">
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

<main class="detail-section container py-5">
    <div class="card detail-card w-100">
        <div class="card-body p-4 p-lg-5">
            <div class="row align-items-center g-5">

                <div class="col-lg-6">
                    <img
                        src="{{ route('lapangan.gambar', basename($lapangan->gambar)) }}"
                        alt="{{ $lapangan->nama_lapangan }}"
                        class="detail-image"
                    >
                </div>

                <div class="col-lg-6">
                    <span class="status-badge">
                        {{ $lapangan->kondisi }}
                    </span>

                    <h1 class="detail-title mt-3">
                        {{ $lapangan->nama_lapangan }}
                    </h1>

                    <p class="detail-description">
                        {{ $lapangan->deskripsi ?: 'Informasi deskripsi lapangan belum tersedia.' }}
                    </p>

                    <div class="detail-info">
                        <strong>Jenis Olahraga</strong>
                        <p class="mb-0 mt-1">{{ $lapangan->jenis }}</p>
                    </div>

                    <div class="detail-info">
                        <strong>Lokasi Lapangan</strong>
                        <p class="mb-0 mt-1">{{ $lapangan->lokasi }}</p>
                    </div>

                    <div class="detail-info">
                        <strong>Kondisi Lapangan</strong>
                        <p class="mb-0 mt-1">{{ $lapangan->kondisi }}</p>
                    </div>

                    <a href="{{ route('lapangan.index') }}" class="btn-back mt-4">
                        ← Kembali ke Daftar Lapangan
                    </a>
                </div>

            </div>
        </div>
    </div>
</main>

<footer class="py-4 text-center">
    © 2026 Lapanganyuk. All Rights Reserved.
</footer>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>