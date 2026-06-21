<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'course_id', 'enrollment_id', 'ca_score', 'exam_score',
        'total_score', 'grade', 'remark', 'semester', 'session', 'comments', 'status'
    ];

    protected $casts = [
        'ca_score' => 'decimal:2',
        'exam_score' => 'decimal:2',
        'total_score' => 'decimal:2',
    ];

    public function student() { return $this->belongsTo(Student::class); }
    public function course() { return $this->belongsTo(Course::class); }
    public function enrollment() { return $this->belongsTo(Enrollment::class); }

    public static function calculateGrade($total)
    {
        return match(true) {
            $total >= 70 => ['A', 'Excellent'],
            $total >= 60 => ['B', 'Very Good'],
            $total >= 50 => ['C', 'Good'],
            $total >= 45 => ['D', 'Pass'],
            $total >= 40 => ['E', 'Fair'],
            default => ['F', 'Fail'],
        };
    }
}