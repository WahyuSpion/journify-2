<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Jurnal Mengajar - Journify</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="mb-0">Daftar Jurnal Mengajar Guru</h2>
            @auth
                <small class="text-muted">
                    Login sebagai: <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->role }})
                </small>
            @endauth
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
        </form>
    </div>

    <a href="{{ route('journals.create') }}" class="btn btn-primary mb-3">Tambah Jurnal Baru</a>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Guru</th>
                <th>Kelas</th>
                <th>Materi Pembelajaran</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($journals as $index => $journal)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $journal->date }}</td>
                <td>{{ $journal->teacher->name ?? '-' }}</td>
                <td>{{ $journal->schoolClass->class_name ?? '-' }}</td>
                <td>{{ $journal->subject->name ?? '-' }}</td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="{{ route('journals.edit', $journal->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('journals.destroy', $journal->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus jurnal ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>