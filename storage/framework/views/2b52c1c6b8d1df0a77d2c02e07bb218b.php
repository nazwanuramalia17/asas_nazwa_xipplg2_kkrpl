<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru - PPLG SMKN 4 Tasikmalaya</title>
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

        /* Hero / Sub-header Data Guru */
        .page-banner {
            background-color: #A4C2E0;
            padding: 35px 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 40px;
        }

        .banner-circle {
            width: 140px;
            height: 140px;
            background-color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.08);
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

        /* Main Container */
        .main-wrapper {
            max-width: 960px;
            width: 100%;
            margin: 30px auto;
            padding: 0 20px;
            flex-grow: 1;
        }

        /* Toolbar: Daftar Guru & Search */
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 15px;
        }

        .toolbar-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 18px;
            font-weight: 800;
            color: #111111;
        }

        .search-box {
            position: relative;
            width: 280px;
        }

        .search-box input {
            width: 100%;
            padding: 9px 38px 9px 16px;
            border-radius: 20px;
            border: 1px solid #cbd5e1;
            background-color: #f1f5f9;
            font-size: 13px;
            color: #334155;
            outline: none;
        }

        .search-box input:focus {
            border-color: #153969;
            background-color: #ffffff;
        }

        .search-box svg {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #475569;
        }

        .grid-wrapper {
            background-color: #A4C2E0;
            border-radius: 24px;
            padding: 32px;
        }

        .guru-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .guru-card {
            background-color: #153969;
            border-radius: 22px;
            padding: 24px 18px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            color: white;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.12);
            transition: transform 0.2s;
        }

        .guru-card:hover {
            transform: translateY(-4px);
        }

        .avatar-circle {
            width: 68px;
            height: 68px;
            background-color: #ffffff;
            color: #153969;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 16px;
        }

        .guru-info {
            width: 100%;
            text-align: left;
            margin-bottom: 14px;
            padding: 0 4px;
        }

        .guru-name {
            font-size: 12.5px;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 2px;
        }

        .guru-code {
            font-size: 11px;
            color: #cbd5e1;
            margin-bottom: 6px;
        }

        .guru-nip {
            font-size: 11.5px;
            font-weight: 600;
            color: #ffffff;
        }

        .mapel-pill {
            background-color: #cbd5e1;
            color: #111111;
            width: 100%;
            padding: 7px 10px;
            border-radius: 12px;
            font-size: 11.5px;
            font-weight: 700;
            margin-top: auto;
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
        @media (max-width: 820px) {
            .guru-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 560px) {
            header {
                flex-direction: column;
                gap: 12px;
            }
            .page-banner {
                flex-direction: column;
                text-align: center;
                gap: 16px;
            }
            .toolbar {
                flex-direction: column;
                align-items: stretch;
            }
            .search-box {
                width: 100%;
            }
            .guru-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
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
            <a href="/mp">Mata Pelajaran</a>
        </nav>
    </header>
    <section class="page-banner">
        <div class="banner-circle">
            <svg width="84" height="84" viewBox="0 0 64 64" fill="#111111">
                <polygon points="32,10 18,16 32,22 46,16"/>
                <rect x="25" y="21" width="14" height="4"/>
                <circle cx="32" cy="31" r="6"/>
                <path d="M20 50c0-6.6 5.4-12 12-12s12 5.4 12 12H20z"/>
                <circle cx="17" cy="34" r="4.5"/>
                <path d="M9 50c0-4.4 3.6-8 8-8 2.1 0 4 .8 5.4 2.1-2.1 1.6-3.4 3.6-3.4 5.9H9z"/>
                <circle cx="47" cy="34" r="4.5"/>
                <path d="M55 50c0-4.4-3.6-8-8-8-2.1 0-4 .8-5.4 2.1 2.1 1.6 3.4 3.6 3.4 5.9h10z"/>
            </svg>
        </div>
        <div class="banner-title">
            <h1>Data Guru</h1>
            <p>Jurusan PPLG</p>
        </div>
    </section>
    <main class="main-wrapper">
        <div class="toolbar">
            <div class="toolbar-title">
                <svg width="24" height="24" viewBox="0 0 64 64" fill="#111111">
                    <polygon points="32,10 18,16 32,22 46,16"/>
                    <rect x="25" y="21" width="14" height="4"/>
                    <circle cx="32" cy="31" r="6"/>
                    <path d="M20 50c0-6.6 5.4-12 12-12s12 5.4 12 12H20z"/>
                    <circle cx="17" cy="34" r="4.5"/>
                    <path d="M9 50c0-4.4 3.6-8 8-8 2.1 0 4 .8 5.4 2.1-2.1 1.6-3.4 3.6-3.4 5.9H9z"/>
                    <circle cx="47" cy="34" r="4.5"/>
                    <path d="M55 50c0-4.4-3.6-8-8-8-2.1 0-4 .8-5.4 2.1 2.1 1.6 3.4 3.6 3.4 5.9h10z"/>
                </svg>
                <span>Daftar Guru</span>
            </div>

            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Cari nama guru...">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
            </div>
        </div>
        <div class="grid-wrapper">
            <div class="guru-grid" id="guruGrid">
                <div class="guru-card">
                    <div class="avatar-circle">LD</div>
                    <div class="guru-info">
                        <div class="guru-name">Lisye Diana Inggrliani</div>
                        <div class="guru-code">KG001</div>
                        <div class="guru-nip">NIP : 19977553427970</div>
                    </div>
                    <div class="mapel-pill">Mata Pelajaran Pilihan</div>
                </div>

                <!-- Kartu 2 -->
                <div class="guru-card">
                    <div class="avatar-circle">AM</div>
                    <div class="guru-info">
                        <div class="guru-name">Andi Mohhammad Permadi</div>
                        <div class="guru-code">KG002</div>
                        <div class="guru-nip">NIP : 19977553427970</div>
                    </div>
                    <div class="mapel-pill">Design Figma</div>
                </div>

                <!-- Kartu 3 -->
                <div class="guru-card">
                    <div class="avatar-circle">S</div>
                    <div class="guru-info">
                        <div class="guru-name">Suminar</div>
                        <div class="guru-code">KG003</div>
                        <div class="guru-nip">NIP : 19977553427970</div>
                    </div>
                    <div class="mapel-pill">Laporan BRD</div>
                </div>

                <!-- Kartu 4 -->
                <div class="guru-card">
                    <div class="avatar-circle">BA</div>
                    <div class="guru-info">
                        <div class="guru-name">Bintang Anugrahing Widhi</div>
                        <div class="guru-code">KG004</div>
                        <div class="guru-nip">NIP : 19977553427970</div>
                    </div>
                    <div class="mapel-pill">Laravel</div>
                </div>

                <!-- Kartu 5 -->
                <div class="guru-card">
                    <div class="avatar-circle">A</div>
                    <div class="guru-info">
                        <div class="guru-name">Adi</div>
                        <div class="guru-code">KG005</div>
                        <div class="guru-nip">NIP : 19977553427970</div>
                    </div>
                    <div class="mapel-pill">Front end & Back end</div>
                </div>

                <!-- Kartu 6 -->
                <div class="guru-card">
                    <div class="avatar-circle">DN</div>
                    <div class="guru-info">
                        <div class="guru-name">Deni Nurul</div>
                        <div class="guru-code">KG006</div>
                        <div class="guru-nip">NIP : 19977553427970</div>
                    </div>
                    <div class="mapel-pill">Database</div>
                </div>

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

    <script>
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const keyword = this.value.toLowerCase();
            const cards = document.querySelectorAll('.guru-card');
            
            cards.forEach(card => {
                const text = card.textContent.toLowerCase();
                card.style.display = text.includes(keyword) ? 'flex' : 'none';
            });
        });
    </script>

</body>
</html><?php /**PATH C:\laragon\www\laravel_asas_nazwa_xipplg2_kkrpl\resources\views/dataguru.blade.php ENDPATH**/ ?>