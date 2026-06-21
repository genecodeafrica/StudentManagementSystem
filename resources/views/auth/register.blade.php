@extends('layouts.app')

@section('title', 'Register - Federal Polytechnic Bauchi')
@section('page-title', 'Register')

@section('content')
<div class="animate-fade-in">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="form-card text-center">
                <div class="mb-4">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" style="width: 80px; height: 80px; object-fit: contain;">
                </div>
                <h4 class="fw-bold mb-1" style="color: var(--primary-green);">Create Account</h4>
                <p class="text-muted mb-4">Register as Student, Teacher, or Admin</p>

                @if($errors->any())
                    <div class="alert-fpb alert-fpb-danger mb-3">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    <div class="mb-3 text-start">
                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control-fpb w-100" value="{{ old('name') }}" placeholder="Enter your full name" required>
                    </div>
                    <div class="mb-3 text-start">
                        <label class="form-label">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control-fpb w-100" value="{{ old('email') }}" placeholder="Enter your email" required>
                    </div>
                    <div class="mb-3 text-start">
                        <label class="form-label">Account Type <span class="text-danger">*</span></label>
                        <select name="role" class="form-control-fpb w-100" required>
                            <option value="">Select Account Type</option>
                            <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Student</option>
                            <option value="teacher" {{ old('role') == 'teacher' ? 'selected' : '' }}>Teacher</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrator</option>
                        </select>
                    </div>
                    <div class="mb-3 text-start">
                        <label class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control-fpb w-100" placeholder="Minimum 6 characters" required>
                    </div>
                    <div class="mb-3 text-start">
                        <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" class="form-control-fpb w-100" placeholder="Confirm your password" required>
                    </div>
                    <button type="submit" class="btn-fpb btn-fpb-success w-100 mb-3">
                        <i class="bi bi-person-plus"></i> Create Account
                    </button>
                    <p class="text-muted mb-0" style="font-size: 0.85rem;">
                        Already have an account? <a href="{{ route('login') }}" style="color: var(--primary-green); font-weight: 600;">Sign in here</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
