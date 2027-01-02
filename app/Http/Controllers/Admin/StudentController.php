<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\ClassRoom;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('classRoom')->latest()->get();
        return view('admin.students.index', compact('students'));
    }

    public function create()
    {
        $classes = ClassRoom::all();
        return view('admin.students.create', compact('classes'));
    }

            public function store(Request $request)
    {
        $request->validate([
            'admission_no' => 'required|unique:students',
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'gender' => 'required|in:male,female',
            'class_id' => 'required|exists:classes,id',
            'password' => 'required|min:6',
        ]);

        // Last name initials (lowercase) + full first name (lowercase) + admission no
        // Example: Vincent Awuah Antepim + 0001 → aavincent0001@st.droboshs.edu.gh
        $nameParts = explode(' ', trim($request->last_name));
        $lastInitials = '';
        foreach ($nameParts as $part) {
            if ($part !== '') {
                $lastInitials .= strtolower($part[0]);
            }
        }

        $firstLower = strtolower($request->first_name);
        $admissionNo = $request->admission_no;

        $loginEmail = $lastInitials . $firstLower . $admissionNo . '@st.droboshs.edu.gh';

        $fullName = $request->first_name . ' ' . $request->last_name;

        $user = User::create([
            'name' => $fullName,
            'email' => $loginEmail,
            'password' => Hash::make($request->password),
            'role' => 'parent',
        ]);

        Student::create([
            'admission_no' => $request->admission_no,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'class_id' => $request->class_id,
            'parent_id' => $user->id,
        ]);

        return redirect()->route('admin.students.index')->with('success', 'Student created. Login email: ' . $loginEmail);
    }
    // ADD THIS NEW METHOD
    public function destroy(Student $student)
    {
        // Delete the linked User account first
        if ($student->parent) {
            $student->parent->delete();
        }
        // Then delete the student profile
        $student->delete();

        return redirect()->route('admin.students.index')->with('success', 'Student deleted successfully.');
    }
}