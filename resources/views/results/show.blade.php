@extends('layouts.app')

@section('title', 'Result Details - Federal Polytechnic Bauchi')
@section('page-title', 'Result Details')

@section('content')
<div class="animate-fade-in">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="form-card">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width:60px;height:60px;font-size:1.5rem;background:linear-gradient(135deg,var(--primary-green),var(--accent-green));"><i class="bi bi-award"></i></div>
                    <div><h4 class="fw-bold mb-0">Academic Result</h4><p class="text-muted mb-0">{{ $result->student->full_name }}</p></div>
                </div>
                <div class="text-center mb-4">
                    <span class="badge-fpb {{ $result->status=='published' ? 'badge-success' : ($result->status=='locked' ? 'badge-inactive' : 'badge-pending') }} fs-6 px-4 py-2">{{ ucfirst($result->status) }}</span>
                </div>
                <div class="border-top pt-3">
                    <div class="row g-3">
                        <div class="col-6"><label class="form-label text-muted mb-1">Student</label><p class="fw-bold mb-0">{{ $result->student->full_name }}</p><small class="text-muted">{{ $result->student->student_id }}</small></div>
                        <div class="col-6"><label class="form-label text-muted mb-1">Course</label><p class="fw-bold mb-0">{{ $result->course->course_name }}</p><small class="text-muted">{{ $result->course->course_code }}</small></div>
                        <div class="col-4"><label class="form-label text-muted mb-1">CA Score</label><p class="fw-bold mb-0">{{ $result->ca_score }} / 40</p></div>
                        <div class="col-4"><label class="form-label text-muted mb-1">Exam Score</label><p class="fw-bold mb-0">{{ $result->exam_score }} / 60</p></div>
                        <div class="col-4"><label class="form-label text-muted mb-1">Total</label><p class="fw-bold text-success fs-5 mb-0">{{ $result->total_score }}%</p></div>
                        <div class="col-6"><label class="form-label text-muted mb-1">Grade</label><p class="fw-bold fs-4 mb-0" style="color:var(--primary-green);">{{ $result->grade }}</p></div>
                        <div class="col-6"><label class="form-label text-muted mb-1">Remark</label><p class="fw-bold mb-0">{{ $result->remark }}</p></div>
                        <div class="col-6"><label class="form-label text-muted mb-1">Semester</label><p class="fw-bold mb-0">{{ $result->semester }} Semester</p></div>
                        <div class="col-6"><label class="form-label text-muted mb-1">Session</label><p class="fw-bold mb-0">{{ $result->session }}</p></div>
                    </div>
                </div>
                @if($result->comments)<div class="mt-3 pt-3 border-top"><label class="form-label text-muted mb-1">Comments</label><p class="mb-0">{{ $result->comments }}</p></div>@endif
                <div class="d-flex gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('results.edit', $result) }}" class="btn-fpb btn-fpb-warning w-100"><i class="bi bi-pencil"></i> Edit</a>
                    <a href="{{ route('results.index') }}" class="btn-fpb btn-fpb-primary w-100"><i class="bi bi-arrow-left"></i> Back</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection