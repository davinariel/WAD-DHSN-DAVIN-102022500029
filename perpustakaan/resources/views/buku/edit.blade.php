
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
</head>
<body>

    <h1>Edit Buku</h1>

    <form action="{{ route('buku.update', $buku->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Judul:</label><br>
        <input type="text" name="judul" value="{{ $buku->judul }}" required><br><br>

        <label>Penulis:</label><br>
        <input type="text" name="penulis" value="{{ $buku->penulis }}" required><br><br>

        <label>Penerbit:</label><br>
        <input type="text" name="penerbit" value="{{ $buku->penerbit }}" required><br><br>

        <label>Tahun Terbit:</label><br>
        <input type="number" name="tahun_terbit" value="{{ $buku->tahun_terbit }}" required><br><br>

        <label>Stok:</label><br>
        <input type="number" name="stok" value="{{ $buku->stok }}" min="0" required><br><br>

        <button type="submit">Update Buku</button>
    </form>

    <br>
    <a href="{{ route('buku.index') }}">Kembali</a>

</body>
</html>

