@extends('layouts.app')
@section('title', 'Kelola Ruangan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
    <div>
        <h2 class="fw-bold mb-1">Kelola Ruangan</h2>
        <p class="muted mb-0">Admin dapat mencari, menambah, mengubah, dan menghapus data ruangan.</p>
    </div>
    <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary">+ Tambah Ruangan</a>
</div>

<form method="GET" action="{{ route('admin.rooms.index') }}" class="card p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-semibold mb-1">Nama / Lokasi Ruangan</label>
            <input type="text" name="q" class="form-control" placeholder="Cari nama atau lokasi..." value="{{ request('q') }}">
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
                <a href="{{ route('admin.rooms.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </div>
</form>

<div class="card p-3"> 
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Lokasi</th>
                    <th>Kapasitas</th>
                    <th>Fasilitas</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rooms as $room)
                    <tr>
                        <td class="fw-semibold">{{ $room->name }}</td>
                        <td>{{ $room->location }}</td>
                        <td>{{ $room->capacity }} orang</td>
                        <td>{{ $room->facilities->pluck('name')->join(', ') ?: '-' }}</td>
                        <td>
                            <span class="badge text-bg-{{ $room->is_active ? 'success' : 'secondary' }}">
                                {{ $room->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-nowrap">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.rooms.edit', $room) }}">Edit</a>
                            <form class="d-inline" method="POST" action="{{ route('admin.rooms.destroy', $room) }}" onsubmit="return confirm('Hapus ruangan ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 muted">Data ruangan tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection