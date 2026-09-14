<!DOCTYPE html>
<html>

<head>
    <title>Edit Kelas</title>
</head>

<body>
    <h1>Edit Kelas</h1>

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

    <form action="{{ route('kelas.update', $kelas->id_kelas) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Nama Kelas</label><br>
            <input type="text" name="nama_kelas" value="{{ old('nama_kelas', $kelas->nama_kelas) }}">
        </div>

        <br>

        <button type="submit">Update</button>
    </form>
</body>

</html>