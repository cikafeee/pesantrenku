<!DOCTYPE html>
<html>

<head>
    <title>Tambah Halaqah</title>
</head>

<body>
    <h1>Tambah Halaqah</h1>

    <a href="{{ route('halaqah.index') }}">Kembali</a>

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

    <form action="{{ route('halaqah.store') }}" method="POST">
        @csrf

        <div>
            <label>Nama Halaqah</label><br>
            <input type="text" name="nama_halaqah" value="{{ old('nama_halaqah') }}">
        </div>

        <br>

        <div>
            <label>Grade Halaqah</label><br>
            <input type="text" name="grade_halaqah" value="{{ old('grade_halaqah') }}">
        </div>

        <br>

        <button type="submit">Simpan</button>
    </form>
</body>

</html>