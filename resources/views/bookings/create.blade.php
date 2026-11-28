@extends('layouts.app')
@section('title', 'Buat Reservasi')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card p-4">
            <h3 class="fw-bold">Buat Reservasi</h3>
            <p class="muted">{{ $room->name }} · {{ $room->location }} · Maks. {{ $room->capacity }} orang</p>

            <form method="POST" action="{{ route('bookings.store') }}">
                @csrf
                <input type="hidden" name="room_id" value="{{ $room->id }}">

                <label class="form-label">Tanggal penggunaan</label>
                <input type="date" name="booking_date" min="{{ now()->toDateString() }}" class="form-control mb-3" required value="{{ old('booking_date', now()->addDay()->toDateString()) }}">

                <div class="row">
                    <div class="col">
                        <label class="form-label">Jam mulai</label>
                        <input type="time" name="start_time" class="form-control mb-3" required value="{{ old('start_time', '09:00') }}">
                    </div>
                    <div class="col">
                        <label class="form-label">Jam selesai</label>
                        <input type="time" name="end_time" class="form-control mb-3" required value="{{ old('end_time', '11:00') }}">
                    </div>
                </div>

                <label class="form-label">Keperluan reservasi</label>
                <textarea name="purpose" class="form-control mb-3" rows="3" maxlength="255" placeholder="Contoh: Diskusi kelompok mata kuliah Framework" required>{{ old('purpose') }}</textarea>

                <div class="alert alert-info small">
                    Reservasi akan berstatus <strong>Pending</strong> sampai admin menyetujui. Pastikan jadwal tidak bertabrakan.
                </div>

                <button type="submit" class="btn btn-primary">Kirim Reservasi</button>
                <a href="{{ route('rooms.index') }}" class="btn btn-light">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection