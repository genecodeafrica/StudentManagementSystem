@extends('layouts.app')

@section('title', 'Login - Federal Polytechnic Bauchi')
@section('page-title', 'Login')

@section('content')
<div class="animate-fade-in">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="form-card text-center">
                <div class="mb-4">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" style="width: 80px; height: 80px; object-fit: contain;">
                </div>
                <h4 class="fw-bold mb-1" style="color: var(--primary-green);">Welcome Back</h4>
                <p class="text-muted mb-4">Sign in to your account</p>

                @if($errors->any())
                    <div class="alert-fpb alert-fpb-danger mb-3">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3 text-start">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control-fpb w-100" value="{{ old('email') }}" placeholder="Enter your email" required>
                    </div>
                    <div class="mb-3 text-start">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control-fpb w-100" placeholder="Enter your password" required>
                    </div>
                    <div class="mb-3 d-flex justify-content-between align-items-center">
                        <div class="form-check">
                            <input type="checkbox" name="remember" class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember" style="font-size: 0.85rem;">Remember me</label>
                        </div>
                    </div>
                    <button type="submit" class="btn-fpb btn-fpb-success w-100 mb-3">
                        <i class="bi bi-box-arrow-in-right"></i> Sign In
                    </button>
                    <p class="text-muted mb-0" style="font-size: 0.85rem;">
                        Don't have an account? <a href="{{ route('register') }}" style="color: var(--primary-green); font-weight: 600;">Register here</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
