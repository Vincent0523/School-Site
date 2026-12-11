<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassRoom;
use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        // Show classes for attendance
        $classes = ClassRoom::where('teacher_id', auth()->id())->withCount('students')->get();
        return view('teacher.attendance.index', compact('classes'));
    }

    public function mark(ClassRoom $class)
    {
        if ($class->teacher_id !== auth()->id()) {
            abort(403, 'You are not assigned to this class.');
        }

        $students = Student::where('class_id', $class->id)->get();
        $today = date('Y-m-d');
        
        // Check if attendance is already marked for today
        $existingAttendance = Attendance::whereIn('student_id', $students->pluck('id'))
                                        ->where('date', $today)
                                        ->get()
                                        ->keyBy('student_id');

        return view('teacher.attendance.mark', compact('class', 'students', 'today', 'existingAttendance'));
    }

    public function store(Request $request, ClassRoom $class)
    {
        if ($class->teacher_id !== auth()->id()) {
            abort(403, 'You are not assigned to this class.');
        }

        $request->validate([
            'date' => 'required|date',
            'status' => 'required|array',
        ]);

        foreach ($request->status as $studentId => $status) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'date' => $request->date,
                ],
                [
                    'status' => $status,
                    'recorded_by' => auth()->id(),
                ]
            );
        }

        return back()->with('success', 'Attendance saved successfully for ' . $request->date);
    }
}