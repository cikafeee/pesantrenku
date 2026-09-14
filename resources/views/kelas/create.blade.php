<!DOCTYPE html>
<html>

<head>
    <title>Tambah Kelas</title>
</head>

<body>
    <h1>Tambah Kelas</h1>

    <a href="{{ route('kelas.index') }}">Kembali</a>

    <br><br>

    @if ($errors->any())
    <div style="color: red;">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('kelas.store') }}" method="POST">
        @csrf

        <div>
            <label>Nama Kelas</label><br>
            <input type="text" name="nama_kelas" value="{{ old('nama_kelas') }}">
        </div>

        <br>

        <button type="submit">Simpan</button>
    </form>
</body>

</html>