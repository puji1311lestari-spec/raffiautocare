@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Galeri Bengkel</h3>
    <a href="{{ route('admin.galeri.create') }}" class="btn btn-danger">+ Tambah Foto</a>
</div>
<div class="card p-3 shadow-sm">
    <table class="table table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Judul Foto</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($galleries as $i => $g)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>
                    <img src="{{ Str::startsWith($g->gambar, 'images/') ? asset($g->gambar) : asset('storage/'.$g->gambar) }}" width="70" class="rounded">
                </td>
                <td>{{ $g->judul_foto }}</td>
                <td>{{ $g->keterangan }}</td>
                <td>
                    <a href="{{ route('admin.galeri.edit', $g->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.galeri.destroy', $g->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus foto ini?')">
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