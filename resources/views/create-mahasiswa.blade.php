<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>Tambah Data Mahasiswa</div>
        <div>
            <from action="{{ router('simpan-mahasiswa') }}" method="POST">
                {{ csrf_field() }}
                <div>
                    <input type="text" id="nama" name="nama" placeholder="Nama Mahasiswa">
                </div>
                <div>
                    <input type="text" id="alamat" placeholder="Alamat Mahasiswa">
                </div>
                <div>
                    <button type="submit">simpan</button>
                </div>
            </from>
        </div>
</body>
</html>