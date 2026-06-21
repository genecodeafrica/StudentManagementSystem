@extends('layouts.app')

@section('title', 'Edit Payment - Federal Polytechnic Bauchi')
@section('page-title', 'Edit Payment')

@section('content')
<div class="animate-fade-in">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="form-card">
                <div class="d-flex align-items-center gap-2 mb-4">
                    <a href="{{ route('payments.index') }}" class="btn-fpb btn-fpb-primary btn-fpb-sm"><i class="bi bi-arrow-left"></i> Back</a>
                    <h5 class="mb-0 fw-bold" style="color: var(--primary-green);">Edit Payment Information</h5>
                </div>
                <form action="{{ route('payments.update', $payment) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Payment ID <span class="text-danger">*</span></label>
                            <input type="text" name="payment_id" class="form-control-fpb w-100" value="{{ old('payment_id', $payment->payment_id) }}" required>
                            @error('payment_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Student <span class="text-danger">*</span></label>
                            <select name="student_id" class="form-control-fpb w-100" required>
                                <option value="">Select Student</option>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}" {{ old('student_id', $payment->student_id) == $student->id ? 'selected' : '' }}>{{ $student->full_name }} ({{ $student->student_id }})</option>
                                @endforeach
                            </select>
                            @error('student_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Enrollment <span class="text-danger">*</span></label>
                            <select name="enrollment_id" class="form-control-fpb w-100" required>
                                <option value="">Select Enrollment</option>
                                @foreach($enrollments as $enrollment)
                                    <option value="{{ $enrollment->id }}" {{ old('enrollment_id', $payment->enrollment_id) == $enrollment->id ? 'selected' : '' }}>{{ $enrollment->student->full_name }} - {{ $enrollment->course->course_name }}</option>
                                @endforeach
                            </select>
                            @error('enrollment_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Amount (₦) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="amount" class="form-control-fpb w-100" value="{{ old('amount', $payment->amount) }}" min="0" required>
                            @error('amount')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Payment Date <span class="text-danger">*</span></label>
                            <input type="date" name="payment_date" class="form-control-fpb w-100" value="{{ old('payment_date', $payment->payment_date->format('Y-m-d')) }}" required>
                            @error('payment_date')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Payment Method <span class="text-danger">*</span></label>
                            <select name="payment_method" class="form-control-fpb w-100" required>
                                <option value="cash" {{ old('payment_method', $payment->payment_method) == 'cash' ? 'selected' : '' }}>Cash</option>
                                <option value="card" {{ old('payment_method', $payment->payment_method) == 'card' ? 'selected' : '' }}>Credit/Debit Card</option>
                                <option value="bank_transfer" {{ old('payment_method', $payment->payment_method) == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                <option value="online" {{ old('payment_method', $payment->payment_method) == 'online' ? 'selected' : '' }}>Online Payment</option>
                            </select>
                            @error('payment_method')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Payment Type <span class="text-danger">*</span></label>
                            <select name="payment_type" class="form-control-fpb w-100" required>
                                <option value="tuition" {{ old('payment_type', $payment->payment_type) == 'tuition' ? 'selected' : '' }}>Tuition Fee</option>
                                <option value="registration" {{ old('payment_type', $payment->payment_type) == 'registration' ? 'selected' : '' }}>Registration Fee</option>
                                <option value="exam" {{ old('payment_type', $payment->payment_type) == 'exam' ? 'selected' : '' }}>Exam Fee</option>
                                <option value="other" {{ old('payment_type', $payment->payment_type) == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('payment_type')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-control-fpb w-100" required>
                                <option value="paid" {{ old('status', $payment->status) == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="pending" {{ old('status', $payment->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="failed" {{ old('status', $payment->status) == 'failed' ? 'selected' : '' }}>Failed</option>
                                <option value="refunded" {{ old('status', $payment->status) == 'refunded' ? 'selected' : '' }}>Refunded</option>
                            </select>
                            @error('status')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control-fpb w-100" rows="3">{{ old('description', $payment->description) }}</textarea>
                            @error('description')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4 pt-3 border-top">
                        <button type="submit" class="btn-fpb btn-fpb-success"><i class="bi bi-check-lg"></i> Update Payment</button>
                        <a href="{{ route('payments.index') }}" class="btn-fpb btn-fpb-primary"><i class="bi bi-x-lg"></i> Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
