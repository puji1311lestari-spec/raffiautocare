@extends('admin.layout')
@section('content')
<h3 class="mb-3">Tambah Layanan Servis</h3>
<div class="card p-4 shadow-sm">
    <form action="{{ route('admin.layanan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Nama Layanan</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Harga (Rp)</label>
            <input type="number" name="price" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control" rows="3" required></textarea>
        </div>
        <div class="mb-3">
            <label>Gambar</label>
            <input type="file" name="image" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-danger">Simpan</button>
        <a href="{{ route('admin.layanan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection