@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<style>
    .compact-wrap { font-size: 0.9rem; }
    .compact-hero { padding: 1.5rem 1.75rem !important; border-radius: 16px; }
    .compact-hero h2 { font-size: 1.45rem; }
    .room-card-icon { font-size: 2rem; line-height: 1; }
</style>

<div class="compact-wrap">
@if(auth()->user()->isAdmin())
    <div class="hero compact-hero mb-3">
        <span class="badge bg-white text-primary fw-semibold mb-1" style="font-size:0.72rem;">PANEL ADMINISTRATOR</span>
        <h2 class="fw-bold mb-1">Halo, {{ auth()->user()->name }}!</h2>
        <p class="mb-0 opacity-75 small">Pantau ketersediaan ruangan, kelola fasilitas, dan proses persetujuan reservasi pengguna.</p>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card p-3 h-100 border-start border-4 border-primary">
                <div class="small muted">Ruangan Aktif Ready</div>
                <div class="fs-3 fw-bold mt-1">{{ $stats['rooms'] }}</div>
                <a href="{{ route('admin.rooms.index') }}" class="small text-decoration-none mt-1">Kelola data ruangan →</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 h-100 border-start border-4 border-warning">
                <div class="small muted">Menunggu Persetujuan</div>
                <div class="fs-3 fw-bold text-warning mt-1">{{ $stats['pending'] }}</div>
                <a href="{{ route('bookings.index') }}" class="small text-decoration-none mt-1">Lihat antrean persetujuan →</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 h-100 border-start border-4 border-success">
                <div class="small muted">Total Seluruh Reservasi</div>
                <div class="fs-3 fw-bold text-success mt-1">{{ $stats['all_bookings'] }}</div>
                <a href="{{ route('admin.facilities.index') }}" class="small text-decoration-none mt-1">Kelola fasilitas ({{ $facilities->count() }}) →</a>
            </div>
        </div>
    </div>

    <div class="card p-3 mb-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h6 class="fw-bold mb-0">Persetujuan Reservasi Masuk</h6>
                <small class="muted">Setujui atau tolak pengajuan peminjaman ruangan secara langsung</small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.rooms.create') }}" class="btn btn-outline-primary btn-sm">+ Tambah Ruangan</a>
                <a href="{{ route('bookings.index') }}" class="btn btn-primary btn-sm">Semua Reservasi</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead>
                    <tr>
                        <th>Ruangan</th>
                        <th>Pemesan</th>
                        <th>Tanggal & Waktu</th>
                        <th>Keperluan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentBookings as $booking)
                        <tr>
                            <td class="fw-semibold">{{ $booking->room->name }}</td>
                            <td>{{ $booking->user->name }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}
                                <span class="muted">({{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }})</span>
                            </td>
                            <td>{{ $booking->purpose }}</td>
                            <td>
                                @php
                                    $badge = match($booking->status) {
                                        'approved' => 'success',
                                        'rejected' => 'danger',
                                        'cancelled' => 'secondary',
                                        default => 'warning text-dark',
                                    };
                                @endphp
                                <span class="badge text-bg-{{ $badge }} text-uppercase">{{ $booking->status }}</span>
                            </td>
                            <td class="text-nowrap">
                                @if($booking->status === 'pending')
                                    <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" class="d-inline">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="approved">
                                        <button class="btn btn-sm btn-success py-0 px-2">Setujui</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" class="d-inline">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="rejected">
                                        <button class="btn btn-sm btn-outline-danger py-0 px-2">Tolak</button>
                                    </form>
                                @else
                                    <span class="small muted">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-3 muted">Belum ada pengajuan reservasi dari pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card p-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="fw-bold mb-0">Ringkasan Ruangan Ready ({{ $rooms->count() }})</h6>
            <a href="{{ route('admin.rooms.index') }}" class="btn btn-sm btn-outline-primary py-0 px-2">Kelola Semua</a>
        </div>
        <div class="row g-2">
            @foreach($rooms as $room)
                <div class="col-md-4">
                    <div class="border rounded-3 p-3 h-100">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="fw-bold">{{ $room->name }}</span>
                            <span class="badge text-bg-success">Ready</span>
                        </div>
                        <div class="small muted mb-1">📍 {{ $room->location }} · 👥 {{ $room->capacity }} org</div>
                        <div>
                            @foreach($room->facilities as $f)
                                <span class="badge text-bg-light border">{{ $f->name }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@else
    <div class="hero compact-hero mb-3">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-white text-primary fw-semibold mb-1" style="font-size:0.72rem;">BERANDA PEMINJAMAN RUANG</span>
                <h2 class="fw-bold mb-1">Halo, {{ auth()->user()->name }}!</h2>
                <p class="mb-0 opacity-75 small">Pilih ruangan yang ready di bawah ini, cek fasilitasnya, lalu klik tombol Pinjam / Pesan untuk langsung mengajukan reservasi.</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-2 mt-lg-0">
                <div class="d-inline-flex gap-3 bg-white bg-opacity-10 rounded-3 px-3 py-2 text-start">
                    <div>
                        <div style="font-size:0.75rem;" class="opacity-75">Ruangan Ready</div>
                        <div class="fs-4 fw-bold">{{ $stats['rooms'] }}</div>
                    </div>
                    <div class="vr"></div>
                    <div>
                        <div style="font-size:0.75rem;" class="opacity-75">Reservasi Saya</div>
                        <div class="fs-4 fw-bold">{{ $stats['my_bookings'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form method="GET" action="{{ route('dashboard') }}" class="card p-3 mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1">Cari Nama / Lokasi Ruangan</label>
                <input type="text" name="q" class="form-control form-control-sm" placeholder="Contoh: Ruang Diskusi A / Gedung D4" value="{{ request('q') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Kapasitas Minimal</label>
                <input type="number" name="capacity" min="1" class="form-control form-control-sm" placeholder="Contoh: 6" value="{{ request('capacity') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Fasilitas</label>
                <select name="facility" class="form-select form-select-sm">
                    <option value="">Semua Fasilitas</option>
                    @foreach($facilities as $facility)
                        <option value="{{ $facility->id }}" @selected(request('facility') == $facility->id)>{{ $facility->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">Cari</button>
                @if(request()->hasAny(['q', 'capacity', 'facility']))
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                @endif
            </div>
        </div>
    </form>

    <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="fw-bold mb-0">Ruangan Ready & Fasilitas</h5>
        <a href="{{ route('rooms.index') }}" class="btn btn-outline-primary btn-sm">Lihat Halaman Ruangan →</a>
    </div>

    <div class="row g-3 mb-4">
        @forelse($rooms as $room)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 overflow-hidden">
                    <div class="bg-success text-white fw-semibold py-2 px-3 d-flex justify-content-between align-items-center">
                        <span>{{ $room->name }}</span>
                        <span class="badge bg-white text-success" style="font-size:0.7rem;">READY</span>
                    </div>
                    <div class="p-3 d-flex flex-column h-100">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="room-card-icon">🏫</span>
                            <div>
                                <div class="small muted">📍 {{ $room->location }}</div>
                                <div class="small muted">👥 Maksimal {{ $room->capacity }} orang</div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="small fw-semibold mb-1">Fasilitas:</div>
                            @forelse($room->facilities as $facility)
                                <span class="badge text-bg-light border me-1 mb-1">✓ {{ $facility->name }}</span>
                            @empty
                                <span class="small muted">Fasilitas standar</span>
                            @endforelse
                        </div>
                        <div class="mt-auto d-flex gap-2">
                            <a href="{{ route('rooms.show', $room) }}" class="btn btn-outline-primary btn-sm w-50">Detail</a>
                            <a href="{{ route('bookings.create', $room) }}" class="btn btn-success btn-sm fw-semibold w-50">Pinjam / Pesan</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card p-4 text-center muted">Tidak ada ruangan ready yang sesuai kriteria pencarian.</div>
            </div>
        @endforelse
    </div>

    <div class="card p-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
                <h6 class="fw-bold mb-0">Reservasi Terbaru Saya</h6>
                <small class="muted">Pantau status pengajuan ruanganmu secara real-time</small>
            </div>
            <a href="{{ route('bookings.index') }}" class="btn btn-outline-secondary btn-sm">Semua Reservasi</a>
        </div>

        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead>
                    <tr>
                        <th>Ruangan</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Keperluan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentBookings as $booking)
                        <tr>
                            <td class="fw-semibold">{{ $booking->room->name }}</td>
                            <td>{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}</td>
                            <td>{{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }}</td>
                            <td>{{ $booking->purpose }}</td>
                            <td>
                                @php
                                    $badge = match($booking->status) {
                                        'approved' => 'success',
                                        'rejected' => 'danger',
                                        'cancelled' => 'secondary',
                                        default => 'warning text-dark',
                                    };
                                @endphp
                                <span class="badge text-bg-{{ $badge }} text-uppercase">{{ $booking->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-3 muted">
                                Belum ada reservasi. Klik tombol hijau <strong>Pinjam / Pesan</strong> pada salah satu ruangan ready di atas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif
</div>
@endsection