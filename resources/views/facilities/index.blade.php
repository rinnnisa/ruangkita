@extends('layouts.app')
@section('title','Kelola Fasilitas')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><h2 class="fw-bold">Kelola Fasilitas</h2><p class="muted mb-0">Data fasilitas yang dapat dimiliki ruangan.</p></div><a href="{{ route('admin.facilities.create') }}" class="btn btn-primary">Tambah Fasilitas</a></div>
<div class="card p-3"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Nama fasilitas</th><th>Deskripsi</th><th>Digunakan pada</th><th>Aksi</th></tr></thead><tbody>
@forelse($facilities as $facility)<tr><td class="fw-semibold">{{ $facility->name }}</td><td>{{ $facility->description }}</td><td>{{ $facility->rooms_count }} ruangan</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.facilities.edit',$facility) }}">Edit</a><form class="d-inline" method="POST" action="{{ route('admin.facilities.destroy',$facility) }}" onsubmit="return confirm('Hapus fasilitas ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>@empty<tr><td colspan="4" class="text-center">Belum ada fasilitas.</td></tr>@endforelse
</tbody></table></div></div>
@endsection
