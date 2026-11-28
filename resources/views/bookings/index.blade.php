@extends('layouts.app')
@section('title','Daftar Reservasi')
@section('content')
<div class="mb-4"><h2 class="fw-bold">Daftar Reservasi</h2><p class="muted mb-0">{{ auth()->user()->isAdmin() ? 'Kelola dan pantau seluruh permintaan reservasi.' : 'Pantau status pemesanan ruang diskusimu.' }}</p></div>
<div class="card p-3"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Ruangan</th>@if(auth()->user()->isAdmin())<th>Pemesan</th>@endif<th>Tanggal</th><th>Waktu</th><th>Keperluan</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse($bookings as $booking)<tr><td class="fw-semibold">{{ $booking->room->name }}</td>@if(auth()->user()->isAdmin())<td>{{ $booking->user->name }}</td>@endif<td>{{ $booking->booking_date->format('d/m/Y') }}</td><td>{{ substr($booking->start_time,0,5) }}–{{ substr($booking->end_time,0,5) }}</td><td>{{ $booking->purpose }}</td><td><span class="badge rounded-pill text-bg-{{ $booking->status === 'approved' ? 'success' : (in_array($booking->status,['rejected','cancelled']) ? 'danger' : 'warning') }}">{{ ucfirst($booking->status) }}</span></td><td class="text-nowrap">
@if($booking->status === 'pending' && ($booking->user_id === auth()->id() || auth()->user()->isAdmin()))
<form class="d-inline" method="POST" action="{{ route('bookings.cancel',$booking) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-secondary">Batalkan</button></form>@endif
@if(auth()->user()->isAdmin() && $booking->status === 'pending')
<form class="d-inline" method="POST" action="{{ route('admin.bookings.status',$booking) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="approved"><button class="btn btn-sm btn-success">Setujui</button></form>
<form class="d-inline" method="POST" action="{{ route('admin.bookings.status',$booking) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="rejected"><button class="btn btn-sm btn-outline-danger">Tolak</button></form>@endif
</td></tr>
@empty<tr><td colspan="7" class="text-center muted py-4">Belum ada reservasi.</td></tr>@endforelse
</tbody></table></div></div>
@endsection
