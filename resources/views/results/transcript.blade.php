@extends('layouts.app')

@section('title', 'Academic Transcript - Federal Polytechnic Bauchi')
@section('page-title', 'Academic Transcript')

@section('content')
<div class="animate-fade-in">
    <div class="form-card mb-4">
        <div class="text-center mb-4">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="width:60px;height:60px;object-fit:contain;">
            <h4 class="fw-bold mt-2" style="color:var(--primary-green);">The Federal Polytechnic, Bauchi</h4>
            <p class="text-muted mb-0">Technology for Self Reliance</p>
            <h5 class="fw-bold mt-3">Academic Transcript</h5>
        </div>
        <div class="row g-3 mb-4">
            <div class="col-md-6"><label class="form-label text-muted">Student Name</label><p class="fw-bold mb-0">{{ Auth::user()->name }}</p></div>
            <div class="col-md-6"><label class="form-label text-muted">Email</label><p class="fw-bold mb-0">{{ Auth::user()->email }}</p></div>
            <div class="col-md-6"><label class="form-label text-muted">CGPA</label><p class="fw-bold text-success fs-4 mb-0">{{ number_format($cgpa, 2) }}</p></div>
            <div class="col-md-6"><label class="form-label text-muted">Total Courses</label><p class="fw-bold mb-0">{{ $results->count() }}</p></div>
        </div>
    </div>
    <div class="data-table">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Course</th><th>CA</th><th>Exam</th><th>Total</th><th>Grade</th><th>Remark</th><th>Session</th></tr></thead>
                <tbody>
                    @forelse($results as $result)
                    <tr>
                        <td><div class="fw-bold">{{ $result->course->course_name }}</div><small class="text-muted">{{ $result->course->course_code }}</small></td>
                        <td>{{ $result->ca_score }}</td>
                        <td>{{ $result->exam_score }}</td>
                        <td class="fw-bold {{ $result->total_score >= 50 ? 'text-success' : 'text-danger' }}">{{ $result->total_score }}</td>
                        <td><span class="badge-fpb {{ $result->grade=='A' ? 'badge-success' : ($result->grade=='F' ? 'badge-danger' : 'badge-active') }}">{{ $result->grade }}</span></td>
                        <td>{{ $result->remark }}</td>
                        <td>{{ $result->session }} {{ $result->semester }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-5 text-muted">No published results found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection