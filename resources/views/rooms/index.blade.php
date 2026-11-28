@extends('layouts.app')
@section('title', 'Daftar Ruangan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
    <div>
        <h2 class="fw-bold mb-1">Temukan Ruang Diskusi</h2>
        <p class="muted mb-0">Cari dan pilih ruangan sesuai kebutuhan kelompokmu.</p>
    </div>
</div>

<form method="GET" action="{{ route('rooms.index') }}" class="card p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-semibold mb-1">Nama / Lokasi Ruangan</label>
            <input type="text" name="q" class="form-control" placeholder="Contoh: Ruang Diskusi A / Gedung D4" value="{{ request('q') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Kapasitas Minimal</label>
            <input type="number" name="capacity" min="1" class="form-control" placeholder="Contoh: 6" value="{{ request('capacity') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Fasilitas</label>
            <select name="facility" class="form-select">
                <option value="">Semua Fasilitas</option>
                @foreach($facilities as $facility)
                    <option value="{{ $facility->id }}" @selected(request('facility') == $facility->id)>
                        {{ $facility->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100">Cari</button>
            @if(request()->hasAny(['q', 'capacity', 'facility']))
                <a href="{{ route('rooms.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </div>
</form>

<div class="row g-4">
    @forelse($rooms as $room)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 p-3">
                <div class="room-symbol mb-3">🏫</div>
                <h5 class="fw-bold">{{ $room->name }}</h5>
                <p class="muted mb-1">📍 {{ $room->location }}</p>
                <p class="muted">👥 Maksimal {{ $room->capacity }} orang</p>
                <div class="mb-3">
                    @forelse($room->facilities as $facility)
                        <span class="badge text-bg-light border me-1 mb-1">{{ $facility->name }}</span>
                    @empty
                        <span class="small muted">Belum ada fasilitas</span>
                    @endforelse
                </div>
                <div class="mt-auto d-flex gap-2">
                    <a class="btn btn-outline-primary w-50" href="{{ route('rooms.show', $room) }}">Detail</a>
                    <a class="btn btn-primary w-50" href="{{ route('bookings.create', $room) }}">Pesan</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card p-5 text-center muted">Tidak ada ruangan aktif yang sesuai kriteria pencarian.</div>
        </div>
    @endforelse
</div>
@endsection