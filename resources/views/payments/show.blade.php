@extends('layouts.app')

@section('title', 'Payment Details - Federal Polytechnic Bauchi')
@section('page-title', 'Payment Details')

@section('content')
<div class="animate-fade-in">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="form-card">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 60px; height: 60px; font-size: 1.5rem; background: linear-gradient(135deg, var(--primary-green), var(--accent-green));">
                        <i class="bi bi-credit-card-fill"></i>
                    </div>
                    <div><h4 class="fw-bold mb-0">Payment Receipt</h4><p class="text-muted mb-0">{{ $payment->payment_id }}</p></div>
                </div>
                <div class="text-center mb-4">
                    <span class="badge-fpb badge-{{ $payment->status }} fs-6 px-4 py-2">{{ ucfirst($payment->status) }}</span>
                </div>
                <div class="border-top pt-3">
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label text-muted mb-1">Student</label>
                            <p class="fw-bold mb-0">{{ $payment->student->full_name }}</p>
                            <small class="text-muted">{{ $payment->student->student_id }}</small>
                        </div>
                        <div class="col-6">
                            <label class="form-label text-muted mb-1">Course</label>
                            <p class="fw-bold mb-0">{{ $payment->enrollment->course->course_name }}</p>
                            <small class="text-muted">{{ $payment->enrollment->course->course_code }}</small>
                        </div>
                        <div class="col-6">
                            <label class="form-label text-muted mb-1">Amount</label>
                            <p class="fw-bold text-success fs-5 mb-0">₦{{ number_format($payment->amount, 2) }}</p>
                        </div>
                        <div class="col-6">
                            <label class="form-label text-muted mb-1">Payment Date</label>
                            <p class="fw-bold mb-0">{{ $payment->payment_date->format('M d, Y') }}</p>
                        </div>
                        <div class="col-6">
                            <label class="form-label text-muted mb-1">Payment Method</label>
                            <p class="fw-bold mb-0">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</p>
                        </div>
                        <div class="col-6">
                            <label class="form-label text-muted mb-1">Payment Type</label>
                            <p class="fw-bold mb-0">{{ ucfirst($payment->payment_type) }}</p>
                        </div>
                    </div>
                </div>
                @if($payment->description)
                <div class="mt-3 pt-3 border-top">
                    <label class="form-label text-muted mb-1">Description</label>
                    <p class="mb-0">{{ $payment->description }}</p>
                </div>
                @endif
                <div class="d-flex gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('payments.edit', $payment) }}" class="btn-fpb btn-fpb-warning w-100"><i class="bi bi-pencil"></i> Edit</a>
                    <a href="{{ route('payments.index') }}" class="btn-fpb btn-fpb-primary w-100"><i class="bi bi-arrow-left"></i> Back</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
