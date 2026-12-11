<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\ClassRoom;
use App\Models\User;
use App\Models\Result;

class DashboardController extends Controller
{
    public function index()
    {
        // Get some quick stats
        $totalStudents = Student::count();
        $totalTeachers = User::where('role', 'teacher')->count();
        $totalClasses = ClassRoom::count();

        // Get results that are entered by teachers but NOT published yet
        $pendingResults = Result::with(['student', 'subject'])
            ->where('published', false)
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('totalStudents', 'totalTeachers', 'totalClasses', 'pendingResults'));
    }

    public function publishResults()
    {
        // Publish all draft results at once
        Result::where('published', false)->update(['published' => true]);

        return back()->with('success', 'All pending results have been published to the Student Portal!');
    }
}