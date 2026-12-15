<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Jurnal - Journify</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Form Tambah Jurnal Mengajar</h2>
    
    <form action="{{ route('journals.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Guru</label>
            <select name="teacher_id" class="form-control" required>
                <option value="">Pilih Guru</option>
                @foreach($teachers as $teacher)
                    <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Kelas</label>
            <select name="class_id" class="form-control" required>
                <option value="">Pilih Kelas</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}">{{ $class->class_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="date" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Materi Pembelajaran</label>
            <select name="subject_id" class="form-control" required>
                <option value="">Pilih Materi Pembelajaran</option>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success">Simpan Jurnal</button>
        <a href="{{ route('journals.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</body>
</html>