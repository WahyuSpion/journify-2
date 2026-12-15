<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Jurnal Mengajar - Journify</title>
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

        .form-label {
            font-weight: 600;
            font-size: 0.88rem;
            color: #1e293b;
            margin-bottom: 6px;
        }

        .form-control,
        .form-select {
            border-color: #cbd5e1;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.92rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 0.2rem rgba(15, 118, 110, 0.15);
        }
    </style>
</head>
<body>
    @php
        $teacherOptions = $teachers ?? ($gurus ?? collect());
        $classOptions = $classes ?? ($schoolClasses ?? ($classrooms ?? collect()));
        $topicOptions = $subjects ?? ($materiList ?? ($topics ?? ($materi ?? collect())));
    @endphp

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
                        <a href="{{ route('dashboard') }}" class="nav-link-item">
                            <i class="bi bi-grid-1x2-fill"></i> Dashboard
                        </a>
                        <a href="{{ route('journals.index') }}" class="nav-link-item">
                            <i class="bi bi-journal-text"></i> Daftar Jurnal
                        </a>
                        <a href="{{ route('journals.create') }}" class="nav-link-item active">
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

                <!-- Konten Form -->
                <main class="p-3 p-lg-4 flex-grow-1">
                    @if($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm rounded-3 py-2 px-3 small mb-4">
                            <div class="fw-semibold mb-1">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i> Periksa kembali isian form Anda:
                            </div>
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Hero Banner -->
                    <div class="hero-banner p-4 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <h1 class="h4 fw-bold mb-1">Form Tambah Jurnal Mengajar</h1>
                            <p class="text-secondary small mb-0">
                                Catat aktivitas pembelajaran harian, kelas, tanggal mengajar, dan materi pelajaran.
                            </p>
                        </div>
                        <a href="{{ route('journals.index') }}" class="btn btn-outline-secondary bg-white fw-semibold px-3 py-2" style="border-radius: 10px;">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
                        </a>
                    </div>

                    <div class="row g-4">
                        <div class="col-lg-8">
                            <div class="card-surface p-4">
                                <form action="{{ route('journals.store') }}" method="POST">
                                    @csrf

                                    <div class="mb-3">
                                        <label for="teacher_id" class="form-label">Guru</label>
                                        <select id="teacher_id"
                                                name="teacher_id"
                                                class="form-select @error('teacher_id') is-invalid @enderror">
                                            <option value="">Pilih Guru</option>
                                            @foreach($teacherOptions as $teacher)
                                                @php
                                                    $tId = data_get($teacher, 'id')
                                                        ?? data_get($teacher, 'user_id')
                                                        ?? (is_scalar($teacher) ? $teacher : '');

                                                    $tName = data_get($teacher, 'name')
                                                        ?? data_get($teacher, 'nama_guru')
                                                        ?? data_get($teacher, 'teacher_name')
                                                        ?? data_get($teacher, 'user.name')
                                                        ?? data_get($teacher, 'nama')
                                                        ?? (is_scalar($teacher) ? $teacher : 'Guru');
                                                @endphp
                                                <option value="{{ $tId }}" {{ (string) old('teacher_id') === (string) $tId ? 'selected' : '' }}>
                                                    {{ $tName }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('teacher_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <label for="class_id" class="form-label">Kelas</label>
                                            <select id="class_id"
                                                    name="class_id"
                                                    class="form-select @error('class_id') is-invalid @enderror">
                                                <option value="">Pilih Kelas</option>
                                                @foreach($classOptions as $classItem)
                                                    @php
                                                        $cId = data_get($classItem, 'id')
                                                            ?? (is_scalar($classItem) ? $classItem : '');

                                                        $cName = data_get($classItem, 'class_name')
                                                            ?? data_get($classItem, 'name')
                                                            ?? data_get($classItem, 'nama_kelas')
                                                            ?? data_get($classItem, 'nama')
                                                            ?? (is_scalar($classItem) ? $classItem : 'Kelas');
                                                    @endphp
                                                    <option value="{{ $cId }}" {{ (string) old('class_id') === (string) $cId ? 'selected' : '' }}>
                                                        {{ $cName }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('class_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label for="tanggal" class="form-label">Tanggal</label>
                                            <input type="date"
                                                   id="tanggal"
                                                   name="tanggal"
                                                   value="{{ old('tanggal', now()->toDateString()) }}"
                                                   class="form-control @error('tanggal') is-invalid @enderror">
                                            @error('tanggal')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label for="materi_pembelajaran" class="form-label">Materi Pembelajaran</label>
                                        <select id="materi_pembelajaran"
                                                name="materi_pembelajaran"
                                                class="form-select @error('materi_pembelajaran') is-invalid @enderror">
                                            <option value="">Pilih Materi Pembelajaran</option>
                                            @foreach($topicOptions as $topic)
                                                @php
                                                    $mVal = data_get($topic, 'id')
                                                        ?? data_get($topic, 'name')
                                                        ?? data_get($topic, 'nama')
                                                        ?? data_get($topic, 'title')
                                                        ?? (is_scalar($topic) ? $topic : '');

                                                    $mLabel = data_get($topic, 'name')
                                                        ?? data_get($topic, 'nama')
                                                        ?? data_get($topic, 'title')
                                                        ?? data_get($topic, 'materi')
                                                        ?? data_get($topic, 'subject_name')
                                                        ?? (is_scalar($topic) ? $topic : 'Materi');
                                                @endphp
                                                <option value="{{ $mVal }}" {{ (string) old('materi_pembelajaran') === (string) $mVal ? 'selected' : '' }}>
                                                    {{ $mLabel }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('materi_pembelajaran')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="d-flex flex-wrap align-items-center gap-2 pt-2 border-top">
                                        <button type="submit" class="btn btn-brand px-4 py-2">
                                            <i class="bi bi-check2-circle me-1"></i> Simpan Jurnal
                                        </button>
                                        <a href="{{ route('journals.index') }}" class="btn btn-secondary fw-semibold px-4 py-2" style="border-radius: 10px;">
                                            Kembali
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="card-surface p-4">
                                <h2 class="h6 fw-bold mb-2">Panduan Pengisian</h2>
                                <p class="text-secondary small mb-3">
                                    Pastikan seluruh data mengajar terisi dengan tepat sebelum disimpan ke sistem.
                                </p>
                                <ul class="list-unstyled small text-secondary mb-0 d-flex flex-column gap-2">
                                    <li class="d-flex gap-2">
                                        <i class="bi bi-check-circle-fill" style="color: var(--brand-primary);"></i>
                                        <span>Pilih nama guru dan kelas/rombel sesuai jadwal mengajar.</span>
                                    </li>
                                    <li class="d-flex gap-2">
                                        <i class="bi bi-check-circle-fill" style="color: var(--brand-primary);"></i>
                                        <span>Tanggal otomatis terisi hari ini dan dapat disesuaikan.</span>
                                    </li>
                                    <li class="d-flex gap-2">
                                        <i class="bi bi-check-circle-fill" style="color: var(--brand-primary);"></i>
                                        <span>Pilih materi pembelajaran yang disampaikan pada sesi tersebut.</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </div>
</body>
</html>
