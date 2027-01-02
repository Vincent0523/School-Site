@extends('layouts.public')

@section('title', 'Our Staff')

@section('content')
    {{-- ================= PAGE INTRO ================= --}}
    <section class="w-full px-10 py-20 bg-white">
        <div class="border-l-4 border-green pl-5 mb-12">
            <p class="text-green text-sm font-bold tracking-[0.3em] uppercase mb-2">Campus Life</p>
            <h1 class="font-serif text-5xl font-bold text-navy leading-tight">Our Staff</h1>
        </div>

        <p class="text-gray-700 text-lg leading-relaxed max-w-3xl mb-12">
            Qualified, caring teachers and staff who know every student by name at {{ config('app.school.name') }}.
        </p>

        {{-- ================= LEADERSHIP ================= --}}
        <h2 class="font-serif text-3xl font-bold text-navy mb-6">School Leadership</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">
            <div class="bg-gray-50 rounded-2xl border-t-4 border-green p-8 text-center shadow-sm">
                <div class="w-20 h-20 bg-navy text-white rounded-full mx-auto mb-4 flex items-center justify-center text-2xl font-serif font-bold">
                    {{ substr(config('app.school.headmaster'), 0, 1) }}
                </div>
                <h3 class="font-serif text-xl font-bold text-navy">{{ config('app.school.headmaster') }}</h3>
                <p class="text-green text-sm font-semibold uppercase tracking-wider mt-1">Headmaster</p>
            </div>
            <div class="bg-gray-50 rounded-2xl border-t-4 border-green p-8 text-center shadow-sm">
                <div class="w-20 h-20 bg-navy text-white rounded-full mx-auto mb-4 flex items-center justify-center text-2xl font-serif font-bold">
                    {{ substr(config('app.school.asst_academics'), 0, 1) }}
                </div>
                <h3 class="font-serif text-xl font-bold text-navy">{{ config('app.school.asst_academics') }}</h3>
                <p class="text-green text-sm font-semibold uppercase tracking-wider mt-1">Assistant Head, Academics</p>
            </div>
            <div class="bg-gray-50 rounded-2xl border-t-4 border-green p-8 text-center shadow-sm">
                <div class="w-20 h-20 bg-navy text-white rounded-full mx-auto mb-4 flex items-center justify-center text-2xl font-serif font-bold">
                    {{ substr(config('app.school.asst_admin'), 0, 1) }}
                </div>
                <h3 class="font-serif text-xl font-bold text-navy">{{ config('app.school.asst_admin') }}</h3>
                <p class="text-green text-sm font-semibold uppercase tracking-wider mt-1">Assistant Head, Administration</p>
            </div>
        </div>

        {{-- ================= TEACHING STAFF ================= --}}
        <h2 class="font-serif text-3xl font-bold text-navy mb-6">Teaching Staff</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($staff as $member)
                <div class="bg-gray-50 rounded-xl border border-gray-100 p-6 text-center">
                    <div class="w-16 h-16 bg-navy text-white rounded-full mx-auto mb-4 flex items-center justify-center text-xl font-serif font-bold">
                        {{ substr($member->name, 0, 1) }}
                    </div>
                    <h3 class="font-bold text-navy">{{ $member->name }}</h3>
                    <p class="text-green text-xs font-semibold uppercase tracking-wider mt-1">{{ ucfirst($member->role) }}</p>
                </div>
            @empty
                <div class="col-span-4 text-center py-10 text-gray-500">No staff records yet.</div>
            @endforelse
        </div>
    </section>
@endsection