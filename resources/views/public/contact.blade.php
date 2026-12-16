<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Lapanganyuk</title>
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

        .contact-hero {
            padding: 75px 0;
            background: linear-gradient(120deg, var(--deep-blue), var(--teal-blue));
            color: white;
            text-align: center;
        }

        .contact-card {
            height: 100%;
            padding: 28px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 6px 20px rgba(20,61,96,.07);
        }

        .contact-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
            border-radius: 12px;
            background: var(--light-lime);
            color: var(--deep-blue);
            font-size: 22px;
            font-weight: 700;
        }

        .contact-card h5 {
            font-weight: 700;
        }

        .contact-card p {
            color: #667788;
            margin-bottom: 0;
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
                <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About Us</a></li>
                <li class="nav-item"><a class="nav-link active" href="{{ route('contact') }}">Contact Us</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.login') }}">Login Admin</a></li>
            </ul>
        </div>
    </div>
</nav>

<section class="contact-hero">
    <div class="container">
        <h1 class="fw-bold">Hubungi Kami</h1>
        <p class="lead mb-0">
            Kami siap membantu menemukan fasilitas olahraga yang kamu butuhkan.
        </p>
    </div>
</section>

<main class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Informasi Kontak</h2>
        <p class="text-secondary">
            Hubungi tim Lapanganyuk melalui informasi berikut.
        </p>
    </div>

    <div class="row g-4">
        <div class="col-md-6 col-lg-3">
            <div class="contact-card">
                <div class="contact-icon">@</div>
                <h5>Email</h5>
                <p>info@lapanganyuk.test</p>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="contact-card">
                <div class="contact-icon">☎</div>
                <h5>Telepon</h5>
                <p>+62 812-0000-0000</p>
                <small class="text-secondary">Nomor contoh untuk tampilan tugas.</small>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="contact-card">
                <div class="contact-icon">⌖</div>
                <h5>Alamat Kantor</h5>
                <p>Jl. Raya Bogor No. 00, Cibinong, Kabupaten Bogor, Jawa Barat.</p>
                <small class="text-secondary">Alamat fiktif untuk contoh proyek.</small>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="contact-card">
                <div class="contact-icon">◷</div>
                <h5>Jam Operasional</h5>
                <p>Senin–Sabtu</p>
                <p>08.00–17.00 WIB</p>
            </div>
        </div>
    </div>

    <div class="text-center mt-5 p-4 rounded-4 bg-white shadow-sm">
        <h4 class="fw-bold">Ada Pertanyaan?</h4>
        <p class="text-secondary mb-0">
            Tim Lapanganyuk siap memberikan informasi mengenai fasilitas
            dan daftar lapangan olahraga yang tersedia.
        </p>
    </div>
</main>

<footer class="py-4 text-center">
    © 2026 Lapanganyuk. All Rights Reserved.
</footer>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>