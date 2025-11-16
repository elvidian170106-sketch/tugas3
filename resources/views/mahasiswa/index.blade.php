<h2>Data Mahasiswa</h2>

<a href="{{ route('mahasiswa.create') }}">Tambah Data</a>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>NIM</th>
        <th>Semester</th>
        <th>Foto</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $mhs)
    <tr>
        <td>{{ $mhs->id }}</td>
        <td>{{ $mhs->nama }}</td>
        <td>{{ $mhs->nim }}</td>
        <td>{{ $mhs->semester }}</td>
        <td>
            @if($mhs->foto)
                <img src="/foto/{{ $mhs->foto }}" width="80">
            @endif
        </td>
        <td>
            <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
