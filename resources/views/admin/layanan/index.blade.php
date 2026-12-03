@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Daftar Layanan Servis</h3>
    <div>
        <a href="{{ route('admin.layanan.pdf') }}" class="btn btn-secondary">Cetak Report PDF</a>
        <a href="{{ route('admin.layanan.create') }}" class="btn btn-danger">+ Tambah Layanan</a>
    </div>
</div>
<div class="card p-3 shadow-sm">
    <table class="table table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama Layanan</th>
                <th>Harga</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($services as $i => $s)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>
                    @php
                        if (file_exists(public_path($s->image))) {
                            $imgUrl = asset($s->image);
                        } elseif (file_exists(public_path('images/service/' . $s->image))) {
                            $imgUrl = asset('images/service/' . $s->image);
                        } else {
                            $imgUrl = asset('storage/' . $s->image);
                        }
                    @endphp
                    <img src="{{ $imgUrl }}" width="70" class="rounded">
                </td>
                <td>{{ $s->name }}</td>
                <td>{{ is_numeric($s->price) ? 'Rp ' . number_format((float)$s->price, 0, ',', '.') : $s->price }}</td>
                <td>{{ $s->description }}</td>
                <td>
                    <a href="{{ route('admin.layanan.edit', $s->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.layanan.destroy', $s->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus layanan ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection