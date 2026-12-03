@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Daftar Artikel</h3>
    <a href="{{ route('admin.artikel.create') }}" class="btn btn-danger">+ Tambah Artikel</a>
</div>
<div class="card p-3 shadow-sm">
    <table class="table table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Judul</th>
                <th>Ringkasan Isi</th>
                <th>Penulis</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($articles as $i => $a)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>
                    <img src="{{ Str::startsWith($a->gambar, 'images/') ? asset($a->gambar) : asset('storage/'.$a->gambar) }}" width="70" class="rounded">
                </td>
                <td>{{ $a->judul }}</td>
                <td>
                    {{ Str::limit($a->konten, 80) }}
                    <br>
                    <a href="#" class="text-danger small fw-semibold text-decoration-none" data-bs-toggle="modal" data-bs-target="#detailArtikel{{ $a->id }}">
                        Baca isi lengkap &rarr;
                    </a>
                </td>
                <td>{{ $a->penulis }}</td>
                <td>
                    <a href="{{ route('admin.artikel.edit', $a->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.artikel.destroy', $a->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus artikel ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>

            <!-- Modal Isi Lengkap Artikel -->
            <div class="modal fade" id="detailArtikel{{ $a->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold">{{ $a->judul }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <img src="{{ Str::startsWith($a->gambar, 'images/') ? asset($a->gambar) : asset('storage/'.$a->gambar) }}" class="img-fluid rounded mb-3" style="max-height: 250px; width: 100%; object-fit: cover;">
                            <p class="text-muted small mb-2">Penulis: <strong>{{ $a->penulis }}</strong></p>
                            <p style="line-height: 1.8; white-space: pre-line;">{{ $a->konten }}</p>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </tbody>
    </table>
</div>
@endsection