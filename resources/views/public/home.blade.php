<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lapanganyuk - Beranda</title>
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
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--page-bg);
            color: var(--deep-blue);
        }

        .navbar {
            background: var(--deep-blue);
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
            font-weight: 500;
            margin-left: 15px;
        }

        .navbar-toggler {
            border-color: rgba(255,255,255,.5);
        }

        .navbar-toggler-icon {
            filter: brightness(0) invert(1);
        }

        .hero {
            flex: 1;
            display: flex;
            align-items: center;
            min-height: 600px;
            padding: 90px 0;
            background: linear-gradient(120deg, var(--deep-blue), var(--teal-blue));
            color: white;
        }

        .hero h1 {
            max-width: 850px;
            font-size: 52px;
            font-weight: 800;
        }

        .hero p {
            max-width: 700px;
            color: #e5f0e7;
            font-size: 19px;
            line-height: 1.7;
        }

        .btn-main {
            display: inline-block;
            margin-top: 18px;
            padding: 14px 27px;
            border-radius: 10px;
            background: var(--light-lime);
            color: var(--deep-blue);
            font-weight: 700;
            text-decoration: none;
            transition: .3s;
        }

        .btn-main:hover {
            background: var(--soft-green);
            color: var(--deep-blue);
            transform: translateY(-2px);
        }

        footer {
            padding: 22px 15px;
            background: var(--deep-blue);
            color: white;
            text-align: center;
        }

        @media (max-width: 768px) {
            .hero {
                min-height: 520px;
                padding: 70px 0;
            }

            .hero h1 {
                font-size: 36px;
            }

            .hero p {
                font-size: 16px;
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
                    <a class="nav-link active" href="{{ route('home') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('lapangan.index') }}">Daftar Lapangan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('about') }}">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('contact') }}">Contact Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.login') }}">Login Admin</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <h1>Temukan Lapangan Olahraga Terbaik</h1>

        <p class="mt-3">
            Lapanganyuk membantu menemukan fasilitas olahraga yang sesuai
            dengan kebutuhan dan lokasi pilihanmu. Temukan tempat terbaik
            untuk bermain, berlatih, dan berolahraga bersama.
        </p>

        <a href="{{ route('lapangan.index') }}" class="btn-main">
            Lihat Daftar Lapangan
        </a>
    </div>
</section>

<footer>
    © 2026 Lapanganyuk. All Rights Reserved.
</footer>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>