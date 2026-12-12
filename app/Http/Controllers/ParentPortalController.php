<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; // <--- This was missing!
use App\Models\Announcement;
use App\Models\Student;
use App\Models\Result;
use Illuminate\Support\Facades\Hash;

class ParentPortalController extends Controller
{
    private function getStudent()
    {
        $student = auth()->user()->student()->with('classRoom')->first();
        if (!$student) abort(404, 'No student profile linked to this account.');
        return $student;
    }

    public function dashboard()
    {
        $student = $this->getStudent();
        $currentTerm = 'Term 2';
        $currentYear = 2026;
        
        $results = $student->results()
            ->with('subject')
            ->where('published', true)
            ->where('term', $currentTerm)
            ->where('academic_year', $currentYear)
            ->get();

        $averageScore = $results->count() > 0 ? round($results->avg('total_score'), 1) : 0;

        $classmates = Student::where('class_id', $student->class_id)->pluck('id')->toArray();
        $scores = [];
        foreach ($classmates as $id) {
            $scores[$id] = Result::where('student_id', $id)
                ->where('term', $currentTerm)
                ->where('academic_year', $currentYear)
                ->where('published', true)
                ->sum('total_score');
        }
        arsort($scores);
        $position = 1;
        foreach ($scores as $id => $score) {
            if ($id == $student->id) break;
            $position++;
        }
        $totalStudents = count($classmates);

        $totalDays = $student->attendance()->count();
        $absentDays = $student->attendance()->where('status', 'absent')->count();
        $presentDays = $totalDays - $absentDays;
        $attendanceRate = $totalDays > 0 ? round(($presentDays / $totalDays) * 100) : 0;

        $announcements = Announcement::where('is_published', true)
                            ->whereIn('audience', ['all', 'parents'])
                            ->orderBy('published_at', 'desc')
                            ->take(2)
                            ->get();

        return view('portal.child_dashboard', compact(
            'student', 'results', 'averageScore', 'position', 'totalStudents', 'attendanceRate', 'absentDays', 'announcements'
        ));
    }

    public function results()
    {
        $student = $this->getStudent();
        $results = $student->results()->with('subject')->where('published', true)->get();
        return view('portal.results', compact('student', 'results'));
    }

    public function attendance()
    {
        $student = $this->getStudent();
        $attendance = $student->attendance()->orderBy('date', 'desc')->get();
        return view('portal.attendance', compact('student', 'attendance'));
    }

    public function announcements()
    {
        $student = $this->getStudent();
        $announcements = Announcement::where('is_published', true)
                            ->whereIn('audience', ['all', 'parents'])
                            ->orderBy('published_at', 'desc')
                            ->get();
        return view('portal.announcements', compact('student', 'announcements'));
    }

    public function fees()
    {
        $student = $this->getStudent();
        $fees = [
            'tuition' => 450,
            'pta' => 50,
            'ict' => 40,
            'total' => 540,
            'paid' => 390,
            'balance' => 150,
            'due_date' => 'January 20, 2027'
        ];
        return view('portal.fees', compact('student', 'fees'));
    }

    public function settings()
    {
        $student = $this->getStudent();
        return view('portal.settings', compact('student'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'The provided password does not match your current password.']);
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with('success', 'Password updated successfully!');
    }
}