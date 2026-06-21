@extends('layouts.app')

@section('title', 'Students - Federal Polytechnic Bauchi')
@section('page-title', 'Students Management')

@section('content')
<div class="animate-fade-in">
    <div class="page-header">
        <div>
            <h5>All Students</h5>
            <p>Manage student records and profiles</p>
        </div>
        <a href="{{ route('students.create') }}" class="btn-fpb btn-fpb-success">
            <i class="bi bi-plus-lg"></i> Add New Student
        </a>
    </div>
    <div class="data-table">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>Photo</th><th>Student ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Gender</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                    <tr>
                        <td>
                            @if($student->photo)
                                <img src="{{ asset($student->photo) }}" alt="{{ $student->full_name }}" class="rounded-circle" style="width: 42px; height: 42px; object-fit: cover;">
                            @else
                                <div class="avatar-circle" style="width: 42px; height: 42px;">{{ strtoupper(substr($student->first_name, 0, 1)) }}</div>
                            @endif
                        </td>
                        <td class="fw-bold">{{ $student->student_id }}</td>
                        <td>{{ $student->full_name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->phone ?? 'N/A' }}</td>
                        <td>
                            <span class="badge-fpb badge-active">
                                <i class="bi bi-{{ $student->gender == 'male' ? 'gender-male' : ($student->gender == 'female' ? 'gender-female' : 'circle') }}"></i>
                                {{ ucfirst($student->gender) }}
                            </span>
                        </td>
                        <td><span class="badge-fpb badge-{{ $student->status }}">{{ ucfirst($student->status) }}</span></td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('students.show', $student) }}" class="btn-fpb btn-fpb-primary btn-fpb-sm" title="View"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('students.edit', $student) }}" class="btn-fpb btn-fpb-warning btn-fpb-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this student?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-fpb btn-fpb-danger btn-fpb-sm" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-5">
                        <i class="bi bi-inbox fs-1 text-muted"></i>
                        <p class="text-muted mt-2">No students found. <a href="{{ route('students.create') }}">Add your first student</a>.</p>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="pagination-fpb">{{ $students->links() }}</div>
</div>
@endsection
