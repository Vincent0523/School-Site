<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\User;
use App\Models\Announcement;

class PublicController extends Controller
{
    public function home()
    {
        // Fetch latest 3 public/all announcements for the homepage
        $news = Announcement::where('is_published', true)
            ->whereIn('audience', ['all', 'public'])
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('welcome', compact('news'));
    }

    public function about() { return view('public.about'); }
    public function admissions() { return view('public.admissions'); }
    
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
        // Fetch all public announcements for the News page
        $announcements = Announcement::where('is_published', true)
            ->whereIn('audience', ['all', 'public'])
            ->latest('published_at')
            ->get();
            
        return view('public.news', compact('announcements'));
    }

    public function contact() { return view('public.contact'); }
}