<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>
</head>
<body>

    <h1>Tambah Data Buku</h1>

    <form action="{{ route('buku.store') }}" method="POST">
        @csrf

        <label>Kode Buku</label><br>
        <input type="text" name="kode_buku"
            value="{{ old('kode_buku') }}">
        @error('kode_buku')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Judul Buku</label><br>
        <input type="text" name="judul_buku"
            value="{{ old('judul_buku') }}">
        @error('judul_buku')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Kategori</label><br>
        <select name="kategori">
            <option value="">-- Pilih Kategori --</option>
            <option value="Fiksi">Fiksi</option>
            <option value="Non Fiksi">Non Fiksi</option>
            <option value="Pendidikan">Pendidikan</option>
            <option value="Teknologi">Teknologi</option>
            <option value="Sejarah">Sejarah</option>
        </select>
        @error('kategori')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Simpan</button>
        <a href="{{ route('buku.index') }}">Kembali</a>

    </form>

</body>
</html>
