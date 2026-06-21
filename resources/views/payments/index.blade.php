@extends('layouts.app')

@section('title', 'Payments - Federal Polytechnic Bauchi')
@section('page-title', 'Payments Management')

@section('content')
<div class="animate-fade-in">
    <div class="page-header">
        <div><h5>All Payments</h5><p>Manage student fee payments</p></div>
        <a href="{{ route('payments.create') }}" class="btn-fpb btn-fpb-success"><i class="bi bi-plus-lg"></i> Record Payment</a>
    </div>
    <div class="data-table">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Payment ID</th><th>Student</th><th>Course</th><th>Amount</th><th>Date</th><th>Method</th><th>Type</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse($payments as $payment)
                    <tr>
                        <td class="fw-bold">{{ $payment->payment_id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle" style="width: 30px; height: 30px; font-size: 0.7rem;">{{ strtoupper(substr($payment->student->first_name, 0, 1)) }}</div>
                                <span>{{ $payment->student->full_name }}</span>
                            </div>
                        </td>
                        <td>{{ $payment->enrollment->course->course_name }}</td>
                        <td class="fw-bold text-success">₦{{ number_format($payment->amount, 2) }}</td>
                        <td>{{ $payment->payment_date->format('M d, Y') }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                        <td>{{ ucfirst($payment->payment_type) }}</td>
                        <td><span class="badge-fpb badge-{{ $payment->status }}">{{ ucfirst($payment->status) }}</span></td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('payments.show', $payment) }}" class="btn-fpb btn-fpb-primary btn-fpb-sm" title="View"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('payments.edit', $payment) }}" class="btn-fpb btn-fpb-warning btn-fpb-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('payments.destroy', $payment) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this payment?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-fpb btn-fpb-danger btn-fpb-sm" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center py-5"><i class="bi bi-inbox fs-1 text-muted"></i><p class="text-muted mt-2">No payments found. <a href="{{ route('payments.create') }}">Record your first payment</a>.</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="pagination-fpb">{{ $payments->links() }}</div>
</div>
@endsection
