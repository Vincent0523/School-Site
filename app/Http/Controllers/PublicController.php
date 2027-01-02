<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Announcement;
use App\Models\Admission;
use App\Models\Gallery;

class PublicController extends Controller
{
    // ================= HOME =================
    public function home()
    {
        $news = Announcement::where('is_published', true)
            ->whereIn('audience', ['all', 'public'])
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('welcome', compact('news'));
    }

    // ================= ABOUT =================
    public function about() { return view('public.about'); }
    public function history() { return view('public.history'); }
    public function mission() { return view('public.mission'); }
    public function leadership() { return view('public.leadership'); }
    public function governors() { return view('public.governors'); }
    public function pta() { return view('public.pta'); }

    // ================= ACADEMICS =================
    public function academics() { return view('public.academics'); }

    public function programme($slug)
    {
        $programmes = [
            'general-arts' => [
                'name' => 'General Arts',
                'description' => 'The General Arts programme offers a broad foundation in the humanities and social sciences, preparing students for careers in law, journalism, education, politics and public administration.',
                'subjects' => ['History', 'Government', 'Literature in English', 'Christian Religious Studies / Islamic Religious Studies', 'Economics', 'Geography', 'French', 'Ghanaian Language'],
            ],
            'general-science' => [
                'name' => 'General Science',
                'description' => 'The General Science programme builds strong foundations in the natural sciences, preparing students for medicine, engineering, pharmacy, agriculture and other science-related careers.',
                'subjects' => ['Biology', 'Chemistry', 'Physics', 'Elective Mathematics', 'Geography', 'Computing / ICT', 'Integrated Science (Core)'],
            ],
            'business' => [
                'name' => 'Business',
                'description' => 'The Business programme prepares students for careers in accounting, banking, finance, management and entrepreneurship.',
                'subjects' => ['Financial Accounting', 'Cost Accounting', 'Business Management', 'Economics', 'Elective Mathematics', 'ICT'],
            ],
            'visual-arts' => [
                'name' => 'Visual Arts',
                'description' => 'The Visual Arts programme develops creative and technical skills in art and design.',
                'subjects' => ['Ceramics', 'Art & Design Foundation', 'Art & Design Studio', 'Graphic Design', 'Textiles', 'Picture Making', 'Elective ICT'],
            ],
            'home-economics' => [
                'name' => 'Home Economics',
                'description' => 'The Home Economics programme equips students with practical life and professional skills in nutrition, clothing, family management and hospitality.',
                'subjects' => ['Food & Nutrition', 'Clothing & Textiles', 'Management in Living', 'General Knowledge in Art', 'Economics', 'Biology / Chemistry'],
            ],
            'fashion' => [
                'name' => 'Fashion',
                'description' => 'The Fashion programme develops skills in fashion design, garment construction and textile studies.',
                'subjects' => ['Fashion Design & Construction', 'Textiles', 'Clothing Construction', 'Creative Studies', 'General Knowledge in Art', 'ICT'],
            ],
        ];

        abort_unless(isset($programmes[$slug]), 404);

        $programme = $programmes[$slug]['name'];
        $description = $programmes[$slug]['description'];
        $subjects = $programmes[$slug]['subjects'];

        return view('public.programme', compact('programme', 'description', 'subjects'));
    }

    // ================= ADMISSIONS =================
    public function admissions() { return view('public.admissions'); }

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

    // ================= CAMPUS LIFE =================
    public function campus() { return view('public.campus'); }
    public function boarding() { return view('public.boarding'); }
    public function clubs() { return view('public.clubs'); }

    public function gallery()
    {
        $images = Gallery::latest()->get();
        return view('public.gallery', compact('images'));
    }

    // ================= STAFF =================
    public function staff()
    {
        $staff = User::whereIn('role', ['teacher', 'admin'])->get();
        return view('public.staff', compact('staff'));
    }

    // ================= NEWS =================
    public function news()
    {
        $announcements = Announcement::where('is_published', true)
            ->whereIn('audience', ['all', 'public'])
            ->latest('published_at')
            ->get();

        return view('public.news', compact('announcements'));
    }

    public function blog() { return view('public.blog'); }
    public function penNews() { return view('public.pen-news'); }

    // ================= CONTACT =================
    public function contact()
    {
        return view('public.contact');
    }

    public function contactStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        \Log::info('Contact form submission', $request->only('name', 'email', 'subject', 'message'));

        return back()->with('success', 'Thank you for your message. We will get back to you soon.');
    }
}