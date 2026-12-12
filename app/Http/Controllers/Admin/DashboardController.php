<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\ClassRoom;
use App\Models\User;
use App\Models\Result;
use App\Models\Subject;
use App\Models\Announcement;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $totalTeachers = User::where('role', 'teacher')->count();
        $totalClasses = ClassRoom::count();
        $totalSubjects = Subject::count();
        $totalAnnouncements = Announcement::count();

        // Get pending results
        $pendingResults = Result::with(['student', 'subject'])
            ->where('published', false)
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalStudents', 'totalTeachers', 'totalClasses', 
            'totalSubjects', 'totalAnnouncements', 'pendingResults'
        ));
    }

    public function publishResults()
    {
        Result::where('published', false)->update(['published' => true]);
        return back()->with('success', 'All pending results have been published to the Student Portal!');
    }

        public function settings()
    {
        return view('admin.settings');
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