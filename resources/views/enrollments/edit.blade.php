@extends('layouts.app')

@section('title', 'Edit Enrollment - Federal Polytechnic Bauchi')
@section('page-title', 'Edit Enrollment')

@section('content')
<div class="animate-fade-in">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="form-card">
                <div class="d-flex align-items-center gap-2 mb-4">
                    <a href="{{ route('enrollments.index') }}" class="btn-fpb btn-fpb-primary btn-fpb-sm"><i class="bi bi-arrow-left"></i> Back</a>
                    <h5 class="mb-0 fw-bold" style="color: var(--primary-green);">Edit Enrollment Information</h5>
                </div>
                <form action="{{ route('enrollments.update', $enrollment) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Student <span class="text-danger">*</span></label>
                            <select name="student_id" class="form-control-fpb w-100" required>
                                <option value="">Select Student</option>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}" {{ old('student_id', $enrollment->student_id) == $student->id ? 'selected' : '' }}>{{ $student->full_name }} ({{ $student->student_id }})</option>
                                @endforeach
                            </select>
                            @error('student_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Course <span class="text-danger">*</span></label>
                            <select name="course_id" class="form-control-fpb w-100" required>
                                <option value="">Select Course</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" {{ old('course_id', $enrollment->course_id) == $course->id ? 'selected' : '' }}>{{ $course->course_name }} ({{ $course->course_code }})</option>
                                @endforeach
                            </select>
                            @error('course_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Enrollment Date <span class="text-danger">*</span></label>
                            <input type="date" name="enrollment_date" class="form-control-fpb w-100" value="{{ old('enrollment_date', $enrollment->enrollment_date->format('Y-m-d')) }}" required>
                            @error('enrollment_date')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-control-fpb w-100" required>
                                <option value="enrolled" {{ old('status', $enrollment->status) == 'enrolled' ? 'selected' : '' }}>Enrolled</option>
                                <option value="pending" {{ old('status', $enrollment->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="completed" {{ old('status', $enrollment->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="dropped" {{ old('status', $enrollment->status) == 'dropped' ? 'selected' : '' }}>Dropped</option>
                            </select>
                            @error('status')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Grade (%)</label>
                            <input type="number" step="0.01" name="grade" class="form-control-fpb w-100" value="{{ old('grade', $enrollment->grade) }}" min="0" max="100" placeholder="Leave empty if not graded">
                            @error('grade')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Remarks</label>
                            <textarea name="remarks" class="form-control-fpb w-100" rows="3">{{ old('remarks', $enrollment->remarks) }}</textarea>
                            @error('remarks')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4 pt-3 border-top">
                        <button type="submit" class="btn-fpb btn-fpb-success"><i class="bi bi-check-lg"></i> Update Enrollment</button>
                        <a href="{{ route('enrollments.index') }}" class="btn-fpb btn-fpb-primary"><i class="bi bi-x-lg"></i> Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
