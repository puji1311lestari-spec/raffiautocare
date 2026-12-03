@extends('admin.layout')
@section('content')
<h3 class="mb-3">Edit Layanan Servis</h3>
<div class="card p-4 shadow-sm">
    <form action="{{ route('admin.layanan.update', $layanan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nama Layanan</label>
            <input type="text" name="name" class="form-control" value="{{ $layanan->name }}" required>
        </div>
        <div class="mb-3">
            <label>Harga (Rp)</label>
            <input type="number" name="price" class="form-control" value="{{ $layanan->price }}" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control" rows="3" required>{{ $layanan->description }}</textarea>
        </div>
        <div class="mb-3">
            <label>Gambar (Kosongkan jika tidak ingin mengganti)</label>
            <input type="file" name="image" class="form-control">
        </div>
        <button type="submit" class="btn btn-danger">Update</button>
        <a href="{{ route('admin.layanan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection