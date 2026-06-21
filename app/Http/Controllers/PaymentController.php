<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Student;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['student', 'enrollment.course'])->latest()->paginate(10);
        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $students = Student::where('status', 'active')->get();
        $enrollments = Enrollment::with('course')->where('status', 'enrolled')->get();
        return view('payments.create', compact('students', 'enrollments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'payment_id' => 'required|string|unique:payments',
            'student_id' => 'required|exists:students,id',
            'enrollment_id' => 'required|exists:enrollments,id',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,card,bank_transfer,online',
            'payment_type' => 'required|in:tuition,registration,exam,other',
            'description' => 'nullable|string',
            'status' => 'required|in:paid,pending,failed,refunded'
        ]);

        Payment::create($validated);

        return redirect()->route('payments.index')
            ->with('success', 'Payment recorded successfully!');
    }

    public function show(Payment $payment)
    {
        $payment->load(['student', 'enrollment.course']);
        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        $students = Student::where('status', 'active')->get();
        $enrollments = Enrollment::with('course')->get();
        return view('payments.edit', compact('payment', 'students', 'enrollments'));
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'payment_id' => 'required|string|unique:payments,payment_id,' . $payment->id,
            'student_id' => 'required|exists:students,id',
            'enrollment_id' => 'required|exists:enrollments,id',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,card,bank_transfer,online',
            'payment_type' => 'required|in:tuition,registration,exam,other',
            'description' => 'nullable|string',
            'status' => 'required|in:paid,pending,failed,refunded'
        ]);

        $payment->update($validated);

        return redirect()->route('payments.index')
            ->with('success', 'Payment updated successfully!');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('payments.index')
            ->with('success', 'Payment deleted successfully!');
    }
}
