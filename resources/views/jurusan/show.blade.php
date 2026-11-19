<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Jurusan</title>
</head>

<body>
    <table border="1" cellpadding="4">
    <h1>Detail Jurusan</h1>
    <tr>
        <td>{{ $jurusans->kode }}</td>
        <td>{{ $jurusans->nama }}</td>
        <td>{{ $jurusans->created_at->format('d-m-Y H:i') }}</td>
    </tr>
</body>
</table>
</html>