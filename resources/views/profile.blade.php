@extends('layouts.app')

@section('title', 'My Profile - Federal Polytechnic Bauchi')
@section('page-title', 'My Profile')

@section('content')
<div class="animate-fade-in">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="form-card text-center">
                <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center text-white" style="width: 100px; height: 100px; font-size: 2.5rem; background: linear-gradient(135deg, var(--primary-green), var(--accent-green));">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
                <p class="text-muted mb-2">{{ $user->email }}</p>
                <span class="badge-fpb badge-active" style="text-transform: uppercase;">{{ $user->role }}</span>

                <div class="mt-4 text-start">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-envelope text-success"></i>
                        <span><strong>Email:</strong> {{ $user->email }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-shield-check text-success"></i>
                        <span><strong>Role:</strong> {{ ucfirst($user->role) }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-calendar text-success"></i>
                        <span><strong>Member Since:</strong> {{ $user->created_at->format('M d, Y') }}</span>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4 pt-3 border-top">
                    <a href="{{ url()->previous() }}" class="btn-fpb btn-fpb-primary w-100">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection