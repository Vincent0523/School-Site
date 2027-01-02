@extends('layouts.public')

@section('title', $programme)

@section('content')
    {{-- ================= PROGRAMME INTRO ================= --}}
    <section class="w-full px-10 py-20 bg-white">
        <div class="border-l-4 border-green pl-5 mb-10">
            <p class="text-green text-sm font-bold tracking-[0.3em] uppercase mb-2">Academic Programme</p>
            <h1 class="font-serif text-5xl font-bold text-navy leading-tight">{{ $programme }}</h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <div class="lg:col-span-2">
                <p class="text-gray-700 text-lg leading-relaxed mb-6">
                    {{ $description }}
                </p>

                <h2 class="font-serif text-2xl font-bold text-navy mb-4">Subjects Offered</h2>
                <ul class="space-y-3 text-gray-700 mb-10">
                    @foreach($subjects as $subject)
                        <li class="flex items-start space-x-3">
                            <span class="text-green font-bold mt-0.5">✓</span>
                            <span>{{ $subject }}</span>
                        </li>
                    @endforeach
                </ul>

                <a href="{{ url('/academics') }}" class="inline-block bg-navy hover:bg-navyDark text-white font-bold px-8 py-3 rounded-lg">
                    ← All Programmes
                </a>
            </div>

            <div class="bg-gray-50 rounded-2xl border-t-4 border-green p-8 h-fit shadow-sm">
                <h3 class="font-serif text-xl font-bold text-navy mb-4">Quick Facts</h3>
                <ul class="space-y-3 text-sm text-gray-600">
                    <li><strong class="text-navy">Programme:</strong> {{ $programme }}</li>
                    <li><strong class="text-navy">Level:</strong> Form 1 – Form 3</li>
                    <li><strong class="text-navy">Examination:</strong> WASSCE</li>
                    <li><strong class="text-navy">School:</strong> {{ config('app.school.name') }}</li>
                </ul>
            </div>
        </div>
    </section>

    {{-- ================= CTA ================= --}}
    <section class="bg-navy py-20">
        <div class="w-full px-10 text-center">
            <h2 class="font-serif text-4xl font-bold text-white mb-4">Choose {{ $programme }} at {{ config('app.school.short_name') }}</h2>
            <p class="text-white text-lg max-w-2xl mx-auto mb-8">
                Apply today and begin your journey toward academic excellence.
            </p>
            <a href="{{ url('/admissions') }}" class="inline-block bg-green hover:bg-greenDark text-white font-bold px-8 py-4 rounded-lg text-lg">Apply for Admission</a>
        </div>
    </section>
@endsection