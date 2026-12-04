<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mata Pelajaran - PPLG SMKN 4 Tasikmalaya</title>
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

        .brand-text h2 {
            font-size: 16px;
            font-weight: 700;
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

        /* Banner Mata Pelajaran */
        .page-banner {
            background-color: #A4C2E0;
            padding: 40px;
            display: flex;
            align-items: center;
            gap: 35px;
        }

        .banner-icon {
            width: 120px;
            height: 100px;
            background-color: #153969;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
        }

        .banner-title h1 {
            font-size: 32px;
            font-weight: 800;
            color: #153969;
            line-height: 1.1;
        }

        .banner-title p {
            font-size: 16px;
            font-weight: 700;
            color: #153969;
            margin-top: 4px;
        }

        /* Main Content */
        .main-wrapper {
            max-width: 960px;
            width: 100%;
            margin: 30px auto;
            padding: 0 20px;
            flex-grow: 1;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 18px;
            font-weight: 800;
            color: #111111;
            margin-bottom: 20px;
        }

        /* List Mata Pelajaran Style Figma */
        .mapel-container {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .mapel-card {
            background-color: #A4C2E0;
            border-radius: 12px;
            padding: 20px 30px;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .mapel-code {
            font-size: 18px;
            font-weight: 800;
            color: #153969;
            width: 140px;
        }

        .mapel-name {
            font-size: 18px;
            font-weight: 700;
            color: #153969;
        }

        /* Footer */
        footer {
            background-color: #153969;
            color: white;
            padding: 18px 40px 12px 40px;
            margin-top: 30px;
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
        }

        .footer-bottom {
            text-align: center;
            font-size: 11px;
            color: #cbd5e1;
        }

        /* Responsif */
        @media (max-width: 600px) {
            header {
                flex-direction: column;
                gap: 12px;
            }
            .page-banner {
                flex-direction: column;
                text-align: center;
            }
            .mapel-card {
                flex-direction: column;
                align-items: flex-start;
                gap: 6px;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <header>
        <div class="brand">
            <svg width="36" height="36" viewBox="0 0 40 40" fill="none">
                <path d="M6 6H16V34H6V6Z" fill="#00A896"/>
                <path d="M16 6H26C31.5228 6 36 10.4772 36 16C36 21.5228 31.5228 26 26 26H16V6Z" fill="#38BDF8" fill-opacity="0.85"/>
            </svg>
            <div class="brand-text">
                <h2>PPLG</h2>
                <p>SMK Negeri 4 Tasikmalaya</p>
            </div>
        </div>
        <nav>
            <a href="/">Beranda</a>
            <a href="/dg">Data Guru</a>
            <a href="/mp">Tentang</a>
        </nav>
    </header>

    <!-- Sub-header Banner -->
    <section class="page-banner">
        <div class="banner-icon">
            <!-- Ikon Buku Buku Biru Tua -->
            <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
            </svg>
        </div>
        <div class="banner-title">
            <h1>Mata Pelajaran</h1>
            <p>Jurusan PPLG</p>
        </div>
    </section>

    <!-- Konten Utama -->
    <main class="main-wrapper">

        <!-- Judul Bagian -->
        <div class="section-title">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#111111" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
            </svg>
            <span>Daftar Mata Pelajaran</span>
        </div>

        <!-- Daftar Mata Pelajaran (Sesuai Gambar Figma) -->
        <div class="mapel-container">
            <div class="mapel-card">
                <div class="mapel-code">KG001</div>
                <div class="mapel-name">Mata Pelajaran pilihan</div>
            </div>
            <div class="mapel-card">
                <div class="mapel-code">KG002</div>
                <div class="mapel-name">Design Figma</div>
            </div>
            <div class="mapel-card">
                <div class="mapel-code">KG003</div>
                <div class="mapel-name">Laporan BRD</div>
            </div>
            <div class="mapel-card">
                <div class="mapel-code">KG004</div>
                <div class="mapel-name">Laravel</div>
            </div>
            <div class="mapel-card">
                <div class="mapel-code">KG005</div>
                <div class="mapel-name">Front end & Back end</div>
            </div>
            <div class="mapel-card">
                <div class="mapel-code">KG006</div>
                <div class="mapel-name">Database</div>
            </div>
        </div>

    </main>

    <footer>
        <div class="footer-top">
            <div class="brand">
                <svg width="32" height="32" viewBox="0 0 40 40" fill="none">
                    <path d="M6 6H16V34H6V6Z" fill="#00A896"/>
                    <path d="M16 6H26C31.5228 6 36 10.4772 36 16C36 21.5228 31.5228 26 26 26H16V6Z" fill="#38BDF8" fill-opacity="0.85"/>
                </svg>
                <div class="brand-text">
                    <h2 style="font-size: 14px;">PPLG</h2>
                    <p style="font-size: 10px;">SMK Negeri 4 Tasikmalaya</p>
                </div>
            </div>

            <div class="social-icons">
                <a href="#" aria-label="YouTube">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="white">
                        <path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.4 31.4 0 0 0 0 12a31.4 31.4 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1A31.4 31.4 0 0 0 24 12a31.4 31.4 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/>
                    </svg>
                </a>
                <a href="#" aria-label="Instagram">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.2">
                        <rect x="2" y="2" width="20" height="20" rx="5"/>
                        <circle cx="12" cy="12" r="4.5"/>
                        <circle cx="17.5" cy="6.5" r="1" fill="white" stroke="none"/>
                    </svg>
                </a>
                <a href="#" aria-label="Website">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="2" y1="12" x2="22" y2="12"/>
                        <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                    </svg>
                </a>
            </div>
        </div>

        <div class="footer-bottom">
            &copy; 2026 Jurusan PPLG SMKN 4 Tasikmalaya. All Rights Reserved.
        </div>
    </footer>

</body>
</html><?php /**PATH C:\laragon\www\laravel_asas_nazwa_xipplg2_kkrpl\resources\views/mapel.blade.php ENDPATH**/ ?>