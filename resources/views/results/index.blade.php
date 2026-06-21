@extends('layouts.app')

@section('title', 'Results - Federal Polytechnic Bauchi')
@section('page-title', 'Results Management')

@section('content')
<div class="animate-fade-in">
    <div class="page-header">
        <div><h5>All Results</h5><p>Manage student academic results</p></div>
        @if(Auth::check() && Auth::user()->role == 'admin')
        <a href="{{ route('results.create') }}" class="btn-fpb btn-fpb-success"><i class="bi bi-plus-lg"></i> Record Result</a>
        @endif
    </div>
    <div class="data-table">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Student</th><th>Course</th><th>CA</th><th>Exam</th><th>Total</th><th>Grade</th><th>Remark</th><th>Session</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse($results as $result)
                    <tr>
                        <td><div class="d-flex align-items-center gap-2"><div class="avatar-circle" style="width:30px;height:30px;font-size:0.7rem;">{{ strtoupper(substr($result->student->first_name,0,1)) }}</div><span>{{ $result->student->full_name }}</span></div></td>
                        <td>{{ $result->course->course_name }}</td>
                        <td>{{ $result->ca_score }}</td>
                        <td>{{ $result->exam_score }}</td>
                        <td class="fw-bold {{ $result->total_score >= 50 ? 'text-success' : 'text-danger' }}">{{ $result->total_score }}</td>
                        <td><span class="badge-fpb {{ $result->grade=='A' ? 'badge-success' : ($result->grade=='F' ? 'badge-danger' : 'badge-active') }}">{{ $result->grade }}</span></td>
                        <td>{{ $result->remark }}</td>
                        <td>{{ $result->session }} {{ $result->semester }}</td>
                        <td><span class="badge-fpb badge-{{ $result->status }}">{{ ucfirst($result->status) }}</span></td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('results.show', $result) }}" class="btn-fpb btn-fpb-primary btn-fpb-sm" title="View"><i class="bi bi-eye"></i></a>
                                @if(Auth::check() && Auth::user()->role == 'admin')
                                <a href="{{ route('results.edit', $result) }}" class="btn-fpb btn-fpb-warning btn-fpb-sm"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('results.destroy', $result) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?');">@csrf @method('DELETE')<<button type="submit" class="btn-fpb btn-fpb-danger btn-fpb-sm"><i class="bi bi-trash"></i></button></form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="10" class="text-center py-5"><i class="bi bi-inbox fs-1 text-muted"></i><p class="text-muted mt-2">No results found.</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="pagination-fpb">{{ $results->links() }}</div>
</div>
@endsection