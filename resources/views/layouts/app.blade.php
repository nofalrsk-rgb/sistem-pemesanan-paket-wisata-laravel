<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title','Explore Indonesia')</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root{--navy:#10243a;--teal:#087e8b;--sand:#f4f7fa}body{background:var(--sand);color:#233044;font-family:system-ui,sans-serif}
.navbar{background:var(--navy)}.navbar-brand{font-weight:800;letter-spacing:.3px}.hero{background:linear-gradient(110deg,rgba(8,35,57,.88),rgba(8,126,139,.55)),url('https://images.unsplash.com/photo-1530789253388-582c481c54b0?auto=format&fit=crop&w=1800&q=85') center/cover;color:white;border-radius:0 0 28px 28px}
.btn-teal{background:var(--teal);color:white}.btn-teal:hover{background:#066773;color:white}.card{border:0;border-radius:16px;box-shadow:0 8px 24px #17324d0d}.card-img-top{height:190px;object-fit:cover;border-radius:16px 16px 0 0}.muted{color:#718096}.stat{font-size:1.7rem;font-weight:800}
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark"><div class="container">
<a class="navbar-brand" href="{{ route('home') }}">✦ Explore Indonesia</a>
<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="nav"><ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
<li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Paket Wisata</a></li>
@auth
<li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
@if(auth()->user()->role==='user')<li class="nav-item"><a class="nav-link" href="{{ route('bookings.mine') }}">Pemesanan Saya</a></li>@endif
@if(auth()->user()->role==='admin')
<li class="nav-item"><a class="nav-link" href="{{ route('admin.destinasi.index') }}">Destinasi</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('admin.paket.index') }}">Kelola Paket</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('admin.payments.index') }}">Pembayaran</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('admin.reports.index') }}">Laporan</a></li>
@endif
<li class="nav-item"><span class="nav-link">{{ auth()->user()->name }}</span></li>
<li class="nav-item"><form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-light">Keluar</button></form></li>
@else
<li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Masuk</a></li><li class="nav-item"><a class="btn btn-sm btn-light" href="{{ route('register') }}">Daftar</a></li>
@endauth
</ul></div></div></nav>
<main>@if(session('success'))<div class="container mt-3"><div class="alert alert-success">{{ session('success') }}</div></div>@endif
@if($errors->any())<div class="container mt-3"><div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div></div>@endif
@yield('content')</main>
<footer class="container py-5 text-center muted small">© {{ date('Y') }} Explore Indonesia · Jelajahi keindahan Nusantara</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
