@extends('layouts.app')
@section('title', 'Log in to Haven')
@section('content')
<div class="row justify-content-center py-5"><div class="col-md-7 col-lg-5"><div class="auth-panel p-4 p-md-5"><div class="text-center mb-4"><span class="brand-mark mx-auto mb-3" style="width:48px;height:48px;font-size:1.2rem"><i class="bi bi-house-heart-fill"></i></span><div class="eyebrow text-success">Good to see you again</div><h1 class="h2 fw-bold mt-2">Welcome back</h1><p class="text-muted">Log in to manage your Haven account.</p></div><form method="POST" action="{{ route('login.store') }}">@csrf
<div class="mb-3"><label class="form-label" for="email">Email address</label><input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="you@example.com"></div>
<div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" id="password" name="password" type="password" required autocomplete="current-password" placeholder="Your password"></div>
<div class="form-check mb-4"><input class="form-check-input" id="remember" name="remember" type="checkbox" value="1"><label class="form-check-label text-muted" for="remember">Keep me signed in</label></div>
<button class="btn btn-primary w-100">Log in <i class="bi bi-arrow-right ms-1"></i></button></form><p class="text-center text-muted mt-4 mb-0">New to Haven? <a class="fw-bold text-success text-decoration-none" href="{{ route('register') }}">Create an account</a></p></div></div></div>
@endsection
