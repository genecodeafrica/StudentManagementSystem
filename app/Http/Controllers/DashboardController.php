<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_students' => Student::count(),
            'active_students' => Student::where('status', 'active')->count(),
            'total_teachers' => Teacher::count(),
            'active_teachers' => Teacher::where('status', 'active')->count(),
            'total_courses' => Course::count(),
            'active_courses' => Course::where('status', 'active')->count(),
            'total_enrollments' => Enrollment::count(),
            'total_payments' => Payment::where('status', 'paid')->count(),
            'total_revenue' => Payment::where('status', 'paid')->sum('amount')
        ];

        $recent_enrollments = Enrollment::with(['student', 'course'])
            ->latest()
            ->take(5)
            ->get();

        $recent_payments = Payment::with('student')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact('stats', 'recent_enrollments', 'recent_payments'));
    }
}
