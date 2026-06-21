@extends('layouts.app')

@section('title', 'Courses - Federal Polytechnic Bauchi')
@section('page-title', 'Courses Management')

@section('content')
<div class="animate-fade-in">
    <div class="page-header">
        <div><h5>All Courses</h5><p>Manage courses and curriculum</p></div>
        @if(Auth::check() && Auth::user()->role == 'admin')
        <a href="{{ route('courses.create') }}" class="btn-fpb btn-fpb-success"><i class="bi bi-plus-lg"></i> Add New Course</a>
        @endif
    </div>
    <div class="data-table">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Course Code</th><th>Course Name</th><th>Teacher</th><th>Credits</th><th>Duration</th><th>Fee</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse($courses as $course)
                    <tr>
                        <td class="fw-bold">{{ $course->course_code }}</td>
                        <td>{{ $course->course_name }}</td>
                        <td>
                            @if($course->teacher)
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-circle" style="width: 30px; height: 30px; font-size: 0.7rem;">{{ strtoupper(substr($course->teacher->first_name, 0, 1)) }}</div>
                                    <span>{{ $course->teacher->full_name }}</span>
                                </div>
                            @else
                                <span class="text-muted">Not assigned</span>
                            @endif
                        </td>
                        <td>{{ $course->credits }}</td>
                        <td>{{ $course->duration_weeks }} weeks</td>
                        <td class="fw-bold">₦{{ number_format($course->fee, 2) }}</td>
                        <td><span class="badge-fpb badge-{{ $course->status }}">{{ ucfirst($course->status) }}</span></td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('courses.show', $course) }}" class="btn-fpb btn-fpb-primary btn-fpb-sm" title="View"><i class="bi bi-eye"></i></a>
                                @if(Auth::check() && Auth::user()->role == 'admin')
                                <a href="{{ route('courses.edit', $course) }}" class="btn-fpb btn-fpb-warning btn-fpb-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('courses.destroy', $course) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this course?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-fpb btn-fpb-danger btn-fpb-sm" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-5"><i class="bi bi-inbox fs-1 text-muted"></i><p class="text-muted mt-2">No courses found. @if(Auth::check() && Auth::user()->role == 'admin')<<a href="{{ route('courses.create') }}">Add your first course</a>.@endif</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="pagination-fpb">{{ $courses->links() }}</div>
</div>
@endsection