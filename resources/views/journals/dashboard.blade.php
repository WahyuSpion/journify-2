<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin Kurikulum - Journify</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('kurikulum.dashboard') }}">Journify Kurikulum</a>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('journals.index') }}" class="btn btn-outline-light btn-sm">Kelola Jurnal (CRUD)</a>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-0">Panel Monitoring Admin Kurikulum</h2>
                <small class="text-muted">Login sebagai: <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->role }})</small>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="text-muted small">Total Jurnal Terinput</div>
                        <h3 class="mb-0 fw-bold text-primary">{{ $totalJournals }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="text-muted small">Total Guru</div>
                        <h3 class="mb-0 fw-bold text-success">{{ $totalTeachers }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="text-muted small">Total Kelas</div>
                        <h3 class="mb-0 fw-bold text-info">{{ $totalClasses }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <h5 class="card-title mb-3">Filter Rekap Jurnal Mengajar</h5>
                <form method="GET" action="{{ route('kurikulum.dashboard') }}" class="row g-2">
                    <div class="col-md-3">
                        <select name="teacher_id" class="form-select">
                            <option value="">-- Semua Guru --</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}" {{ request('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="school_class_id" class="form-select">
                            <option value="">-- Semua Kelas --</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ request('school_class_id') == $class->id ? 'selected' : '' }}>
                                    {{ $class->class_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="subject_id" class="form-select">
                            <option value="">-- Semua Mapel --</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>
                                    {{ $subject->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                    </div>
                    <div class="col-md-1 d-grid">
                        <button type="submit" class="btn btn-primary">Filter</button>
                    </div>
                </form>
                @if(request()->anyFilled(['teacher_id', 'school_class_id', 'subject_id', 'date']))
                    <div class="mt-2">
                        <a href="{{ route('kurikulum.dashboard') }}" class="btn btn-link btn-sm p-0">Reset Filter</a>
                    </div>
                @endif
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title mb-3">Rekap Jurnal ({{ $journals->count() }} data)</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Nama Guru</th>
                                <th>Kelas</th>
                                <th>Mata Pelajaran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($journals as $index => $journal)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $journal->date }}</td>
                                    <td>{{ $journal->teacher->name ?? '-' }}</td>
                                    <td>{{ $journal->schoolClass->class_name ?? '-' }}</td>
                                    <td>{{ $journal->subject->name ?? '-' }}</td>
                                    <td>
                                        <a href="{{ route('journals.edit', $journal->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-3">Belum ada data jurnal sesuai filter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>