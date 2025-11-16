<h2>Tambah Mahasiswa</h2>

<form action="{{ route('mahasiswa.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <label>Nama:</label><br>
    <input type="text" name="nama"><br><br>

    <label>NIM:</label><br>
    <input type="text" name="nim"><br><br>

    <label>Semester:</label><br>
    <input type="text" name="semester"><br><br>

    <label>Foto:</label><br>
    <input type="file" name="foto"><br><br>

    <button type="submit">Simpan</button>
</form>
