@extends('layouts.app')
@section('title',$room->exists ? 'Edit Ruangan' : 'Tambah Ruangan')
@section('content')
<div class="row justify-content-center"><div class="col-lg-8"><div class="card p-4"><h3 class="fw-bold">{{ $room->exists ? 'Edit Ruangan' : 'Tambah Ruangan' }}</h3><p class="muted">Lengkapi informasi ruang diskusi.</p>
<form method="POST" action="{{ $room->exists ? route('admin.rooms.update',$room) : route('admin.rooms.store') }}">@csrf @if($room->exists)@method('PUT')@endif
<label class="form-label">Nama ruangan</label><input class="form-control mb-3" name="name" value="{{ old('name',$room->name) }}" required>
<label class="form-label">Lokasi</label><input class="form-control mb-3" name="location" value="{{ old('location',$room->location) }}" required>
<label class="form-label">Kapasitas orang</label><input type="number" min="1" max="500" class="form-control mb-3" name="capacity" value="{{ old('capacity',$room->capacity) }}" required>
<label class="form-label">Deskripsi</label><textarea class="form-control mb-3" rows="3" name="description">{{ old('description',$room->description) }}</textarea>
<label class="form-label">Status</label><select name="is_active" class="form-select mb-3"><option value="1" @selected(old('is_active',(string)($room->is_active ?? 1))==='1')>Aktif</option><option value="0" @selected(old('is_active',(string)($room->is_active ?? 1))==='0')>Nonaktif</option></select>
<label class="form-label">Fasilitas</label><div class="border rounded-3 p-3 mb-3">@foreach($facilities as $facility)<label class="me-3 mb-2"><input type="checkbox" name="facilities[]" value="{{ $facility->id }}" @checked(in_array($facility->id, old('facilities',$room->facilities->pluck('id')->all())))> {{ $facility->name }}</label>@endforeach</div>
<button class="btn btn-primary">Simpan</button> <a href="{{ route('admin.rooms.index') }}" class="btn btn-light">Kembali</a></form></div></div></div>
@endsection
