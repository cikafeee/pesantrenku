@extends('layouts.app')

@section('title', 'Tambah Santri')

@section('content')
<h1>Tambah Santri</h1>

<a href="{{ route('santri.index') }}" class="btn btn-secondary">Kembali</a>

<br><br>

@if ($errors->any())
<div class="alert-error">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('santri.store') }}" method="POST">
    @csrf

    <div class="form-group">
        <label>NIS</label><br>
        <input type="text" name="nis" value="{{ old('nis') }}">
    </div>

    <div class="form-group">
        <label>Nama Santri</label><br>
        <input type="text" name="nama_santri" value="{{ old('nama_santri') }}">
    </div>

    <div class="form-group">
        <label>Jenis Kelamin</label><br>
        <select name="jenis_kelamin">
            <option value="">-- Pilih --</option>
            <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
            <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
        </select>
    </div>

    <div class="form-group">
        <label>Tanggal Lahir</label><br>
        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}">
    </div>

    <div class="form-group">
        <label>Alamat</label><br>
        <textarea name="alamat">{{ old('alamat') }}</textarea>
    </div>

    <div class="form-group">
        <label>No HP Wali</label><br>
        <input type="text" name="no_hp_wali" value="{{ old('no_hp_wali') }}">
    </div>

    <div class="form-group">
        <label>Kelas</label><br>
        <select name="kelas_id">
            <option value="">-- Pilih Kelas --</option>
            @foreach ($kelas as $item)
            <option value="{{ $item->id_kelas }}" {{ old('kelas_id') == $item->id_kelas ? 'selected' : '' }}>
                {{ $item->nama_kelas }}
            </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Halaqah</label><br>
        <select name="halaqah_id">
            <option value="">-- Pilih Halaqah --</option>
            @foreach ($halaqah as $item)
            <option value="{{ $item->id_halaqah }}" {{ old('halaqah_id') == $item->id_halaqah ? 'selected' : '' }}>
                {{ $item->nama_halaqah }} - {{ $item->grade_halaqah }}
            </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Status</label><br>
        <select name="status">
            <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="Tidak Aktif" {{ old('status') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
        </select>
    </div>

    <button type="submit" class="btn">Simpan</button>
</form>
@endsection