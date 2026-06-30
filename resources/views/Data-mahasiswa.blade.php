<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
</head>
<body>
    <div>
        <h4>Data Mahasiswa</h4>
    </div>

    <div>
        <a href="{{ route('create-mahasiswa') }}">Tambah Data</a>
    </div>

    <div>
        <table border="1">
            <tr>
                <th style="width: 1%;">#</th>
                <th style="width: 30%;">Nama</th>
                <th style="width: 50%;">Alamat</th>
            </tr>

            @foreach($mahasiswa as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->alamat }}</td>
                <td>
                    <a href="{{ url('edit-mahasiswa/'.$item->id) }}">Edit</a>
                    <a href="{{ route('hapus-mahasiswa', $item->id) }}">Hapus</a>
                </td>

            </tr>
            @endforeach

        </table>
    </div>
</body>
</html>