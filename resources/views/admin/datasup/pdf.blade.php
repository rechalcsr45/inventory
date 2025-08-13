<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Suplier</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2 style="text-align: center;">Data Suplier</h2>
    <table>
        <tr>
            <th>Nama Suplier</th>
            <td>{{ $data->name_sup }}</td>
        </tr>
        <tr>
            <th>Alamat</th>
            <td>{{ $data->alamat }}</td>
        </tr>
        <tr>
            <th>Telephone</th>
            <td>{{ $data->telp }}</td>
        </tr>
    </table>
</body>
</html>
