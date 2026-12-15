<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Journify</title>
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
            background-color: #f8f9ff;
            color: #0f172a;
        }

        .sidebar {
            background-color: #ffffff;
            border-right: 1px solid #e2e8f0;
        }

        .logo-jf {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #065f46 0%, #0f766e 100%);
            color: #ffffff;
            border-radius: 10px;
            font-weight: 800;
            font-size: 0.95rem;
            letter-spacing: 0.04em;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .nav-link-item {
            color: #475569;
            font-weight: 600;
            font-size: 0.9rem;
            border-radius: 10px;
            padding: 10px 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .nav-link-item.active,
        .nav-link-item:hover {
            background-color: var(--brand-soft);
            color: var(--brand-primary);
        }

        .card-surface {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
        }

        .hero-banner {
            background: linear-gradient(135deg, #f0fdfa 0%, #ecfdf5 100%);
            border: 1px solid #ccfbf1;
            border-radius: 16px;
        }

        .btn-brand {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
            color: #ffffff;
            font-weight: 600;
            border-radius: 10px;
        }

        .btn-brand:hover,
        .btn-brand:focus {
            background-color: var(--brand-dark);
            border-color: var(--brand-dark);
            color: #ffffff;
        }

        .table thead th {
            background-color: var(--brand-soft);
            color: var(--brand-dark);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            border-bottom: 1px solid #cbd5e1;
            white-space: nowrap;
        }

        .table tbody td {
            vertical-align: middle;
            font-size: 0.88rem;
            white-space: nowrap;
        }

        .attendance-pct {
            color: var(--brand-primary);
            font-weight: 700;
            font-size: 0.88rem;
            line-height: 1.2;
        }

        .attendance-sub {
            color: #64748b;
            font-size: 0.75rem;
            line-height: 1.2;
        }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
        <div class="row g-0 min-vh-100">
            <!-- Sidebar -->
            <aside class="col-lg-3 col-xl-2 sidebar p-3 p-lg-4 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-4">
                        <div class="logo-jf">JF</div>
                        <div>
                            <div class="fw-bold lh-1">Journify</div>
                            <small class="text-secondary" style="font-size: 0.75rem;">Sistem Jurnal Mengajar</small>
                        </div>
                    </div>

                    <div class="d-flex flex-column gap-1">
                        <a href="{{ route('dashboard') }}" class="nav-link-item active">
                            <i class="bi bi-grid-1x2-fill"></i> Dashboard
                        </a>
                        <a href="{{ route('journals.index') }}" class="nav-link-item">
                            <i class="bi bi-journal-text"></i> Daftar Jurnal
                        </a>
                        <a href="{{ route('journals.create') }}" class="nav-link-item">
                            <i class="bi bi-plus-circle"></i> Tambah Jurnal
                        </a>
                    </div>
                </div>

                <div class="pt-4 mt-4 border-top">
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100 fw-semibold rounded-3">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </button>
                    </form>
                </div>
            </aside>

            <!-- Area Utama -->
            <div class="col-lg-9 col-xl-10 d-flex flex-column">
                <!-- Topbar -->
                <header class="bg-white border-bottom px-3 px-lg-4 py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div class="small text-secondary">
                        <i class="bi bi-calendar3 me-1"></i> {{ now()->translatedFormat('l, d F Y') }}
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge rounded-pill px-3 py-2 fw-semibold"
                              style="background-color: var(--brand-soft); color: var(--brand-primary);">
                            {{ auth()->user()->name ?? 'Guru Pengajar' }}
                        </span>
                    </div>
                </header>

                <!-- Konten Dashboard -->
                <main class="p-3 p-lg-4 flex-grow-1">
                    @if(session('success'))
                        <div class="alert alert-success border-0 shadow-sm rounded-3 py-2 px-3 small mb-4">
                            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                        </div>
                    @endif

                    <!-- Hero Banner -->
                    <div class="hero-banner p-4 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <h1 class="h4 fw-bold mb-1">
                                Selamat Datang, {{ auth()->user()->name ?? 'Guru Pengajar' }}!
                            </h1>
                            <p class="text-secondary small mb-0">
                                Ringkasan jurnal mengajar, jam tatap muka, dan aktivitas pembelajaran terbaru di Journify.
                            </p>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('journals.create') }}" class="btn btn-brand px-3 py-2">
                                <i class="bi bi-plus-lg me-1"></i> Buat Jurnal Baru
                            </a>
                            <a href="{{ route('journals.index') }}" class="btn btn-outline-secondary bg-white fw-semibold px-3 py-2" style="border-radius: 10px;">
                                Kelola Jurnal
                            </a>
                        </div>
                    </div>

                    <!-- 4 Kartu Statistik (Sesuai Variabel DashboardController) -->
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6 col-xl-3">
                            <div class="card-surface p-3 h-100">
                                <div class="small text-secondary mb-1">Total Jurnal Terisi</div>
                                <div class="fs-3 fw-bold" style="color: var(--brand-primary);">{{ $totalJournals ?? 0 }}</div>
                                <small class="text-secondary">Akumulasi seluruh jurnal</small>
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <div class="card-surface p-3 h-100">
                                <div class="small text-secondary mb-1">Jurnal Bulan Ini</div>
                                <div class="fs-3 fw-bold text-dark">{{ $monthlyJournals ?? 0 }}</div>
                                <small class="text-secondary">Periode {{ now()->translatedFormat('F Y') }}</small>
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <div class="card-surface p-3 h-100">
                                <div class="small text-secondary mb-1">Estimasi Jam Mengajar</div>
                                <div class="fs-3 fw-bold text-dark">{{ $totalHours ?? '0 JTM' }}</div>
                                <small class="text-secondary">Perhitungan otomatis</small>
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <div class="card-surface p-3 h-100">
                                <div class="small text-secondary mb-1">Status Akun</div>
                                <div class="fs-6 fw-bold text-success mt-2">
                                    <i class="bi bi-check-circle-fill me-1"></i>Aktif
                                </div>
                                <small class="text-secondary">Sesi terautentikasi</small>
                            </div>
                        </div>
                    </div>

                    <!-- 2 Kolom Bawah -->
                    <div class="row g-4">
                        <div class="col-lg-8">
                            <div class="card-surface p-4 h-100">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div>
                                        <h2 class="h6 fw-bold mb-0">Aktivitas Jurnal Terakhir</h2>
                                        <small class="text-secondary">Log pembelajaran dan validasi Kepala Sekolah</small>
                                    </div>
                                    <a href="{{ route('journals.index') }}" class="small fw-semibold text-decoration-none"
                                       style="color: var(--brand-primary);">
                                        Lihat Semua Jurnal <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead>
                                            <tr>
                                                <th>Tanggal &amp; Waktu</th>
                                                <th>Kelas / Rombel</th>
                                                <th>Materi Pembelajaran</th>
                                                <th class="text-end">Presensi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($recentJournals ?? [] as $journal)
                                                @php
                                                    $dateRaw = $journal->tanggal ?? $journal->date ?? $journal->created_at ?? null;
                                                    $dateDisplay = '-';
                                                    $timeDisplay = null;

                                                    if ($dateRaw instanceof \Carbon\CarbonInterface) {
                                                        $dateDisplay = $dateRaw->translatedFormat('d M Y');
                                                        $timeDisplay = $dateRaw->format('H:i');
                                                    } elseif (is_string($dateRaw) && $dateRaw !== '') {
                                                        try {
                                                            $parsed = \Carbon\Carbon::parse($dateRaw);
                                                            $dateDisplay = $parsed->translatedFormat('d M Y');
                                                            if (str_contains($dateRaw, ':')) {
                                                                $timeDisplay = $parsed->format('H:i');
                                                            }
                                                        } catch (\Throwable $e) {
                                                            $dateDisplay = $dateRaw;
                                                        }
                                                    }

                                                    if (!$timeDisplay) {
                                                        $timeDisplay = $journal->jam_ke
                                                            ?? $journal->waktu
                                                            ?? $journal->jam_mulai
                                                            ?? null;
                                                    }

                                                    $classDisplay = data_get($journal, 'schoolClass.name')
                                                        ?? data_get($journal, 'schoolClass.nama_kelas')
                                                        ?? data_get($journal, 'schoolClass.nama')
                                                        ?? data_get($journal, 'school_class.name')
                                                        ?? data_get($journal, 'school_class.nama_kelas')
                                                        ?? data_get($journal, 'classroom.name')
                                                        ?? data_get($journal, 'classroom.nama_kelas')
                                                        ?? data_get($journal, 'classRoom.name')
                                                        ?? data_get($journal, 'class_room.name')
                                                        ?? data_get($journal, 'rombel.name')
                                                        ?? data_get($journal, 'rombel.nama_rombel')
                                                        ?? data_get($journal, 'kelas.name')
                                                        ?? data_get($journal, 'kelas.nama_kelas')
                                                        ?? (is_scalar($journal->nama_kelas ?? null) ? $journal->nama_kelas : null)
                                                        ?? (is_scalar($journal->kelas ?? null) ? $journal->kelas : null)
                                                        ?? (is_scalar($journal->class_name ?? null) ? $journal->class_name : null)
                                                        ?? (is_scalar($journal->class ?? null) ? $journal->class : null)
                                                        ?? '-';

                                                    $rawTopic = data_get($journal, 'subject.name')
                                                        ?? data_get($journal, 'materi_pembelajaran')
                                                        ?? data_get($journal, 'materi')
                                                        ?? data_get($journal, 'topic')
                                                        ?? '-';

                                                    if (is_array($rawTopic) || is_object($rawTopic)) {
                                                        $topicDisplay = data_get($rawTopic, 'name')
                                                            ?? data_get($rawTopic, 'title')
                                                            ?? data_get($rawTopic, 'materi')
                                                            ?? '-';
                                                    } else {
                                                        $topicDisplay = $rawTopic;
                                                    }

                                                    $hadir = $journal->hadir ?? $journal->jumlah_hadir ?? $journal->present ?? null;
                                                    $totalSiswa = $journal->total_siswa ?? $journal->jumlah_siswa ?? $journal->total_students ?? null;
                                                    $presensiPct = $journal->presensi_persen ?? $journal->attendance_percentage ?? null;

                                                    if ($presensiPct === null && is_numeric($hadir) && is_numeric($totalSiswa) && (float) $totalSiswa > 0) {
                                                        $presensiPct = round(((float) $hadir / (float) $totalSiswa) * 100) . '%';
                                                    } elseif (is_numeric($presensiPct)) {
                                                        $presensiPct = $presensiPct . '%';
                                                    }
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <div class="fw-semibold text-dark">{{ $dateDisplay }}</div>
                                                        @if($timeDisplay)
                                                            <div class="attendance-sub">{{ $timeDisplay }}</div>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge text-bg-light border fw-semibold">{{ $classDisplay }}</span>
                                                    </td>
                                                    <td class="fw-medium text-dark">{{ $topicDisplay }}</td>
                                                    <td class="text-end">
                                                        @if($presensiPct)
                                                            <div class="attendance-pct">{{ $presensiPct }}</div>
                                                            @if(is_numeric($hadir) && is_numeric($totalSiswa))
                                                                <div class="attendance-sub">{{ $hadir }}/{{ $totalSiswa }} Hadir</div>
                                                            @endif
                                                        @else
                                                            <span class="text-secondary small">-</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center text-secondary py-4">
                                                        Belum ada data jurnal mengajar yang tercatat.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="d-flex flex-column gap-4 h-100">
                                <div class="card-surface p-4">
                                    <h2 class="h6 fw-bold mb-1">Ringkasan Periode Ini</h2>
                                    <p class="text-secondary small mb-3">Rekap singkat pencatatan jurnal Anda</p>
                                    <div class="d-flex justify-content-between small py-2 border-bottom">
                                        <span class="text-secondary">Jurnal Bulan Ini</span>
                                        <span class="fw-bold text-dark">{{ $monthlyJournals ?? 0 }} jurnal</span>
                                    </div>
                                    <div class="d-flex justify-content-between small py-2">
                                        <span class="text-secondary">Estimasi Jam</span>
                                        <span class="fw-bold" style="color: var(--brand-primary);">{{ $totalHours ?? '0 JTM' }}</span>
                                    </div>
                                </div>

                                <div class="card-surface p-4 flex-grow-1">
                                    <h2 class="h6 fw-bold mb-2">Catatan Penggunaan</h2>
                                    <p class="text-secondary small mb-0">
                                        Gunakan menu <strong>Daftar Jurnal</strong> atau tombol <strong>Buat Jurnal Baru</strong> untuk mengelola seluruh catatan pembelajaran harian Anda.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </div>
</body>
</html>
