<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
</head>
<body>

    <h2>Data Barang</h2>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <a href="/barang/create">Tambah Barang</a>

    <br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>No</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Kategori Barang</th>
            <th>Status</th>
            <th>Tanggal Dibuat</th>
        </tr>

        @foreach($barang as $b)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $b->kode_barang }}</td>
            <td>{{ $b->nama_barang }}</td>
            <td>{{ $b->kategori_barang }}</td>
            <td>
                @if($b->status == 'Aktif')
                    <span style="color: green;">Aktif</span>
                @else
                    <span style="color: red;">Tidak Aktif</span>
                @endif
            </td>
            <td>{{ $b->created_at }}</td>
        </tr>
        @endforeach

    </table>

</body>
</html>