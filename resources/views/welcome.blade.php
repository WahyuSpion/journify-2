<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#12372A">
    <title>Journify - Jurnal Mengajar Digital</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="landing-page">
    <header class="landing-nav">
        <a class="brand" href="{{ route('login') }}" aria-label="Journify">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M7 3.75h7.5A2.5 2.5 0 0 1 17 6.25V20H7A2 2 0 0 1 5 18V5.75A2 2 0 0 1 7 3.75Z"/><path d="M17 8h2v12h-2"/><path d="M9 8h4M9 11.5h4M9 15h3"/></svg>
            </span>
            <span>Journify</span>
        </a>

        <nav class="nav-links" aria-label="Navigasi utama">
            <a href="#fitur">Fitur</a>
            <a href="#cara-kerja">Cara Kerja</a>
        </nav>

        <a class="nav-login" href="{{ route('login') }}">Masuk</a>
    </header>

    <main>
        <section class="hero">
            <div class="hero-copy">
                <div class="eyebrow">
                    <span class="eyebrow-dot"></span>
                    Jurnal mengajar untuk sekolah modern
                </div>

                <h1>Catat pembelajaran,<br><em>bangun perkembangan.</em></h1>

                <p class="hero-description">
                    Kelola jurnal mengajar setiap hari dengan lebih rapi, cepat, dan terstruktur dalam satu ruang kerja digital.
                </p>

                <div class="hero-actions">
                    <a class="button button-primary" href="{{ route('login') }}">
                        Mulai Sekarang
                        <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M4 10h11M11 6l4 4-4 4"/></svg>
                    </a>
                    <a class="button button-secondary" href="#cara-kerja">Lihat Cara Kerja</a>
                </div>

                <div class="trust-row" aria-label="Keunggulan aplikasi">
                    <span><svg viewBox="0 0 20 20"><path d="m5 10 3 3 7-7"/></svg> Mudah digunakan</span>
                    <span><svg viewBox="0 0 20 20"><path d="m5 10 3 3 7-7"/></svg> Data terorganisir</span>
                </div>
            </div>

            <div class="hero-visual" aria-label="Pratinjau aplikasi Journify">
                <div class="visual-glow"></div>
                <div class="preview-card">
                    <div class="preview-topbar">
                        <div class="preview-brand">
                            <span class="mini-mark"><svg viewBox="0 0 24 24"><path d="M7 4h8a3 3 0 0 1 3 3v13H7a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3Z"/><path d="M8 9h6M8 13h6M8 17h4"/></svg></span>
                            <strong>Journify</strong>
                        </div>
                        <span class="avatar">AR</span>
                    </div>

                    <div class="preview-body">
                        <div class="preview-heading">
                            <div>
                                <span>Selamat datang kembali</span>
                                <h2>Jurnal Mengajar</h2>
                            </div>
                            <button type="button" tabindex="-1">+ Tambah Jurnal</button>
                        </div>

                        <div class="preview-table">
                            <div class="table-header">
                                <span>Tanggal</span><span>Kelas</span><span>Mata Pelajaran</span><span>Status</span>
                            </div>
                            <div class="table-row">
                                <span>15 Des 2026</span><span>VII A</span><span>Matematika</span><span class="status">Tersimpan</span>
                            </div>
                            <div class="table-row">
                                <span>14 Des 2026</span><span>VIII B</span><span>Bahasa Indonesia</span><span class="status">Tersimpan</span>
                            </div>
                            <div class="table-row">
                                <span>13 Des 2026</span><span>IX C</span><span>IPA</span><span class="status">Tersimpan</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="floating-card floating-card-left">
                    <span class="floating-icon">
                        <svg viewBox="0 0 20 20"><path d="M10 2.5a7.5 7.5 0 1 1-4.9 13.15M10 2.5v7.5l5 3"/></svg>
                    </span>
                    <div><strong>Hari ini</strong><small>Jurnal telah diperbarui</small></div>
                </div>

                <div class="floating-card floating-card-right">
                    <span class="floating-icon floating-icon-green">
                        <svg viewBox="0 0 20 20"><path d="m5 10 3 3 7-7"/></svg>
                    </span>
                    <div><strong>Terorganisir</strong><small>Semua data tersimpan</small></div>
                </div>
            </div>
        </section>

        <section class="features" id="fitur">
            <article>
                <span class="feature-number">01</span>
                <h2>Pencatatan Cepat</h2>
                <p>Masukkan kegiatan dan materi pembelajaran dalam beberapa langkah sederhana.</p>
            </article>
            <article>
                <span class="feature-number">02</span>
                <h2>Riwayat Teratur</h2>
                <p>Temukan jurnal berdasarkan tanggal, kelas, guru, maupun mata pelajaran.</p>
            </article>
            <article>
                <span class="feature-number">03</span>
                <h2>Pantau Aktivitas</h2>
                <p>Lihat perkembangan pembelajaran secara ringkas melalui satu tampilan.</p>
            </article>
        </section>

        <section class="how-it-works" id="cara-kerja">
            <div>
                <span class="section-label">Cara kerja</span>
                <h2>Satu proses, catatan selesai.</h2>
            </div>
            <ol>
                <li><span>1</span> Masuk ke akun Journify</li>
                <li><span>2</span> Isi detail jurnal mengajar</li>
                <li><span>3</span> Simpan dan pantau riwayat</li>
            </ol>
        </section>
    </main>
</body>
</html>
