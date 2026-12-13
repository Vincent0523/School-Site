<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\User;
use App\Models\Announcement;
use App\Models\Admission;

class PublicController extends Controller
{
    public function home()
    {
        $news = Announcement::where('is_published', true)->whereIn('audience', ['all', 'public'])->latest('published_at')->take(3)->get();
        return view('welcome', compact('news'));
    }

    public function about() { return view('public.about'); }

    public function admissions()
    {
        return view('public.admissions');
    }

        public function storeAdmission(Request $request)
    {
        $request->validate([
            'parent_name' => 'required|string|max:255',
            'child_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'parent_phone' => 'required|string|max:20',
            'class_applying' => 'required|string',
        ]);

        Admission::create([
            'parent_name' => $request->parent_name,
            'child_name' => $request->child_name,
            'date_of_birth' => $request->date_of_birth,
            'parent_phone' => $request->parent_phone,
            'class_applying' => $request->class_applying,
        ]);

        return back()->with('success', 'Application submitted successfully! The school will contact you soon.');
    }

    public function academics()
    {
        $subjects = Subject::all();
        return view('public.academics', compact('subjects'));
    }

    public function staff()
    {
        $staff = User::whereIn('role', ['teacher', 'admin'])->get();
        return view('public.staff', compact('staff'));
    }

    public function news()
    {
        $announcements = Announcement::where('is_published', true)->whereIn('audience', ['all', 'public'])->latest('published_at')->get();
        return view('public.news', compact('announcements'));
    }

    public function contact() { return view('public.contact'); }

        public function gallery()
    {
        $images = \App\Models\Gallery::latest()->get();
        return view('public.gallery', compact('images'));
    }
}