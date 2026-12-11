<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\ClassRoom;
use App\Models\User;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        // Fetch all students with their class and parent info
        $students = Student::with(['classRoom', 'parent'])->latest()->get();
        return view('admin.students.index', compact('students'));
    }

    public function create()
    {
        // Need classes and parents to populate the dropdowns
        $classes = ClassRoom::all();
        // Get users who are parents and don't have a child linked yet (optional logic, but good for now)
        $parents = User::where('role', 'parent')->get(); 
        
        return view('admin.students.create', compact('classes', 'parents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'admission_no' => 'required|unique:students',
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'gender' => 'required|in:male,female',
            'class_id' => 'required|exists:classes,id',
            'parent_id' => 'required|exists:users,id',
        ]);

        Student::create([
            'admission_no' => $request->admission_no,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'class_id' => $request->class_id,
            'parent_id' => $request->parent_id,
        ]);

        return redirect()->route('admin.students.index')->with('success', 'Student added successfully.');
    }
}