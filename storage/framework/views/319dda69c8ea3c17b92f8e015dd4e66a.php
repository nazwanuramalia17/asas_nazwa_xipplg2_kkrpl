<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPLG - SMK Negeri 4 Tasikmalaya</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }

        body {
            background-color: #ffffff;
            color: #153969;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Header / Navbar */
        header {
            background-color: #153969;
            color: white;
            padding: 16px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-text h2 {
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 0.5px;
            line-height: 1.2;
        }

        .brand-text p {
            font-size: 11px;
            color: #e2e8f0;
        }

        nav {
            display: flex;
            gap: 32px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: opacity 0.2s;
        }

        nav a:hover {
            opacity: 0.8;
        }

        /* Main Container */
        .main-wrapper {
            max-width: 960px;
            width: 100%;
            margin: 24px auto;
            padding: 0 20px;
            display: flex;
            flex-direction: column;
            gap: 20px;
            flex-grow: 1;
        }

        /* Section 1: Hero Banner */
        .hero-card {
            background-color: #A4C2E0;
            padding: 40px 45px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 30px;
        }

        .hero-content {
            max-width: 460px;
        }

        .hero-content h1 {
            font-size: 28px;
            font-weight: 800;
            color: #153969;
            line-height: 1.2;
            margin-bottom: 6px;
        }

        .hero-content .subtitle {
            font-size: 16px;
            font-weight: 700;
            color: #153969;
            margin-bottom: 18px;
        }

        .hero-content .desc {
            font-size: 14px;
            color: #153969;
            line-height: 1.5;
            font-weight: 500;
        }

        .hero-image img {
            width: 310px;
            height: 200px;
            object-fit: cover;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            display: block;
        }

        /* Section 2: Tentang Jurusan */
        .about-card {
            background-color: #A4C2E0;
            padding: 30px 45px;
            display: flex;
            align-items: center;
            gap: 35px;
        }

        .about-icon-circle {
            width: 115px;
            height: 115px;
            background-color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        .about-content {
            flex-grow: 1;
        }

        .about-header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 12px;
        }

        .about-header h2 {
            font-size: 16px;
            font-weight: 700;
            color: #153969;
        }

        .about-content p {
            font-size: 13.5px;
            color: #153969;
            line-height: 1.5;
            max-width: 540px;
            margin: 0 auto;
        }

        /* Section 3: Informasi Cepat */
        .quick-card {
            background-color: #A4C2E0;
            padding: 25px 45px 35px 45px;
        }

        .quick-header {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }

        .quick-header h2 {
            font-size: 16px;
            font-weight: 700;
            color: #153969;
        }

        .quick-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 28px;
        }

        .quick-item {
            background-color: #ffffff;
            border-radius: 16px;
            padding: 26px 15px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 16px;
            text-decoration: none;
            color: #153969;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.08);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .quick-item:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.14);
        }

        .quick-item span {
            font-size: 14px;
            font-weight: 700;
        }

        /* Footer */
        footer {
            background-color: #153969;
            color: white;
            padding: 18px 40px 12px 40px;
            margin-top: 20px;
        }

        .footer-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .social-icons {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .social-icons a {
            color: white;
            display: flex;
            align-items: center;
            transition: opacity 0.2s;
        }

        .social-icons a:hover {
            opacity: 0.75;
        }

        .footer-bottom {
            text-align: center;
            font-size: 11px;
            color: #cbd5e1;
        }

        /* Responsif untuk layar kecil / HP */
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                gap: 15px;
                padding: 15px 20px;
            }
            .hero-card {
                flex-direction: column;
                padding: 25px;
                text-align: center;
            }
            .hero-image img {
                width: 100%;
                height: auto;
            }
            .about-card {
                flex-direction: column;
                padding: 25px;
                text-align: center;
            }
            .quick-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- 1. BAGIAN ATAS (NAVBAR): Ubah link href di sini -->
    <header>
        <div class="brand">
            <div class="brand-logo">
                <svg width="36" height="36" viewBox="0 0 40 40" fill="none">
                    <path d="M6 6H16V34H6V6Z" fill="#00A896"/>
                    <path d="M16 6H26C31.5228 6 36 10.4772 36 16C36 21.5228 31.5228 26 26 26H16V6Z" fill="#38BDF8" fill-opacity="0.85"/>
                </svg>
            </div>
            <div class="brand-text">
                <h2>PPLG</h2>
                <p>SMK Negeri 4 Tasikmalaya</p>
            </div>
        </div>
        <nav>
            <a href="/">Beranda</a>
            <a href="/dg">Data Guru</a>
            <a href="/mp">Mata Pelajaran</a>
        </nav>
    </header>

    <!-- Konten Utama -->
    <main class="main-wrapper">

        <!-- Hero Section -->
        <section id="beranda" class="hero-card">
            <div class="hero-content">
                <h1>Selamat Datang di<br>Jurusan PPLG</h1>
                <div class="subtitle">SMKN 4 Tasikmalaya</div>
                <p class="desc">
                    Mengembangkan potensi di bidang Pemrograman, Website, dan Teknologi Digital untuk masa depan yang lebih baik.
                </p>
            </div>
            <div class="hero-image">
                <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=600&q=80" alt="Laptop Coding PPLG">
            </div>
        </section>

        <!-- Tentang Jurusan Section -->
        <section id="tentang" class="about-card">
            <div class="about-icon-circle">
                <svg width="62" height="62" viewBox="0 0 64 64" fill="none" stroke="#153969" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="8" y="14" width="38" height="28" rx="3"/>
                    <line x1="20" y1="48" x2="34" y2="48"/>
                    <line x1="27" y1="42" x2="27" y2="48"/>
                    <polyline points="21 24 16 28 21 32"/>
                    <polyline points="33 24 38 28 33 32"/>
                    <line x1="29" y1="22" x2="25" y2="34"/>
                    <circle cx="48" cy="20" r="5" fill="#A4C2E0"/>
                    <path d="M48 12v2M48 26v2M40 20h2M54 20h2M42.3 14.3l1.4 1.4M52.3 24.3l1.4 1.4M53.7 14.3l-1.4 1.4M43.7 24.3l-1.4 1.4"/>
                </svg>
            </div>
            <div class="about-content">
                <div class="about-header">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#153969" stroke-width="2">
                        <rect x="3" y="4" width="18" height="16" rx="2"/>
                        <line x1="7" y1="9" x2="17" y2="9"/>
                        <line x1="7" y1="13" x2="17" y2="13"/>
                        <line x1="7" y1="17" x2="13" y2="17"/>
                    </svg>
                    <h2>Tentang Jurusan</h2>
                </div>
                <p>
                    PPLG (Pengembangan Perangkat Lunak dan Gim) adalah jurusan yang berfokus pada pengembangan aplikasi, website, dan game dengan teknologi terkini.
                </p>
            </div>
        </section>

        <!-- 2. BAGIAN BAWAH (INFORMASI CEPAT): Ubah link href di 3 kotak ini -->
        <section class="quick-card">
            <div class="quick-header">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="#153969">
                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                </svg>
                <h2>Informasi Cepat</h2>
            </div>

            <div class="quick-grid">
                <!-- Card 1: Mengarah ke Tentang Jurusan di halaman ini -->
                <a href="#tentang" class="quick-item">
                    <svg width="64" height="64" viewBox="0 0 64 64" fill="none" stroke="#111111" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="10" y="12" width="44" height="34" rx="3"/>
                        <line x1="10" y1="21" x2="54" y2="21"/>
                        <circle cx="16" cy="16.5" r="1" fill="#111"/>
                        <circle cx="21" cy="16.5" r="1" fill="#111"/>
                        <polyline points="26 30 21 34 26 38"/>
                        <polyline points="38 30 43 34 38 38"/>
                    </svg>
                    <span>Tentang Jurusan</span>
                </a>

                <!-- Card 2: Mengarah ke file guru.html -->
                <a href="guru.html" class="quick-item">
                    <svg width="64" height="64" viewBox="0 0 64 64" fill="#111111">
                        <polygon points="32,10 18,16 32,22 46,16"/>
                        <rect x="25" y="21" width="14" height="4"/>
                        <circle cx="32" cy="31" r="6"/>
                        <path d="M20 50c0-6.6 5.4-12 12-12s12 5.4 12 12H20z"/>
                        <circle cx="17" cy="34" r="4.5"/>
                        <path d="M9 50c0-4.4 3.6-8 8-8 2.1 0 4 .8 5.4 2.1-2.1 1.6-3.4 3.6-3.4 5.9H9z"/>
                        <circle cx="47" cy="34" r="4.5"/>
                        <path d="M55 50c0-4.4-3.6-8-8-8-2.1 0-4 .8-5.4 2.1 2.1 1.6 3.4 3.6 3.4 5.9h10z"/>
                    </svg>
                    <span>Data Guru</span>
                </a>

                <!-- Card 3: Mengarah ke file mapel.html -->
                <a href="mapel.html" class="quick-item">
                    <svg width="64" height="64" viewBox="0 0 64 64" fill="none" stroke="#111111" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M32 18c-5-4-14-4-20-2v32c6-2 15-2 20 2 5-4 14-4 20-2V16c-6-2-15-2-20 2z"/>
                        <line x1="32" y1="18" x2="32" y2="50"/>
                        <line x1="18" y1="24" x2="26" y2="24"/>
                        <line x1="18" y1="31" x2="26" y2="31"/>
                        <line x1="18" y1="38" x2="26" y2="38"/>
                    </svg>
                    <span>Mata Pelajaran</span>
                </a>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-top">
            <div class="brand">
                <div class="brand-logo">
                    <svg width="32" height="32" viewBox="0 0 40 40" fill="none">
                        <path d="M6 6H16V34H6V6Z" fill="#00A896"/>
                        <path d="M16 6H26C31.5228 6 36 10.4772 36 16C36 21.5228 31.5228 26 26 26H16V6Z" fill="#38BDF8" fill-opacity="0.85"/>
                    </svg>
                </div>
                <div class="brand-text">
                    <h2 style="font-size: 14px;">PPLG</h2>
                    <p style="font-size: 10px;">SMK Negeri 4 Tasikmalaya</p>
                </div>
            </div>

            <div class="social-icons">
                <a href="#" aria-label="YouTube">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="white">
                        <path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.4 31.4 0 0 0 0 12a31.4 31.4 0 0 0<?php /**PATH C:\laragon\www\laravel_asas_nazwa_xipplg2_kkrpl\resources\views/dashboard.blade.php ENDPATH**/ ?>