<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Journify</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-dark: #064e3b;
            --brand-primary: #0f766e;
            --brand-soft: #f0fdfa;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }

        .left-panel {
            background: linear-gradient(155deg, #065f46 0%, #0f766e 55%, #115e59 100%);
            color: #ffffff;
        }

        .logo-jf {
            width: 40px;
            height: 40px;
            background-color: #ffffff;
            color: #0f766e;
            border-radius: 10px;
            font-weight: 800;
            font-size: 1rem;
            letter-spacing: 0.04em;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .glass-pill {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #ecfdf5;
        }

        .feature-box {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 14px;
            padding: 14px;
            height: 100%;
            transition: transform 0.2s ease, background-color 0.2s ease;
        }

        .feature-box:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
        }

        .role-chip {
            border: 1px solid #cbd5e1;
            background-color: #ffffff;
            color: #334155;
            border-radius: 10px;
            padding: 8px 10px;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .role-chip.active,
        .role-chip:hover {
            border-color: var(--brand-primary);
            background-color: var(--brand-soft);
            color: var(--brand-dark);
        }

        .btn-brand {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
            color: #ffffff;
            font-weight: 600;
            padding: 11px 16px;
            border-radius: 10px;
        }

        .btn-brand:hover,
        .btn-brand:focus {
            background-color: var(--brand-dark);
            border-color: var(--brand-dark);
            color: #ffffff;
        }

        .form-control {
            padding: 10px 12px;
            border-radius: 10px;
            border-color: #cbd5e1;
        }

        .form-control:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 0.2rem rgba(15, 118, 110, 0.15);
        }

        .help-card {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 12px;
        }
    </style>
</head>
<body>
    <div class="container-fluid p-0 min-vh-100">
        <div class="row g-0 min-vh-100">
            <!-- Panel Kiri: Landing Page & Ringkasan Fitur -->
            <div class="col-lg-7 left-panel d-flex flex-column justify-content-between p-4 p-sm-5">
                <div>
                    <!-- Header dengan Logo JF -->
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4 mb-lg-5">
                        <div class="d-flex align-items-center gap-2">
                            <div class="logo-jf shadow-sm">JF</div>
                            <div>
                                <div class="fw-bold fs-6 lh-1">Journify</div>
                                <small style="font-size: 0.75rem; color: rgba(255,255,255,0.78);">Jurnal Mengajar Digital</small>
                            </div>
                        </div>

                        <span class="badge glass-pill rounded-pill px-3 py-2 fw-medium">
                            <i class="bi bi-check-circle-fill me-1"></i> Sistem Jurnal Terstruktur
                        </span>
                    </div>

                    <!-- Bagian Hero Landing -->
                    <div class="mb-4">
                        <span class="badge glass-pill rounded-pill px-3 py-2 mb-3">
                            Administrasi &amp; Monitoring Pembelajaran
                        </span>
                        <h1 class="fw-bold display-6 mb-3">
                            Sistem Informasi Administrasi &amp; Jurnal Mengajar Digital
                        </h1>
                        <p class="mb-0" style="max-width: 600px; color: rgba(255,255,255,0.86);">
                            Catat aktivitas pembelajaran harian, materi kelas, serta pantau riwayat dan rekap jurnal mengajar secara rapi dan terpusat.
                        </p>
                    </div>

                    <!-- 3 Kartu Fitur Utama -->
                    <div class="row g-3 my-4">
                        <div class="col-md-4">
                            <div class="feature-box">
                                <div class="mb-2 fs-5"><i class="bi bi-lightning-charge-fill"></i></div>
                                <div class="fw-bold mb-1">Input Kilat</div>
                                <div class="small" style="color: rgba(255,255,255,0.82);">
                                    Catat tanggal, kelas, dan materi pembelajaran dengan cepat.
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="feature-box">
                                <div class="mb-2 fs-5"><i class="bi bi-shield-check"></i></div>
                                <div class="fw-bold mb-1">Akses Berbasis Peran</div>
                                <div class="small" style="color: rgba(255,255,255,0.82);">
                                    Pemisahan hak akses antara akun Guru Pengajar dan Admin.
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="feature-box">
                                <div class="mb-2 fs-5"><i class="bi bi-file-earmark-bar-graph"></i></div>
                                <div class="fw-bold mb-1">Laporan Instan</div>
                                <div class="small" style="color: rgba(255,255,255,0.82);">
                                    Pantau rekap dan riwayat jurnal mengajar kapan saja.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Panel Kiri -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-3 border-top"
                     style="border-color: rgba(255,255,255,0.18) !important;">
                    <div class="d-flex align-items-center gap-2 small">
                        <span class="badge bg-light text-dark rounded-pill px-2 py-1 fw-semibold">Aktif</span>
                        <span style="color: rgba(255,255,255,0.86);">Siap digunakan untuk pencatatan jurnal harian</span>
                    </div>
                    <small style="color: rgba(255,255,255,0.75);">Journify</small>
                </div>
            </div>

            <!-- Panel Kanan: Form Login -->
            <div class="col-lg-5 bg-white d-flex flex-column justify-content-center p-4 p-sm-5">
                <div class="mx-auto w-100" style="max-width: 420px;">
                    <div class="mb-4">
                        <h2 class="fw-bold mb-1">Masuk ke Akun Anda</h2>
                        <p class="text-secondary small mb-0">
                            Masukkan email terdaftar dan password untuk mengakses Journify.
                        </p>
                    </div>

                    <!-- Pilihan Peran -->
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary mb-2">PILIH PERAN MASUK</label>
                        <div class="row g-2">
                            <div class="col-4">
                                <button type="button" class="role-chip active w-100 d-flex align-items-center justify-content-center gap-1"
                                        onclick="selectRole(this, 'guru@gmail.com')">
                                    <i class="bi bi-person-badge"></i> Guru
                                </button>
                            </div>
                            <div class="col-4">
                                <button type="button" class="role-chip w-100 d-flex align-items-center justify-content-center gap-1"
                                        onclick="selectRole(this, '')">
                                    <i class="bi bi-briefcase"></i> TU
                                </button>
                            </div>
                            <div class="col-4">
                                <button type="button" class="role-chip w-100 d-flex align-items-center justify-content-center gap-1"
                                        onclick="selectRole(this, '')">
                                    <i class="bi bi-person-gear"></i> Admin
                                </button>
                            </div>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success py-2 small rounded-3">{{ session('success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger py-2 small rounded-3">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label small fw-semibold">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-envelope text-secondary"></i></span>
                                <input id="email" type="email" name="email" class="form-control"
                                       value="{{ old('email') }}" placeholder="contoh: guru@gmail.com" required autofocus>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="password" class="form-label small fw-semibold mb-0">Password</label>
                                <button type="button" class="btn btn-link p-0 small text-decoration-none"
                                        style="color: var(--brand-primary);"
                                        onclick="toggleHelpNotice()">
                                    Lupa Password?
                                </button>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-lock text-secondary"></i></span>
                                <input id="password" type="password" name="password" class="form-control"
                                       placeholder="Masukkan password" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()" aria-label="Tampilkan atau sembunyikan password">
                                    <i id="eyeIcon" class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-between mb-4 small">
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label text-secondary" for="remember">
                                    Ingat sesi di perangkat ini
                                </label>
                            </div>
                            <span class="text-secondary"><i class="bi bi-shield-lock me-1"></i>Aman</span>
                        </div>

                        <button type="submit" class="btn btn-brand w-100">
                            Masuk Sekarang <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                    </form>

                    <div id="helpNotice" class="help-card p-3 mt-4 small text-secondary" style="display: none;">
                        <div class="fw-bold text-dark mb-1"><i class="bi bi-info-circle-fill text-success me-1"></i>Butuh Bantuan Akses?</div>
                        Jika lupa password atau akun belum aktif, silakan hubungi administrator atau operator sistem.
                    </div>

                    <div class="text-center mt-4 pt-2 border-top">
                        <small class="text-secondary">&copy; {{ date('Y') }} Journify &bull; Sistem Jurnal Mengajar</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function selectRole(btn, sampleEmail) {
            document.querySelectorAll('.role-chip').forEach(el => el.classList.remove('active'));
            btn.classList.add('active');

            const emailInput = document.getElementById('email');
            if (sampleEmail && !emailInput.value) {
                emailInput.value = sampleEmail;
            }
        }

        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }

        function toggleHelpNotice() {
            const box = document.getElementById('helpNotice');
            box.style.display = box.style.display === 'none' ? 'block' : 'none';
        }
    </script>
</body>
</html>
