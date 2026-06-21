@extends('layouts.app')

@section('title', 'Record Result - Federal Polytechnic Bauchi')
@section('page-title', 'Record New Result')

@section('content')
<div class="animate-fade-in">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="form-card">
                <div class="d-flex align-items-center gap-2 mb-4">
                    <a href="{{ route('results.index') }}" class="btn-fpb btn-fpb-primary btn-fpb-sm"><i class="bi bi-arrow-left"></i> Back</a>
                    <h5 class="mb-0 fw-bold" style="color: var(--primary-green);">Result Information</h5>
                </div>
                <form action="{{ route('results.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Student <span class="text-danger">*</span></label>
                            <select name="student_id" class="form-control-fpb w-100" required>
                                <option value="">Select Student</option>
                                @foreach($students as $student)<option value="{{ $student->id }}" {{ old('student_id')==$student->id ? 'selected' : '' }}>{{ $student->full_name }} ({{ $student->student_id }})</option>@endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Course <span class="text-danger">*</span></label>
                            <select name="course_id" class="form-control-fpb w-100" required>
                                <option value="">Select Course</option>
                                @foreach($courses as $course)<option value="{{ $course->id }}" {{ old('course_id')==$course->id ? 'selected' : '' }}>{{ $course->course_name }} ({{ $course->course_code }})</option>@endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Enrollment ID <span class="text-danger">*</span></label>
                            <input type="number" name="enrollment_id" class="form-control-fpb w-100" value="{{ old('enrollment_id') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">CA Score (Max 40) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="ca_score" class="form-control-fpb w-100" value="{{ old('ca_score') }}" min="0" max="40" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Exam Score (Max 60) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="exam_score" class="form-control-fpb w-100" value="{{ old('exam_score') }}" min="0" max="60" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Semester <span class="text-danger">*</span></label>
                            <select name="semester" class="form-control-fpb w-100" required>
                                <option value="First" {{ old('semester')=='First' ? 'selected' : '' }}>First Semester</option>
                                <option value="Second" {{ old('semester')=='Second' ? 'selected' : '' }}>Second Semester</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Academic Session <span class="text-danger">*</span></label>
                            <input type="text" name="session" class="form-control-fpb w-100" value="{{ old('session', '2024/2025') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-control-fpb w-100" required>
                                <option value="draft" {{ old('status')=='draft' ? 'selected' : '' }}>Draft</option>
                                <option value="published" {{ old('status')=='published' ? 'selected' : '' }}>Published</option>
                                <option value="locked" {{ old('status')=='locked' ? 'selected' : '' }}>Locked</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Comments</label>
                            <textarea name="comments" class="form-control-fpb w-100" rows="3">{{ old('comments') }}</textarea>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4 pt-3 border-top">
                        <button type="submit" class="btn-fpb btn-fpb-success"><i class="bi bi-check-lg"></i> Save Result</button>
                        <a href="{{ route('results.index') }}" class="btn-fpb btn-fpb-primary"><i class="bi bi-x-lg"></i> Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection