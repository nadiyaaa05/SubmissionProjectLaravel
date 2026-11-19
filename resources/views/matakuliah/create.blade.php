<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah MataKuliah</title>
</head>
<body>
    <h1>Tambah MataKuliah</h1>
    
    <form action="{{ route('matakuliah.store') }}" method="post">
        @csrf

        <div>
            <label>Kode MataKuliah</label>
            <input type="text" name="kode_matakuliah" value="{{ old('kode_matakuliah') }}">

            @error('kode_matakuliah')
            <p style="color: blue">{{ $message}}</p>    
            @enderror
        </div>

        <div>
            <label>Nama MataKuliah</label>
            <input type="text" name="nama_matakuliah" value="{{ old('nama_matakuliah') }}">

            @error('nama_matakuliah')
                <p style="color: blue">{{ $message}}</p>
            @enderror
        </div>

        <div>
            <label>SKS</label>
            <input type="text" name="sks" value="{{ old('sks') }}">

            @error('sks')
                <p style="color: blue">{{ $message}}</p>
            @enderror
        </div>

        <button type="submit">Simpan</button>
        <a href="{{ route('matakuliah.index') }}">Kembali</a
    </form>
</body>
</html>
