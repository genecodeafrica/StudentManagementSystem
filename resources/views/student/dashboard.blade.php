@extends('layouts.app')

@section('title', 'Student Dashboard - Federal Polytechnic Bauchi')
@section('page-title', 'Student Dashboard')

@section('content')
<div class="animate-fade-in">
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card primary">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">My Courses</div>
                        <div class="stat-value">{{ $enrollments_count ?? 0 }}</div>
                    </div>
                    <i class="bi bi-book-fill stat-icon text-success"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card success">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Payments Made</div>
                        <div class="stat-value">{{ $payments_count ?? 0 }}</div>
                    </div>
                    <i class="bi bi-credit-card-fill stat-icon text-success"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card info">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Paid</div>
                        <div class="stat-value">₦{{ number_format($total_paid ?? 0, 2) }}</div>
                    </div>
                    <i class="bi bi-currency-dollar stat-icon text-primary"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="data-table">
        <div class="p-3 border-bottom">
            <h5 class="mb-0 fw-bold" style="color: var(--primary-green);"><i class="bi bi-journal-check me-2"></i>My Enrollments</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Course</th><th>Code</th><th>Teacher</th><th>Status</th><th>Grade</th></tr></thead>
                <tbody>
                    <tr><td colspan="5" class="text-center py-4 text-muted">No enrollments found. Contact admin to enroll in courses.</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
