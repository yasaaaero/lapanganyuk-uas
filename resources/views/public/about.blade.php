<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Lapanganyuk</title>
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

        .navbar, footer {
            background: var(--deep-blue);
        }

        .navbar {
            padding: 18px 0;
        }

        .navbar-brand {
            color: white;
            font-size: 25px;
            font-weight: 800;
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

        .about-hero {
            padding: 75px 0;
            background: linear-gradient(120deg, var(--deep-blue), var(--teal-blue));
            color: white;
            text-align: center;
        }

        .about-card {
            background: white;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(20,61,96,.08);
        }

        .about-icon {
            color: var(--teal-blue);
            font-size: 35px;
            font-weight: 800;
        }

        .feature-card {
            height: 100%;
            padding: 25px;
            border-radius: 14px;
            background: white;
            box-shadow: 0 5px 18px rgba(20,61,96,.06);
        }

        footer {
            color: white;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">LAPANGANYUK</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('lapangan.index') }}">Daftar Lapangan</a></li>
                <li class="nav-item"><a class="nav-link active" href="{{ route('about') }}">About Us</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact Us</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.login') }}">Login Admin</a></li>
            </ul>
        </div>
    </div>
</nav>

<section class="about-hero">
    <div class="container">
        <h1 class="fw-bold">Tentang Lapanganyuk</h1>
        <p class="lead mb-0">
            Temukan tempat terbaik untuk berolahraga dan beraktivitas.
        </p>
    </div>
</section>

<main class="container py-5">
    <div class="about-card mb-4">
        <h2 class="fw-bold mb-3">Siapa Kami?</h2>

        <p class="text-secondary">
            Lapanganyuk merupakan konsep platform penyedia informasi fasilitas
            olahraga yang membantu masyarakat menemukan lapangan sesuai
            kebutuhan dan lokasi. Kami menghadirkan informasi berbagai jenis
            lapangan, mulai dari futsal, basket, badminton, hingga padel
            dalam satu platform yang mudah digunakan.
        </p>

        <p class="text-secondary mb-0">
            Melalui Lapanganyuk, pengunjung dapat melihat informasi nama,
            jenis olahraga, lokasi, kondisi, dan gambar fasilitas lapangan
            sebelum menentukan pilihan.
        </p>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="feature-card">
                <div class="about-icon mb-3">01</div>
                <h4 class="fw-bold">Visi Kami</h4>
                <p class="text-secondary mb-0">
                    Menjadi platform informasi fasilitas olahraga yang mudah
                    diakses dan membantu masyarakat menjalani gaya hidup aktif.
                </p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="feature-card">
                <div class="about-icon mb-3">02</div>
                <h4 class="fw-bold">Misi Kami</h4>
                <p class="text-secondary mb-0">
                    Menyediakan informasi lapangan yang jelas, memudahkan
                    pencarian fasilitas olahraga, dan mendukung kegiatan
                    olahraga masyarakat.
                </p>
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