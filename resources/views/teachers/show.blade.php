@extends('layouts.app')

@section('title', 'Teacher Details - Federal Polytechnic Bauchi')
@section('page-title', 'Teacher Details')

@section('content')
<div class="animate-fade-in">
    <div class="row">
        <div class="col-lg-4">
            <div class="form-card text-center">
                <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center text-white" style="width: 120px; height: 120px; font-size: 3rem; background: linear-gradient(135deg, var(--primary-green), var(--accent-green));">
                    {{ strtoupper(substr($teacher->first_name, 0, 1)) }}{{ strtoupper(substr($teacher->last_name, 0, 1)) }}
                </div>
                <h4 class="fw-bold mb-1">{{ $teacher->full_name }}</h4>
                <p class="text-muted mb-2">{{ $teacher->teacher_id }}</p>
                <span class="badge-fpb badge-{{ $teacher->status }}">{{ ucfirst(str_replace('_', ' ', $teacher->status)) }}</span>
                <div class="mt-4 text-start">
                    <div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-envelope text-success"></i><span>{{ $teacher->email }}</span></div>
                    <div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-telephone text-success"></i><span>{{ $teacher->phone ?? 'N/A' }}</span></div>
                    <div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-calendar text-success"></i><span>Joined: {{ $teacher->joining_date->format('M d, Y') }}</span></div>
                    <div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-mortarboard text-success"></i><span>{{ $teacher->qualification }}</span></div>
                    <div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-star text-success"></i><span>{{ $teacher->specialization }}</span></div>
                    <div class="d-flex align-items-center gap-2"><i class="bi bi-geo-alt text-success"></i><span>{{ $teacher->address ?? 'N/A' }}</span></div>
                </div>
                <div class="d-flex gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('teachers.edit', $teacher) }}" class="btn-fpb btn-fpb-warning w-100"><i class="bi bi-pencil"></i> Edit</a>
                    <a href="{{ route('teachers.index') }}" class="btn-fpb btn-fpb-primary w-100"><i class="bi bi-arrow-left"></i> Back</a>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="data-table">
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold" style="color: var(--primary-green);"><i class="bi bi-book-fill me-2"></i>Assigned Courses</h5>
                    <span class="badge-fpb badge-active">{{ $teacher->courses->count() }} Total</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Course Code</th><th>Course Name</th><th>Credits</th><th>Duration</th><th>Fee</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($teacher->courses as $course)
                            <tr>
                                <td class="fw-bold">{{ $course->course_code }}</td>
                                <td>{{ $course->course_name }}</td>
                                <td>{{ $course->credits }}</td>
                                <td>{{ $course->duration_weeks }} weeks</td>
                                <td>${{ number_format($course->fee, 2) }}</td>
                                <td><span class="badge-fpb badge-{{ $course->status }}">{{ ucfirst($course->status) }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center py-4 text-muted">No courses assigned</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
