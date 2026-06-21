@extends('layouts.app')

@section('title', 'Enrollment Details - Federal Polytechnic Bauchi')
@section('page-title', 'Enrollment Details')

@section('content')
<div class="animate-fade-in">
    <div class="row">
        <div class="col-lg-4">
            <div class="form-card">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 60px; height: 60px; font-size: 1.5rem; background: linear-gradient(135deg, var(--primary-green), var(--accent-green));">
                        <i class="bi bi-journal-check"></i>
                    </div>
                    <div><h4 class="fw-bold mb-0">Enrollment</h4><p class="text-muted mb-0">#{{ $enrollment->id }}</p></div>
                </div>
                <span class="badge-fpb badge-{{ $enrollment->status }} mb-3 d-inline-block">{{ ucfirst($enrollment->status) }}</span>
                <div class="mt-3">
                    <div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-person text-success"></i><span><strong>Student:</strong> {{ $enrollment->student->full_name }}</span></div>
                    <div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-book text-success"></i><span><strong>Course:</strong> {{ $enrollment->course->course_name }}</span></div>
                    <div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-person-workspace text-success"></i><span><strong>Teacher:</strong> {{ $enrollment->course->teacher ? $enrollment->course->teacher->full_name : 'N/A' }}</span></div>
                    <div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-calendar text-success"></i><span><strong>Date:</strong> {{ $enrollment->enrollment_date->format('M d, Y') }}</span></div>
                    <div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-award text-success"></i><span><strong>Grade:</strong>
                        @if($enrollment->grade)
                            <span class="fw-bold {{ $enrollment->grade >= 70 ? 'text-success' : ($enrollment->grade >= 50 ? 'text-warning' : 'text-danger') }}">{{ $enrollment->grade }}%</span>
                        @else
                            <span class="text-muted">Not graded</span>
                        @endif
                    </span></div>
                </div>
                @if($enrollment->remarks)
                <div class="mt-3 pt-3 border-top"><h6 class="fw-bold">Remarks</h6><p class="text-muted mb-0">{{ $enrollment->remarks }}</p></div>
                @endif
                <div class="d-flex gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('enrollments.edit', $enrollment) }}" class="btn-fpb btn-fpb-warning w-100"><i class="bi bi-pencil"></i> Edit</a>
                    <a href="{{ route('enrollments.index') }}" class="btn-fpb btn-fpb-primary w-100"><i class="bi bi-arrow-left"></i> Back</a>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="data-table">
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold" style="color: var(--primary-green);"><i class="bi bi-credit-card-fill me-2"></i>Payment History</h5>
                    <span class="badge-fpb badge-success">₦{{ number_format($enrollment->payments->sum('amount'), 2) }} Total</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Payment ID</th><th>Amount</th><th>Date</th><th>Method</th><th>Type</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($enrollment->payments as $payment)
                            <tr>
                                <td class="fw-bold">{{ $payment->payment_id }}</td>
                                <td class="fw-bold text-success">₦{{ number_format($payment->amount, 2) }}</td>
                                <td>{{ $payment->payment_date->format('M d, Y') }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                                <td>{{ ucfirst($payment->payment_type) }}</td>
                                <td><span class="badge-fpb badge-{{ $payment->status }}">{{ ucfirst($payment->status) }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center py-4 text-muted">No payments found for this enrollment</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
