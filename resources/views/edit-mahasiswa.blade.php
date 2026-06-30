<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa</title>
</head>
<body>
    <div>Ubah Data Mahasiswa</div>

    <div>
        <form action="{{ route('update-mahasiswa', $mahasiswa->id) }}" method="post">
            @csrf

            <div>
                <input type="text" name="nama" value="{{ $mahasiswa->nama }}">
            </div>

            <div>
                <input type="text" name="alamat" value="{{ $mahasiswa->alamat }}">
            </div>

            <div>
                <button type="submit">Ubah</button>
            </div>
        </form>
    </div>
</body>
</html>