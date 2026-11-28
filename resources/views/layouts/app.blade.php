<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'RuangKita') | RuangKita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root{--navy:#172b4d;--blue:#356da8;--pale:#edf3fa}
        body{background:#f5f7fb;color:#19283d;font-family:system-ui,-apple-system,"Segoe UI",sans-serif}
        .navbar{background:var(--navy)}.brand{font-weight:800;letter-spacing:.3px}
        .hero{background:linear-gradient(120deg,#172b4d,#356da8);color:#fff;border-radius:22px}
        .card{border:0;border-radius:18px;box-shadow:0 8px 26px rgba(20,40,70,.055)}
        .btn-primary{background:var(--blue);border-color:var(--blue)}
        .btn-primary:hover{background:#285781;border-color:#285781}
        .muted{color:#77859a}.table>:not(caption)>*>*{padding:.85rem .65rem}
        .room-symbol{background:var(--pale);border-radius:16px;padding:25px;font-size:48px;text-align:center}
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
 <div class="container">
  <a class="navbar-brand brand" href="{{ route('dashboard') }}">RuangKita<span class="text-info">.</span></a>
  @auth
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="navMain">
   <div class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
    <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
    <a class="nav-link" href="{{ route('rooms.index') }}">Ruangan</a>
    <a class="nav-link" href="{{ route('bookings.index') }}">Reservasi</a>
    @if(auth()->user()->isAdmin())
     <a class="nav-link" href="{{ route('admin.rooms.index') }}">Kelola Ruangan</a>
     <a class="nav-link" href="{{ route('admin.facilities.index') }}">Fasilitas</a>
    @endif
    <span class="navbar-text text-white small">{{ auth()->user()->name }}</span>
    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-light">Keluar</button></form>
   </div>
  </div>
  @endauth
 </div>
</nav>
<main class="container py-4">
 @if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
 @if(session('error'))<div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
 @if($errors->any())<div class="alert alert-danger"><strong>Periksa kembali input:</strong><ul class="mb-0 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
 @yield('content')
</main>
<footer class="container py-4 text-center small muted">RuangKita · Sistem Reservasi Ruang Diskusi Kampus</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
