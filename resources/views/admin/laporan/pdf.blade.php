<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Stok Barang</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }
    </style>
</head>
<body>
    <h3 style="text-align: center;">Laporan Stok Barang</h3>
    <p style="text-align: center">(Filter Stok: {{ strtoupper($filter) }})</p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Barang</th>
                <th>Nama</th>
                <th>Jenis</th>
                <th>Stok</th>
                <th>Satuan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $barang)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $barang->id_brg }}</td>
                <td>{{ $barang->name }}</td>
                <td>{{ $barang->kategori->jenis }}</td>
                <td>{{ $barang->stok }}</td>
                <td>{{ $barang->satuans->satuan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
