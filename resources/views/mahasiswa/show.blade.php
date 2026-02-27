<!DOCTYPE html>
<html>
<head>
    <title>Detail Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-info text-white"><h5>Detail Mahasiswa</h5></div>
        <div class="card-body">
            <table class="table">
                <tr><th>NIM</th><td>: {{ $mahasiswa->nim }}</td></tr>
                <tr><th>Nama</th><td>: {{ $mahasiswa->nama }}</td></tr>
                <tr><th>Kelas</th><td>: {{ $mahasiswa->kelas }}</td></tr>
                <tr><th>Mata Kuliah</th><td>: {{ $mahasiswa->matakuliah }}</td></tr>
            </table>
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
</body>
</html>