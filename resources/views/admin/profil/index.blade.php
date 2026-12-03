@extends('admin.layout')
@section('content')
<h3 class="mb-3">Profil Perusahaan</h3>
<div class="card p-4 shadow-sm">
    <form action="{{ route('admin.profil.update', $profil->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nama Bengkel</label>
            <input type="text" name="nama_bengkel" class="form-control" value="{{ $profil->nama_bengkel }}" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3" required>{{ $profil->deskripsi }}</textarea>
        </div>
        <div class="mb-3">
            <label>Visi & Misi</label>
            <textarea name="visi_misi" class="form-control" rows="3" required>{{ $profil->visi_misi }}</textarea>
        </div>
        <div class="mb-3">
            <label>Alamat Cabang</label>
            <textarea name="alamat" class="form-control" rows="3" required>{{ $profil->alamat }}</textarea>
        </div>
        <div class="mb-3">
            <label>Telepon</label>
            <input type="text" name="telepon" class="form-control" value="{{ $profil->telepon }}" required>
        </div>
        <div class="mb-3">
            <label>Jam Operasional</label>
            <input type="text" name="jam_operasional" class="form-control" value="{{ $profil->jam_operasional }}" required>
        </div>
        <button type="submit" class="btn btn-danger">Simpan Perubahan</button>
    </form>
</div>
@endsection