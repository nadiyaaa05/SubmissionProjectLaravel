<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Detail Jurusan</title>
</head>
<body>

    <h1>Detail Data Jurusan</h1>

    <p>Kode Jurusan: {{ $jurusan->kode }}</p>
    <p>Nama Jurusan: {{ $jurusan->nama }}</p>
    <p>Jenjang: {{ $jurusan->jenjang }}</p>
    <p>Akreditasi: {{ $jurusan->akreditasi }}</p>
    <p>Keterangan: {{ $jurusan->keterangan }}</p>

    <a href="{{ route('jurusan.index') }}">Kembali</a>

</body>
</html>