<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kategori</title>

    <!-- External CSS -->
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

    <div class="container">

        <h2>Data Kategori</h2>

        <table>
            <thead>
               <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Merek</th>
            <th>Qty</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
        </tr>
            </thead>

            <tbody>
                @foreach ($products as $i => $p)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $p->nama }}</td>
                <td>{{ $p->nama_kategori }}</td>
                <td>{{ $p->nama_merek }}</td>
                <td>{{ $p->qty }}</td>
                <td>{{ $p->harga_beli }}</td>
                <td>{{ $p->harga_jual }}</td>
            </tr>
        @endforeach
            </tbody>
        </table>

    </div>

</body>
</html>
