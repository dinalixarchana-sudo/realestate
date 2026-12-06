@extends('layouts.app')
@section('title', 'Create your Haven account')
@section('content')
<div class="row justify-content-center py-5"><div class="col-md-7 col-lg-5"><div class="auth-panel p-4 p-md-5"><div class="text-center mb-4"><span class="brand-mark mx-auto mb-3" style="width:48px;height:48px;font-size:1.2rem"><i class="bi bi-house-heart-fill"></i></span><div class="eyebrow text-success">Welcome to Haven</div><h1 class="h2 fw-bold mt-2">Create your account</h1><p class="text-muted">Join the community and find your next place.</p></div><form method="POST" action="{{ route('register.store') }}">@csrf
<div class="mb-3"><label class="form-label" for="name">Full name</label><input class="form-control" id="name" name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="Your name"></div>
<div class="mb-3"><label class="form-label" for="email">Email address</label><input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" placeholder="you@example.com"></div>
<div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" id="password" name="password" type="password" required minlength="8" autocomplete="new-password" placeholder="At least 8 characters"></div>
<div class="mb-4"><label class="form-label" for="password_confirmation">Confirm password</label><input class="form-control" id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" placeholder="Enter your password again"></div>
<button class="btn btn-primary w-100">Create account <i class="bi bi-arrow-right ms-1"></i></button></form><p class="text-center text-muted mt-4 mb-0">Already have an account? <a class="fw-bold text-success text-decoration-none" href="{{ route('login') }}">Log in</a></p></div></div></div>
@endsection
