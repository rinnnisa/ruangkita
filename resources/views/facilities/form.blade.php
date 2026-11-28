@extends('layouts.app')
@section('title',$facility->exists ? 'Edit Fasilitas' : 'Tambah Fasilitas')
@section('content')
<div class="row justify-content-center"><div class="col-lg-7"><div class="card p-4"><h3 class="fw-bold">{{ $facility->exists ? 'Edit Fasilitas' : 'Tambah Fasilitas' }}</h3>
<form method="POST" action="{{ $facility->exists ? route('admin.facilities.update',$facility) : route('admin.facilities.store') }}">@csrf @if($facility->exists)@method('PUT')@endif
<label class="form-label">Nama fasilitas</label><input class="form-control mb-3" name="name" value="{{ old('name',$facility->name) }}" required>
<label class="form-label">Deskripsi</label><textarea class="form-control mb-3" name="description" rows="3">{{ old('description',$facility->description) }}</textarea>
<button class="btn btn-primary">Simpan</button> <a href="{{ route('admin.facilities.index') }}" class="btn btn-light">Kembali</a></form></div></div></div>
@endsection
