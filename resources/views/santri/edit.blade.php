<!DOCTYPE html>
<html>

<head>
    <title>Edit Santri</title>
</head>

<body>
    <h1>Edit Santri</h1>

    <a href="{{ route('santri.index') }}">Kembali</a>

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

    <form action="{{ route('santri.update', $santri->id_santri) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>NIS</label><br>
            <input type="text" name="nis" value="{{ old('nis', $santri->nis) }}">
        </div>

        <br>

        <div>
            <label>Nama Santri</label><br>
            <input type="text" name="nama_santri" value="{{ old('nama_santri', $santri->nama_santri) }}">
        </div>

        <br>

        <div>
            <label>Jenis Kelamin</label><br>
            <select name="jenis_kelamin">
                <option value="">-- Pilih --</option>
                <option value="Laki-laki" {{ old('jenis_kelamin', $santri->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ old('jenis_kelamin', $santri->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>

        <br>

        <div>
            <label>Tanggal Lahir</label><br>
            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $santri->tanggal_lahir) }}">
        </div>

        <br>

        <div>
            <label>Alamat</label><br>
            <textarea name="alamat">{{ old('alamat', $santri->alamat) }}</textarea>
        </div>

        <br>

        <div>
            <label>No HP Wali</label><br>
            <input type="text" name="no_hp_wali" value="{{ old('no_hp_wali', $santri->no_hp_wali) }}">
        </div>

        <br>

        <div>
            <label>Kelas</label><br>
            <select name="kelas_id">
                <option value="">-- Pilih Kelas --</option>
                @foreach ($kelas as $item)
                <option value="{{ $item->id_kelas }}" {{ old('kelas_id', $santri->kelas_id) == $item->id_kelas ? 'selected' : '' }}>
                    {{ $item->nama_kelas }}
                </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label>Halaqah</label><br>
            <select name="halaqah_id">
                <option value="">-- Pilih Halaqah --</option>
                @foreach ($halaqah as $item)
                <option value="{{ $item->id_halaqah }}" {{ old('halaqah_id', $santri->halaqah_id) == $item->id_halaqah ? 'selected' : '' }}>
                    {{ $item->nama_halaqah }} - {{ $item->grade_halaqah }}
                </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label>Status</label><br>
            <select name="status">
                <option value="Aktif" {{ old('status', $santri->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Tidak Aktif" {{ old('status', $santri->status) == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
        </div>

        <br>

        <button type="submit">Update</button>
    </form>
</body>

</html>