<?php

namespace App\Http\Controllers;

use App\Models\Result;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function index()
    {
        $results = Result::with(['student', 'course'])->latest()->paginate(10);
        return view('results.index', compact('results'));
    }

    public function create()
    {
        $students = Student::where('status', 'active')->get();
        $courses = Course::where('status', 'active')->get();
        return view('results.create', compact('students', 'courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'enrollment_id' => 'required|exists:enrollments,id',
            'ca_score' => 'required|numeric|min:0|max:40',
            'exam_score' => 'required|numeric|min:0|max:60',
            'semester' => 'required|in:First,Second',
            'session' => 'required|string|max:20',
            'comments' => 'nullable|string',
            'status' => 'required|in:draft,published,locked'
        ]);

        $total = $validated['ca_score'] + $validated['exam_score'];
        [$grade, $remark] = Result::calculateGrade($total);

        $validated['total_score'] = $total;
        $validated['grade'] = $grade;
        $validated['remark'] = $remark;

        Result::create($validated);
        return redirect()->route('results.index')->with('success', 'Result recorded!');
    }

    public function show(Result $result)
    {
        $result->load(['student', 'course', 'enrollment']);
        return view('results.show', compact('result'));
    }

    public function edit(Result $result)
    {
        $students = Student::where('status', 'active')->get();
        $courses = Course::where('status', 'active')->get();
        return view('results.edit', compact('result', 'students', 'courses'));
    }

    public function update(Request $request, Result $result)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'enrollment_id' => 'required|exists:enrollments,id',
            'ca_score' => 'required|numeric|min:0|max:40',
            'exam_score' => 'required|numeric|min:0|max:60',
            'semester' => 'required|in:First,Second',
            'session' => 'required|string|max:20',
            'comments' => 'nullable|string',
            'status' => 'required|in:draft,published,locked'
        ]);

        $total = $validated['ca_score'] + $validated['exam_score'];
        [$grade, $remark] = Result::calculateGrade($total);

        $validated['total_score'] = $total;
        $validated['grade'] = $grade;
        $validated['remark'] = $remark;

        $result->update($validated);
        return redirect()->route('results.index')->with('success', 'Result updated!');
    }

    public function destroy(Result $result)
    {
        $result->delete();
        return redirect()->route('results.index')->with('success', 'Result deleted!');
    }

    public function transcript()
    {
        $results = Result::with('course')->where('status', 'published')->latest()->get();
        $cgpa = $results->avg('total_score') / 20;
        return view('results.transcript', compact('results', 'cgpa'));
    }
}