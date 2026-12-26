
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
                    <th>Kategori</th>
                    <th>Keterangan</th>
                    <th>Created_at</th>
                    <th>Updated_at</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($kategoris as $key => $obj)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $obj->kategori }}</td>
                        <td>{{ $obj->keterangan }}</td>
                        <td>{{ $obj->created_at }}</td>
                        <td>{{ $obj->updated_at }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>

</body>
</html>
