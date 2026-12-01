<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
</head>
<body>

    <h1>Tambah Barang</h1>

    <form action="{{ route('barang.store') }}" method="POST">
        @csrf

        <div>
            <label>Kode Barang</label>
            <input type="text" name="kode_barang"
                value="{{ old('kode_barang') }}">

            @error('kode_barang')
                <p style="color: red">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Nama Barang</label>
            <input type="text" name="nama_barang"
                value="{{ old('nama_barang') }}">

            @error('nama_barang')
                <p style="color: red">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Kategori Barang</label>
            <select name="kategori_barang">
                <option value="">Pilih Kategori</option>
                <option value="Elektronik">Elektronik</option>
                <option value="Alat Tulis">Alat Tulis</option>
                <option value="Perabot">Perabot</option>
                <option value="Pakaian">Pakaian</option>
                <option value="Lainnya">Lainnya</option>
            </select>

            @error('kategori_barang')
                <p style="color: red">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Status</label>
            <select name="status">
                <option value="">Pilih Status</option>
                <option value="Aktif">Aktif</option>
                <option value="Tidak Aktif">Tidak Aktif</option>
            </select>

            @error('status')
                <p style="color: red">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">Simpan</button>

    </form>

</body>
</html>