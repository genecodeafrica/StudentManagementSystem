@extends('layouts.app')

@section('title', 'Add Course - Federal Polytechnic Bauchi')
@section('page-title', 'Add New Course')

@section('content')
<div class="animate-fade-in">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="form-card">
                <div class="d-flex align-items-center gap-2 mb-4">
                    <a href="{{ route('courses.index') }}" class="btn-fpb btn-fpb-primary btn-fpb-sm"><i class="bi bi-arrow-left"></i> Back</a>
                    <h5 class="mb-0 fw-bold" style="color: var(--primary-green);">Course Information</h5>
                </div>
                <form action="{{ route('courses.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Course Code <span class="text-danger">*</span></label>
                            <input type="text" name="course_code" class="form-control-fpb w-100" value="{{ old('course_code') }}" placeholder="e.g., COM 101" required>
                            @error('course_code')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Course Name <span class="text-danger">*</span></label>
                            <input type="text" name="course_name" class="form-control-fpb w-100" value="{{ old('course_name') }}" placeholder="e.g., Introduction to Computer Science" required>
                            @error('course_name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Teacher <span class="text-danger">*</span></label>
                            <select name="teacher_id" class="form-control-fpb w-100" required>
                                <option value="">Select Teacher</option>
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}" {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>{{ $teacher->full_name }} ({{ $teacher->teacher_id }})</option>
                                @endforeach
                            </select>
                            @error('teacher_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Credits <span class="text-danger">*</span></label>
                            <input type="number" name="credits" class="form-control-fpb w-100" value="{{ old('credits', 3) }}" min="1" max="10" required>
                            @error('credits')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Duration (Weeks) <span class="text-danger">*</span></label>
                            <input type="number" name="duration_weeks" class="form-control-fpb w-100" value="{{ old('duration_weeks', 12) }}" min="1" max="52" required>
                            @error('duration_weeks')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Course Fee (₦) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="fee" class="form-control-fpb w-100" value="{{ old('fee', 0.00) }}" min="0" required>
                            @error('fee')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-control-fpb w-100" required>
                                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                            @error('status')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control-fpb w-100" rows="4" placeholder="Enter course description">{{ old('description') }}</textarea>
                            @error('description')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4 pt-3 border-top">
                        <button type="submit" class="btn-fpb btn-fpb-success"><i class="bi bi-check-lg"></i> Save Course</button>
                        <a href="{{ route('courses.index') }}" class="btn-fpb btn-fpb-primary"><i class="bi bi-x-lg"></i> Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
