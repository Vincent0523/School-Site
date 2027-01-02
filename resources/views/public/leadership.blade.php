@extends('layouts.public')

@section('title', 'Leadership')

@section('content')
    {{-- ================= PAGE INTRO ================= --}}
    <section class="w-full px-10 py-20 bg-white">
        <div class="border-l-4 border-green pl-5 mb-12">
            <p class="text-green text-sm font-bold tracking-[0.3em] uppercase mb-2">Our Leadership</p>
            <h1 class="font-serif text-5xl font-bold text-navy leading-tight">Meet Our Leaders</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl">
            {{-- HEADMASTER --}}
            <div class="bg-gray-50 rounded-2xl border-t-4 border-green p-8 text-center shadow-sm">
                <img src="{{ asset('images/headmaster.jpg') }}" alt="{{ config('app.school.headmaster') }}" class="w-28 h-28 rounded-full mx-auto mb-4 object-cover border-4 border-white shadow-lg">
                <h3 class="font-serif text-2xl font-bold text-navy">{{ config('app.school.headmaster') }}</h3>
                <p class="text-green text-sm font-semibold uppercase tracking-wider mt-1 mb-4">Headmaster</p>
                <p class="text-gray-600 text-sm leading-relaxed">Leads the school with a commitment to discipline, academic excellence and holistic student development.</p>
            </div>

            {{-- ASST ACADEMICS --}}
            <div class="bg-gray-50 rounded-2xl border-t-4 border-green p-8 text-center shadow-sm">
                <div class="w-28 h-28 bg-navy text-white rounded-full mx-auto mb-4 flex items-center justify-center text-4xl font-serif font-bold shadow-lg">
                    {{ substr(config('app.school.asst_academics'), 0, 1) }}
                </div>
                <h3 class="font-serif text-2xl font-bold text-navy">{{ config('app.school.asst_academics') }}</h3>
                <p class="text-green text-sm font-semibold uppercase tracking-wider mt-1 mb-4">Assistant Head, Academics</p>
                <p class="text-gray-600 text-sm leading-relaxed">Oversees curriculum delivery, examinations and academic standards across all departments.</p>
            </div>

            {{-- ASST ADMIN --}}
            <div class="bg-gray-50 rounded-2xl border-t-4 border-green p-8 text-center shadow-sm">
                <div class="w-28 h-28 bg-navy text-white rounded-full mx-auto mb-4 flex items-center justify-center text-4xl font-serif font-bold shadow-lg">
                    {{ substr(config('app.school.asst_admin'), 0, 1) }}
                </div>
                <h3 class="font-serif text-2xl font-bold text-navy">{{ config('app.school.asst_admin') }}</h3>
                <p class="text-green text-sm font-semibold uppercase tracking-wider mt-1 mb-4">Assistant Head, Administration</p>
                <p class="text-gray-600 text-sm leading-relaxed">Manages school administration, student welfare, discipline and day-to-day operations.</p>
            </div>
        </div>
    </section>

    {{-- ================= HEADMASTER'S MESSAGE ================= --}}
    <section class="w-full px-10 py-20 bg-gray-50">
        <div class="max-w-5xl mx-auto bg-navy rounded-2xl p-10 text-white shadow-lg">
            <p class="text-green text-sm font-bold tracking-[0.3em] uppercase mb-3">From the Headmaster's Desk</p>
            <h2 class="font-serif text-4xl font-bold mb-6">A Word from Our Leader</h2>
            <p class="text-white text-lg italic leading-relaxed mb-6">
                "Welcome to {{ config('app.school.name') }} — a school where we believe in developing the whole person: academically, morally, and socially. Our school is built on the values of discipline, hard work, integrity and academic excellence. Together, we live our motto: {{ config('app.school.motto') }} ({{ config('app.school.motto_en') }})."
            </p>
            <p class="text-green font-bold text-lg">— {{ config('app.school.headmaster') }}, Headmaster</p>
        </div>
    </section>

    {{-- ================= SCHOOL LEADERSHIP STRUCTURE ================= --}}
    <section class="w-full px-10 py-20 bg-white">
        <div class="border-l-4 border-green pl-5 mb-10">
            <p class="text-green text-sm font-bold tracking-[0.3em] uppercase mb-2">Structure</p>
            <h2 class="font-serif text-4xl font-bold text-navy">How We Are Organised</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-5xl">
            <div class="bg-gray-50 rounded-xl p-6 border-l-4 border-green">
                <h3 class="font-serif text-xl font-bold text-navy mb-2">Academic Board</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Headed by the Assistant Head (Academics), the board coordinates all departments, subject panels and examination preparation.</p>
            </div>
            <div class="bg-gray-50 rounded-xl p-6 border-l-4 border-green">
                <h3 class="font-serif text-xl font-bold text-navy mb-2">Administration</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Led by the Assistant Head (Administration), handling student affairs, discipline, welfare and school records.</p>
            </div>
            <div class="bg-gray-50 rounded-xl p-6 border-l-4 border-green">
                <h3 class="font-serif text-xl font-bold text-navy mb-2">Departments &amp; HODs</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Each of the six academic programmes is led by a Head of Department responsible for teaching standards and results.</p>
            </div>
            <div class="bg-gray-50 rounded-xl p-6 border-l-4 border-green">
                <h3 class="font-serif text-xl font-bold text-navy mb-2">Board of Governors</h3>
                <p class="text-gray-600 text-sm leading-relaxed">The governing body provides strategic oversight and direction for the school.</p>
            </div>
        </div>

        <div class="max-w-5xl mt-10 flex flex-wrap gap-4">
            <a href="{{ url('/about/governors') }}" class="bg-navy hover:bg-navyDark text-white font-bold px-8 py-3 rounded-lg">Board of Governors</a>
            <a href="{{ url('/about/pta') }}" class="bg-green hover:bg-greenDark text-white font-bold px-8 py-3 rounded-lg">PTA</a>
        </div>
    </section>
@endsection