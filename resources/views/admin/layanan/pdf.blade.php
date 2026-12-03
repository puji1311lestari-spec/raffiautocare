<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Layanan - Raffi Auto Care</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 4px; }
        p { text-align: center; margin-top: 0; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #222; color: #fff; }
    </style>
</head>
<body>
    <h2>LAPORAN LAYANAN SERVIS</h2>
    <p>Raffi Auto Care (Cabang Depok, Cibinong & Cibubur)</p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Layanan</th>
                <th>Harga</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($services as $i => $s)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $s->name }}</td>
                <td>{{ is_numeric($s->price) ? 'Rp ' . number_format((float)$s->price, 0, ',', '.') : $s->price }}</td>
                <td>{{ $s->description }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>