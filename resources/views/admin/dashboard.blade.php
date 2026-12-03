@extends('admin.layout')
@section('content')
<h3 class="mb-4">Dashboard Admin</h3>
<div class="row">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3">
            <h6 class="text-muted">Total Layanan Servis</h6>
            <h2 class="fw-bold text-danger">{{ $totalLayanan }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3">
            <h6 class="text-muted">Total Artikel</h6>
            <h2 class="fw-bold text-dark">{{ $totalArtikel }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3">
            <h6 class="text-muted">Total Galeri Foto</h6>
            <h2 class="fw-bold text-secondary">{{ $totalGaleri }}</h2>
        </div>
    </div>
</div>
@endsection