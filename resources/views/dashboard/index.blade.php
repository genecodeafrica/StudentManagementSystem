@extends('layouts.app')

@section('title', 'Dashboard - Federal Polytechnic Bauchi')
@section('page-title', 'Dashboard Overview')

@section('content')
<div class="animate-fade-in">
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card primary">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Students</div>
                        <div class="stat-value">{{ $stats['total_students'] }}</div>
                    </div>
                    <i class="bi bi-people-fill stat-icon text-success"></i>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card success">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Active Students</div>
                        <div class="stat-value">{{ $stats['active_students'] }}</div>
                    </div>
                    <i class="bi bi-person-check-fill stat-icon text-success"></i>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card info">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Teachers</div>
                        <div class="stat-value">{{ $stats['total_teachers'] }}</div>
                    </div>
                    <i class="bi bi-person-workspace stat-icon text-primary"></i>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card warning">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Active Courses</div>
                        <div class="stat-value">{{ $stats['active_courses'] }}</div>
                    </div>
                    <i class="bi bi-book-fill stat-icon text-warning"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card primary">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Enrollments</div>
                        <div class="stat-value">{{ $stats['total_enrollments'] }}</div>
                    </div>
                    <i class="bi bi-journal-check stat-icon text-success"></i>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card success">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Payments</div>
                        <div class="stat-value">{{ $stats['total_payments'] }}</div>
                    </div>
                    <i class="bi bi-credit-card-fill stat-icon text-success"></i>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card info">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Revenue</div>
                        <div class="stat-value">${{ number_format($stats['total_revenue'], 2) }}</div>
                    </div>
                    <i class="bi bi-currency-dollar stat-icon text-primary"></i>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card warning">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Active Teachers</div>
                        <div class="stat-value">{{ $stats['active_teachers'] }}</div>
                    </div>
                    <i class="bi bi-person-badge-fill stat-icon text-warning"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="data-table">
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold" style="color: var(--primary-green);"><i class="bi bi-journal-check me-2"></i>Recent Enrollments</h5>
                    <a href="{{ route('enrollments.index') }}" class="btn-fpb btn-fpb-primary btn-fpb-sm">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Student</th><th>Course</th><th>Date</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($recent_enrollments as $enrollment)
                            <tr>
                                <td>{{ $enrollment->student->full_name }}</td>
                                <td>{{ $enrollment->course->course_name }}</td>
                                <td>{{ $enrollment->enrollment_date->format('M d, Y') }}</td>
                                <td><span class="badge-fpb badge-{{ $enrollment->status }}">{{ ucfirst($enrollment->status) }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-4 text-muted">No recent enrollments</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="data-table">
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold" style="color: var(--primary-green);"><i class="bi bi-credit-card-fill me-2"></i>Recent Payments</h5>
                    <a href="{{ route('payments.index') }}" class="btn-fpb btn-fpb-primary btn-fpb-sm">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Student</th><th>Amount</th><th>Date</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($recent_payments as $payment)
                            <tr>
                                <td>{{ $payment->student->full_name }}</td>
                                <td class="fw-bold text-success">${{ number_format($payment->amount, 2) }}</td>
                                <td>{{ $payment->payment_date->format('M d, Y') }}</td>
                                <td><span class="badge-fpb badge-{{ $payment->status }}">{{ ucfirst($payment->status) }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-4 text-muted">No recent payments</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
