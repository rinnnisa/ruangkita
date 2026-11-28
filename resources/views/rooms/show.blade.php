@extends('layouts.app')
@section('title',$room->name)
@section('content')
<a href="{{ route('rooms.index') }}" class="text-decoration-none">← Kembali ke daftar ruangan</a>
<div class="card p-4 mt-3"><div class="row g-4"><div class="col-md-4"><div class="room-symbol h-100 d-flex align-items-center justify-content-center" style="font-size:90px">🏫</div></div><div class="col-md-8"><span class="badge text-bg-success mb-2">Ruangan tersedia</span><h2 class="fw-bold">{{ $room->name }}</h2><p class="muted">📍 {{ $room->location }} · Kapasitas {{ $room->capacity }} orang</p><p>{{ $room->description }}</p><h6 class="fw-bold mt-4">Fasilitas</h6>@forelse($room->facilities as $facility)<span class="badge text-bg-light border me-1">{{ $facility->name }}</span>@empty<span class="muted">Belum ada fasilitas</span>@endforelse<div class="mt-4"><a class="btn btn-primary btn-lg" href="{{ route('bookings.create',$room) }}">Pesan Ruangan</a></div></div></div></div>
@endsection
