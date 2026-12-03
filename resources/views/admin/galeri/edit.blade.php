@extends('admin.layout')
@section('content')
<h3 class="mb-3">Edit Foto Galeri</h3>
<div class="card p-4 shadow-sm">
    <form action="{{ route('admin.galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Judul Foto</label>
            <input type="text" name="judul_foto" class="form-control" value="{{ $galeri->judul_foto }}" required>
        </div>
        <div class="mb-3">
            <label>Keterangan</label>
            <input type="text" name="keterangan" class="form-control" value="{{ $galeri->keterangan }}">
        </div>
        <div class="mb-3">
            <label>Foto Baru (Kosongkan jika tidak ingin mengganti)</label>
            <input type="file" name="gambar" class="form-control">
        </div>
        <button type="submit" class="btn btn-danger">Update</button>
        <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection