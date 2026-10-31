<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>
</head>
<body>
    <h1>Tambah Buku</h1>

    <form action="{{ route('buku.store') }}" method="POST">
        @csrf

        <label>Judul:</label><br>
        <input type="text" name="judul" required><br><br>

        <label>Penulis:</label><br>
        <input type="text" name="penulis" required><br><br>

        <label>Penerbit:</label><br>
        <input type="text" name="penerbit" required><br><br>

        <label>Tahun Terbit:</label><br>
        <input type="number" name="tahun_terbit" required><br><br>

        <label>Stok:</label><br>
        <input type="number" name="stok" value="0" min="0" required><br><br>

        <button type="submit">Simpan Buku</button>
    </form>

    <br>
    <a href="{{ route('buku.index') }}">Kembali</a>
</body>
</html>


