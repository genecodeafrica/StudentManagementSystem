@extends('layouts.app')

@section('title', 'Teachers - Federal Polytechnic Bauchi')
@section('page-title', 'Teachers Management')

@section('content')
<div class="animate-fade-in">
    <div class="page-header">
        <div><h5>All Teachers</h5><p>Manage teacher profiles and assignments</p></div>
        <a href="{{ route('teachers.create') }}" class="btn-fpb btn-fpb-success"><i class="bi bi-plus-lg"></i> Add New Teacher</a>
    </div>
    <div class="data-table">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Teacher ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Qualification</th><th>Specialization</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse($teachers as $teacher)
                    <tr>
                        <td class="fw-bold">{{ $teacher->teacher_id }}</td>
                        <td>{{ $teacher->full_name }}</td>
                        <td>{{ $teacher->email }}</td>
                        <td>{{ $teacher->phone ?? 'N/A' }}</td>
                        <td>{{ $teacher->qualification }}</td>
                        <td>{{ $teacher->specialization }}</td>
                        <td><span class="badge-fpb badge-{{ $teacher->status }}">{{ ucfirst(str_replace('_', ' ', $teacher->status)) }}</span></td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('teachers.show', $teacher) }}" class="btn-fpb btn-fpb-primary btn-fpb-sm" title="View"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('teachers.edit', $teacher) }}" class="btn-fpb btn-fpb-warning btn-fpb-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('teachers.destroy', $teacher) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this teacher?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-fpb btn-fpb-danger btn-fpb-sm" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-5"><i class="bi bi-inbox fs-1 text-muted"></i><p class="text-muted mt-2">No teachers found. <a href="{{ route('teachers.create') }}">Add your first teacher</a>.</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="pagination-fpb">{{ $teachers->links() }}</div>
</div>
@endsection
