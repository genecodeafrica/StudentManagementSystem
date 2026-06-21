@extends('layouts.app')

@section('title', 'Enrollments - Federal Polytechnic Bauchi')
@section('page-title', 'Enrollments Management')

@section('content')
<div class="animate-fade-in">
    <div class="page-header">
        <div><h5>All Enrollments</h5><p>Manage student course enrollments</p></div>
        <a href="{{ route('enrollments.create') }}" class="btn-fpb btn-fpb-success"><i class="bi bi-plus-lg"></i> New Enrollment</a>
    </div>
    <div class="data-table">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Student</th><th>Course</th><th>Teacher</th><th>Enrollment Date</th><th>Status</th><th>Grade</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse($enrollments as $enrollment)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle" style="width: 35px; height: 35px; font-size: 0.75rem;">{{ strtoupper(substr($enrollment->student->first_name, 0, 1)) }}</div>
                                <div><div class="fw-bold">{{ $enrollment->student->full_name }}</div><small class="text-muted">{{ $enrollment->student->student_id }}</small></div>
                            </div>
                        </td>
                        <td><div class="fw-bold">{{ $enrollment->course->course_name }}</div><small class="text-muted">{{ $enrollment->course->course_code }}</small></td>
                        <td>{{ $enrollment->course->teacher ? $enrollment->course->teacher->full_name : 'N/A' }}</td>
                        <td>{{ $enrollment->enrollment_date->format('M d, Y') }}</td>
                        <td><span class="badge-fpb badge-{{ $enrollment->status }}">{{ ucfirst($enrollment->status) }}</span></td>
                        <td>
                            @if($enrollment->grade)
                                <span class="fw-bold {{ $enrollment->grade >= 70 ? 'text-success' : ($enrollment->grade >= 50 ? 'text-warning' : 'text-danger') }}">{{ $enrollment->grade }}%</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('enrollments.show', $enrollment) }}" class="btn-fpb btn-fpb-primary btn-fpb-sm" title="View"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('enrollments.edit', $enrollment) }}" class="btn-fpb btn-fpb-warning btn-fpb-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('enrollments.destroy', $enrollment) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this enrollment?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-fpb btn-fpb-danger btn-fpb-sm" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-5"><i class="bi bi-inbox fs-1 text-muted"></i><p class="text-muted mt-2">No enrollments found. <a href="{{ route('enrollments.create') }}">Create your first enrollment</a>.</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="pagination-fpb">{{ $enrollments->links() }}</div>
</div>
@endsection
