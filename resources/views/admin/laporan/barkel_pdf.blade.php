<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Barang Masuk</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }
    </style>
</head>
<body>
    <h3 style="text-align: center;">Laporan Barang Masuk</h3>
    <p style="text-align: center;">
        Periode: {{ $tgl_awal ?? 'Semua' }} - {{ $tgl_akhir ?? 'Semua' }}
    </p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Transaksi</th>
                <th>Nama Barang</th>
                <th>Tanggal</th>
                <th>Jumlah Masuk</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $barang)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $barang->id_transaksi }}</td>
                <td>{{ $barang->barang->name ?? '-' }}</td>
                <td>{{ $barang->tanggal }}</td>
                <td>{{ $barang->jumlah_keluar }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
