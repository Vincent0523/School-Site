<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassRoom;
use App\Models\Result;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function index()
    {
        // Show classes assigned to the teacher
        $classes = ClassRoom::where('teacher_id', auth()->id())->withCount('students')->get();
        return view('teacher.dashboard', compact('classes'));
    }

    public function entry(ClassRoom $class)
    {
        if ($class->teacher_id !== auth()->id()) {
            abort(403, 'You are not assigned to this class.');
        }

        $students = Student::where('class_id', $class->id)->get();
        $subjects = Subject::all();

        return view('teacher.results.entry', compact('class', 'students', 'subjects'));
    }

    public function store(Request $request, ClassRoom $class)
    {
        if ($class->teacher_id !== auth()->id()) {
            abort(403, 'You are not assigned to this class.');
        }

        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'term' => 'required|string',
            'academic_year' => 'required|integer',
            'scores' => 'required|array',
        ]);

        foreach ($request->scores as $studentId => $scores) {
            $classScore = $scores['class_score'] ?? 0;
            $examScore = $scores['exam_score'] ?? 0;
            $total = $classScore + $examScore;

            $grade = 'F9';
            if ($total >= 80) $grade = 'A1';
            elseif ($total >= 75) $grade = 'B2';
            elseif ($total >= 70) $grade = 'B3';
            elseif ($total >= 65) $grade = 'C4';
            elseif ($total >= 60) $grade = 'C5';
            elseif ($total >= 55) $grade = 'C6';
            elseif ($total >= 50) $grade = 'D7';
            elseif ($total >= 45) $grade = 'E8';

            Result::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'subject_id' => $request->subject_id,
                    'term' => $request->term,
                    'academic_year' => $request->academic_year,
                ],
                [
                    'class_score' => $classScore,
                    'exam_score' => $examScore,
                    'total_score' => $total,
                    'grade' => $grade,
                    'entered_by' => auth()->id(),
                    'published' => false, 
                ]
            );
        }

        return back()->with('success', 'Results saved successfully as draft.');
    }


        public function settings()
    {
        return view('teacher.settings');
    }

    public function updatePassword(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = auth()->user();

        if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'The provided password does not match your current password.']);
        }

        $user->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->password)
        ]);

        return back()->with('success', 'Password updated successfully!');
    }
}
