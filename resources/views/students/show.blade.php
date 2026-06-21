@extends('layouts.app')

@section('title', 'Student Details - Federal Polytechnic Bauchi')
@section('page-title', 'Student Details')

@section('content')
<div class="animate-fade-in">
    <div class="row">
        <div class="col-lg-4">
            <div class="form-card text-center">
                @if($student->photo)
                    <img src="{{ asset($student->photo) }}" alt="{{ $student->full_name }}" class="rounded-circle mb-3" style="width: 120px; height: 120px; object-fit: cover; border: 4px solid var(--light-green);">
                @else
                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center text-white" style="width: 120px; height: 120px; font-size: 3rem; background: linear-gradient(135deg, var(--primary-green), var(--accent-green));">
                        {{ strtoupper(substr($student->first_name, 0, 1)) }}{{ strtoupper(substr($student->last_name, 0, 1)) }}
                    </div>
                @endif
                <h4 class="fw-bold mb-1">{{ $student->full_name }}</h4>
                <p class="text-muted mb-2">{{ $student->student_id }}</p>
                <span class="badge-fpb badge-{{ $student->status }}">{{ ucfirst($student->status) }}</span>
                <div class="mt-4 text-start">
                    <div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-envelope text-success"></i><span>{{ $student->email }}</span></div>
                    <div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-telephone text-success"></i><span>{{ $student->phone ?? 'N/A' }}</span></div>
                    <div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-calendar text-success"></i><span>{{ $student->date_of_birth->format('M d, Y') }} ({{ $student->date_of_birth->age }} years)</span></div>
                    <div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-geo-alt text-success"></i><span>{{ $student->address ?? 'N/A' }}</span></div>
                    <div class="d-flex align-items-center gap-2"><i class="bi bi-gender-ambiguous text-success"></i><span>{{ ucfirst($student->gender) }}</span></div>
                </div>
                <div class="d-flex gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('students.edit', $student) }}" class="btn-fpb btn-fpb-warning w-100"><i class="bi bi-pencil"></i> Edit</a>
                    <a href="{{ route('students.index') }}" class="btn-fpb btn-fpb-primary w-100"><i class="bi bi-arrow-left"></i> Back</a>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="data-table mb-4">
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold" style="color: var(--primary-green);"><i class="bi bi-journal-check me-2"></i>Enrollments</h5>
                    <span class="badge-fpb badge-active">{{ $student->enrollments->count() }} Total</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Course</th><th>Enrollment Date</th><th>Status</th><th>Grade</th></tr></thead>
                        <tbody>
                            @forelse($student->enrollments as $enrollment)
                            <tr>
                                <td class="fw-bold">{{ $enrollment->course->course_name }}</td>
                                <td>{{ $enrollment->enrollment_date->format('M d, Y') }}</td>
                                <td><span class="badge-fpb badge-{{ $enrollment->status }}">{{ ucfirst($enrollment->status) }}</span></td>
                                <td>
                                    @if($enrollment->grade)
                                        <span class="fw-bold {{ $enrollment->grade >= 70 ? 'text-success' : ($enrollment->grade >= 50 ? 'text-warning' : 'text-danger') }}">{{ $enrollment->grade }}%</span>
                                    @else
                                        <span class="text-muted">Not graded</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-4 text-muted">No enrollments found</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="data-table">
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold" style="color: var(--primary-green);"><i class="bi bi-credit-card-fill me-2"></i>Payment History</h5>
                    <span class="badge-fpb badge-success">${{ number_format($student->payments->sum('amount'), 2) }} Total</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Payment ID</th><th>Amount</th><th>Date</th><th>Method</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($student->payments as $payment)
                            <tr>
                                <td class="fw-bold">{{ $payment->payment_id }}</td>
                                <td class="fw-bold text-success">${{ number_format($payment->amount, 2) }}</td>
                                <td>{{ $payment->payment_date->format('M d, Y') }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                                <td><span class="badge-fpb badge-{{ $payment->status }}">{{ ucfirst($payment->status) }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center py-4 text-muted">No payments found</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
