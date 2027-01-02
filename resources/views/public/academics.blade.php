@extends('layouts.public')

@section('title', 'Academics')

@section('content')
    {{-- ================= PAGE INTRO ================= --}}
    <section class="w-full px-10 py-20 bg-white">
        <div class="border-l-4 border-green pl-5 mb-12">
            <p class="text-green text-sm font-bold tracking-[0.3em] uppercase mb-2">What We Offer</p>
            <h1 class="font-serif text-5xl font-bold text-navy leading-tight">Six Pathways to Excellence</h1>
        </div>

        <p class="text-gray-700 text-lg leading-relaxed max-w-3xl mb-12">
            {{ config('app.school.name') }} offers six comprehensive academic programmes, each designed to develop critical thinking, subject mastery, and the skills needed for tertiary education and professional life.
        </p>

        {{-- ================= PROGRAMME CARDS ================= --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @php
                $programmeData = [
                    'General Science' => [
                        'icon' => '🔬',
                        'subjects' => 'Biology, Chemistry, Physics, Geography, Computing and Additional Mathematics.',
                    ],
                    'General Arts' => [
                        'icon' => '📖',
                        'subjects' => 'History, Government, Literature, Languages, Economics and Religious Studies.',
                    ],
                    'Business' => [
                        'icon' => '💼',
                        'subjects' => 'Financial Accounting, Cost Accounting, Economics, ICT and Additional Maths.',
                    ],
                    'Visual Arts' => [
                        'icon' => '🎨',
                        'subjects' => 'Ceramics, Art & Design Foundation, Art & Design Studio and Elective ICT.',
                    ],
                    'Home Economics' => [
                        'icon' => '🍳',
                        'subjects' => 'Food & Nutrition, Clothing & Textiles, Management in Living and Economics.',
                    ],
                    'Fashion' => [
                        'icon' => '✂️',
                        'subjects' => 'Fashion Design, Textiles, Clothing Construction and Creative Studies.',
                    ],
                ];
            @endphp

            @foreach(config('app.school.programmes') as $programme)
                @php
                    $data = $programmeData[$programme] ?? [
                        'icon' => '📘',
                        'subjects' => 'A comprehensive academic track under the Ghana Education Service syllabus.',
                    ];
                @endphp
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 border-t-4 border-green p-8 hover:shadow-md transition">
                    <div class="text-4xl mb-4">{{ $data['icon'] }}</div>
                    <h3 class="font-serif text-2xl font-bold text-navy mb-3">{{ $programme }}</h3>
                    <p class="text-gray-600 leading-relaxed text-sm mb-6">
                        {{ $data['subjects'] }}
                    </p>
                    <a href="{{ url('/academics') }}" class="text-brand font-semibold text-sm hover:text-green transition">
                        View Subjects →
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ================= CTA ================= --}}
    <section class="bg-navy py-20">
        <div class="w-full px-10 text-center">
            <h2 class="font-serif text-4xl font-bold text-white mb-4">Ready to Choose Your Pathway?</h2>
            <p class="text-white text-lg max-w-2xl mx-auto mb-8">
                Every programme prepares students for the WASSCE and for tertiary education. Apply now to secure your place.
            </p>
            <div class="flex justify-center space-x-4">
                <a href="{{ url('/admissions') }}" class="bg-green hover:bg-greenDark text-white font-bold px-8 py-4 rounded-lg text-lg">Apply for Admission</a>
                <a href="{{ url('/contact') }}" class="bg-transparent border-2 border-white text-white hover:bg-white hover:text-navyDark font-bold px-8 py-4 rounded-lg text-lg transition">Contact the School</a>
            </div>
        </div>
    </section>
@endsection