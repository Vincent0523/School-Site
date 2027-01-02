@extends('layouts.public')

@section('title', 'PTA')

@section('content')
    {{-- ================= PAGE INTRO ================= --}}
    <section class="w-full px-10 py-20 bg-white">
        <div class="border-l-4 border-green pl-5 mb-12">
            <p class="text-green text-sm font-bold tracking-[0.3em] uppercase mb-2">Parent-Teacher Association</p>
            <h1 class="font-serif text-5xl font-bold text-navy leading-tight">PTA</h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            {{-- Left: intro --}}
            <div class="lg:col-span-2">
                <p class="text-gray-700 text-lg leading-relaxed mb-6">
                    The Parent-Teacher Association (PTA) of {{ config('app.school.name') }} is a partnership between parents and teachers working together to support the education and welfare of every student. The PTA bridges home and school, ensuring that parents are actively involved in the life of the school.
                </p>
                <p class="text-gray-700 text-lg leading-relaxed mb-8">
                    Through regular meetings, fundraising activities and collaborative projects, the PTA supports the school in providing quality education and a safe learning environment for all students.
                </p>

                <h2 class="font-serif text-2xl font-bold text-navy mb-4">What the PTA Does</h2>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-start space-x-3"><span class="text-green font-bold mt-0.5">✓</span><span>Promotes partnership between parents and teachers</span></li>
                    <li class="flex items-start space-x-3"><span class="text-green font-bold mt-0.5">✓</span><span>Supports school projects and infrastructure development</span></li>
                    <li class="flex items-start space-x-3"><span class="text-green font-bold mt-0.5">✓</span><span>Organises fundraising and welfare activities</span></li>
                    <li class="flex items-start space-x-3"><span class="text-green font-bold mt-0.5">✓</span><span>Provides a forum for parents to voice concerns and ideas</span></li>
                    <li class="flex items-start space-x-3"><span class="text-green font-bold mt-0.5">✓</span><span>Supports student welfare and academic progress</span></li>
                </ul>
            </div>

            {{-- Right: PTA leadership card --}}
            <div class="bg-gray-50 rounded-2xl border-t-4 border-green p-8 text-center shadow-sm h-fit">
                <div class="w-28 h-28 bg-navy text-white rounded-full mx-auto mb-4 flex items-center justify-center text-4xl font-serif font-bold shadow-lg">
                    P
                </div>
                <h3 class="font-serif text-2xl font-bold text-navy">PTA Chairperson</h3>
                <p class="text-green text-sm font-semibold uppercase tracking-wider mt-1 mb-4">Chairperson</p>
                <p class="text-gray-600 text-sm leading-relaxed">Leads the PTA in promoting partnership between parents and the school.</p>
            </div>
        </div>
    </section>

    {{-- ================= PTA EXECUTIVES ================= --}}
    <section class="w-full px-10 py-20 bg-gray-50">
        <div class="text-center mb-14">
            <p class="text-gray-500 text-sm font-bold tracking-[0.3em] mb-2">EXECUTIVES</p>
            <h2 class="font-serif text-5xl font-bold text-navy mb-4">PTA Executives</h2>
            <div class="w-12 h-1 bg-green mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center">
                <div class="w-20 h-20 bg-navy text-white rounded-full mx-auto mb-4 flex items-center justify-center text-2xl font-serif font-bold">C</div>
                <h3 class="font-serif text-xl font-bold text-navy">Chairperson</h3>
                <p class="text-green text-sm font-semibold uppercase tracking-wider mt-1">PTA Chair</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center">
                <div class="w-20 h-20 bg-navy text-white rounded-full mx-auto mb-4 flex items-center justify-center text-2xl font-serif font-bold">V</div>
                <h3 class="font-serif text-xl font-bold text-navy">Vice Chairperson</h3>
                <p class="text-green text-sm font-semibold uppercase tracking-wider mt-1">Vice Chair</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center">
                <div class="w-20 h-20 bg-navy text-white rounded-full mx-auto mb-4 flex items-center justify-center text-2xl font-serif font-bold">S</div>
                <h3 class="font-serif text-xl font-bold text-navy">Secretary</h3>
                <p class="text-green text-sm font-semibold uppercase tracking-wider mt-1">PTA Secretary</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center">
                <div class="w-20 h-20 bg-navy text-white rounded-full mx-auto mb-4 flex items-center justify-center text-2xl font-serif font-bold">T</div>
                <h3 class="font-serif text-xl font-bold text-navy">Treasurer</h3>
                <p class="text-green text-sm font-semibold uppercase tracking-wider mt-1">PTA Treasurer</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center">
                <div class="w-20 h-20 bg-navy text-white rounded-full mx-auto mb-4 flex items-center justify-center text-2xl font-serif font-bold">{{ substr(config('app.school.headmaster'), 0, 1) }}</div>
                <h3 class="font-serif text-xl font-bold text-navy">{{ config('app.school.headmaster') }}</h3>
                <p class="text-green text-sm font-semibold uppercase tracking-wider mt-1">Headmaster (Patron)</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center">
                <div class="w-20 h-20 bg-navy text-white rounded-full mx-auto mb-4 flex items-center justify-center text-2xl font-serif font-bold">X</div>
                <h3 class="font-serif text-xl font-bold text-navy">Executive Member</h3>
                <p class="text-green text-sm font-semibold uppercase tracking-wider mt-1">Member</p>
            </div>
        </div>
    </section>

    {{-- ================= CTA ================= --}}
    <section class="bg-navy py-20">
        <div class="w-full px-10 text-center">
            <h2 class="font-serif text-4xl font-bold text-white mb-4">Join the PTA</h2>
            <p class="text-white text-lg max-w-2xl mx-auto mb-8">
                Every parent is a member of the PTA. Attend meetings, share ideas and support the education of our students.
            </p>
            <a href="{{ url('/contact') }}" class="inline-block bg-green hover:bg-greenDark text-white font-bold px-8 py-4 rounded-lg">Contact the School</a>
        </div>
    </section>
@endsection