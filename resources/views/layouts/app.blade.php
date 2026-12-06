<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#102b25">
    <title>@yield('title', 'Find your place') · Haven</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root{--ink:#172a25;--muted:#75817b;--green:#1d5848;--green-dark:#123c32;--mint:#eaf2ed;--cream:#f8f8f5;--line:#e7eae5;--gold:#e5b968}
        *{box-sizing:border-box}body{background:var(--cream);color:var(--ink);font-family:'DM Sans',sans-serif}h1,h2,h3,h4,.navbar-brand{font-family:'Manrope',sans-serif;letter-spacing:-.035em}.navbar{background:rgba(255,255,255,.96);border-bottom:1px solid var(--line);backdrop-filter:blur(16px)}.navbar-brand{font-weight:800;font-size:1.35rem;color:var(--green)!important}.brand-mark{display:inline-grid;place-items:center;background:var(--green);color:white;width:32px;height:32px;border-radius:10px;margin-right:8px;font-size:1rem}.nav-link{color:#53615b;font-weight:600}.nav-link:hover,.nav-link.active{color:var(--green)}.btn{border-radius:10px;font-weight:700;padding:.68rem 1rem}.btn-primary{background:var(--green);border-color:var(--green)}.btn-primary:hover,.btn-primary:focus{background:var(--green-dark);border-color:var(--green-dark)}.btn-outline-primary{color:var(--green);border-color:#b9cbc2}.btn-outline-primary:hover{background:var(--green);border-color:var(--green)}.btn-warning{background:var(--gold);border-color:var(--gold);color:#32240c}.page-wrap{min-height:calc(100vh - 150px)}.hero{position:relative;overflow:hidden;border-radius:26px;background:linear-gradient(112deg,rgba(13,44,36,.94),rgba(22,71,57,.84)),url('https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=2000&q=85') center 53%/cover;color:#fff;padding:clamp(2.5rem,7vw,6.6rem);margin:1.75rem 0 3rem}.hero:after{content:'';position:absolute;width:380px;height:380px;border:1px solid #ffffff24;border-radius:50%;right:-100px;top:-150px;box-shadow:0 0 0 44px #ffffff0b,0 0 0 90px #ffffff08}.hero-content{position:relative;z-index:1;max-width:680px}.eyebrow{font-size:.77rem;letter-spacing:.16em;text-transform:uppercase;font-weight:700;color:var(--gold)}.hero h1{font-size:clamp(2.5rem,6vw,4.7rem);line-height:1.05;font-weight:800;margin:1rem 0}.hero p{color:#e2ebe6;font-size:1.1rem;max-width:550px}.section-title{font-size:1.85rem;font-weight:800}.section-subtitle{color:var(--muted)}.listing-card{height:100%;border:1px solid var(--line);border-radius:18px;background:white;overflow:hidden;transition:transform .2s,box-shadow .2s}.listing-card:hover{transform:translateY(-4px);box-shadow:0 18px 42px #20352b12}.listing-photo{height:230px;width:100%;object-fit:cover;background:#e8eee9}.listing-photo-placeholder{height:230px;display:grid;place-items:center;background:linear-gradient(135deg,#eaf2ed,#dce8df);color:#7a9988;font-size:2.5rem}.listing-body{padding:1.25rem}.listing-price{color:var(--green);font-family:'Manrope',sans-serif;font-weight:800;font-size:1.25rem}.listing-title{font-size:1.15rem;font-weight:800;margin:.35rem 0}.listing-location,.listing-meta{color:var(--muted);font-size:.9rem}.listing-description{color:#59645e;line-height:1.6}.divider{border-color:var(--line);opacity:1}.form-panel,.auth-panel{background:white;border:1px solid var(--line);border-radius:20px;box-shadow:0 14px 40px #1a332508}.form-control{border-color:#dce2dd;border-radius:10px;padding:.75rem .9rem}.form-control:focus{border-color:#719989;box-shadow:0 0 0 .2rem #1d58481a}.form-label{font-weight:700;color:#35443d}.text-muted{color:var(--muted)!important}.empty-state{border:1px dashed #cbd7cf;border-radius:18px;background:#fff;padding:4rem 1.5rem}.alert{border-radius:12px;border:0}.site-footer{border-top:1px solid var(--line);color:var(--muted);font-size:.9rem}.pagination{--bs-pagination-color:var(--green);--bs-pagination-active-bg:var(--green);--bs-pagination-active-border-color:var(--green)}
        @media(max-width:767px){.hero{border-radius:18px;margin-top:1rem;padding:2.5rem 1.5rem}.hero h1{font-size:2.6rem}.listing-photo,.listing-photo-placeholder{height:205px}.navbar .container{gap:.5rem}.nav-actions{flex-wrap:wrap;justify-content:flex-end}}
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg sticky-top"><div class="container py-2">
    <a class="navbar-brand d-flex align-items-center" href="{{ route('properties.index') }}"><span class="brand-mark"><i class="bi bi-house-heart-fill"></i></span>Haven</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteNav" aria-controls="siteNav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="siteNav"><div class="navbar-nav ms-auto align-items-lg-center gap-lg-3 mt-3 mt-lg-0">
        @auth
            <a class="nav-link" href="{{ route('properties.index') }}">Explore homes</a>
            <a class="nav-link" href="{{ route('properties.mine') }}">My listings</a>
            <a class="btn btn-primary btn-sm" href="{{ route('properties.create') }}"><i class="bi bi-plus-lg me-1"></i>List a property</a>
            <span class="nav-link small">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-primary btn-sm">Log out</button></form>
        @else
            <a class="nav-link" href="{{ route('login') }}">Log in</a><a class="btn btn-primary btn-sm" href="{{ route('register') }}">Create account</a>
        @endauth
    </div></div>
</div></nav>
<main class="container page-wrap py-3">
    @if(session('success'))<div class="alert alert-success alert-dismissible fade show" role="alert"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>@endif
    @if($errors->any())<div class="alert alert-danger" role="alert"><strong>Please review the following:</strong><ul class="mb-0 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @yield('content')
</main>
<footer class="site-footer mt-5 py-4"><div class="container d-flex flex-column flex-sm-row justify-content-between gap-2"><span><strong class="text-dark">Haven</strong> · A place to find what feels like home.</span><span>Discover thoughtfully shared properties.</span></div></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
