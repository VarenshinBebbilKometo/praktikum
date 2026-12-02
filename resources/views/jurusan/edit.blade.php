<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Jurusan</title>
</head>
<body>

    <h1>Ubah Data Jurusan</h1>

    <p>Silakan ubah data jurusan pada form berikut.</p>

    <div style="border:1px solid #ccc; padding:15px; width:420px;">

        <form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom:15px;">
                <label><b>Kode Jurusan</b></label><br>
                <input type="text" name="kode"
                    value="{{ old('kode', $jurusan->kode) }}"
                    style="width:100%; padding:8px; box-sizing:border-box;">

                @error('kode')
                    <p style="color:red">{{ $message }}</p>
                @enderror
            </div>

            <div style="margin-bottom:15px;">
                <label><b>Nama Jurusan</b></label><br>
                <input type="text" name="nama"
                    value="{{ old('nama', $jurusan->nama) }}"
                    style="width:100%; padding:8px; box-sizing:border-box;">

                @error('nama')
                    <p style="color:red">{{ $message }}</p>
                @enderror
            </div>

            <div style="margin-bottom:15px;">
                <label><b>Jenjang</b></label><br>
                <select name="jenjang"
                    style="width:100%; padding:8px; box-sizing:border-box;">
                    <option value="">-- Pilih Jenjang --</option>
                    <option value="S1" {{ old('jenjang', $jurusan->jenjang) == 'S1' ? 'selected' : '' }}>S1</option>
                    <option value="S2" {{ old('jenjang', $jurusan->jenjang) == 'S2' ? 'selected' : '' }}>S2</option>
                    <option value="S3" {{ old('jenjang', $jurusan->jenjang) == 'S3' ? 'selected' : '' }}>S3</option>
                </select>

                @error('jenjang')
                    <p style="color:red">{{ $message }}</p>
                @enderror
            </div>

            <div style="margin-bottom:15px;">
                <label><b>Akreditasi</b></label><br>
                <select name="akreditasi"
                    style="width:100%; padding:8px; box-sizing:border-box;">
                    <option value="">-- Pilih Akreditasi --</option>
                    <option value="Unggul" {{ old('akreditasi', $jurusan->akreditasi) == 'Unggul' ? 'selected' : '' }}>Unggul</option>
                    <option value="Terakreditasi" {{ old('akreditasi', $jurusan->akreditasi) == 'Terakreditasi' ? 'selected' : '' }}>Terakreditasi</option>
                </select>

                @error('akreditasi')
                    <p style="color:red">{{ $message }}</p>
                @enderror
            </div>

            <div style="margin-bottom:15px;">
                <label><b>Keterangan</b></label><br>
                <textarea name="keterangan" rows="4"
                    style="width:100%; padding:8px; box-sizing:border-box;">{{ old('keterangan', $jurusan->keterangan) }}</textarea>

                @error('keterangan')
                    <p style="color:red">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit">Simpan Perubahan</button>

            <a href="{{ route('jurusan.index') }}">Batal</a>

        </form>

    </div>

</body>
</html>
