@extends('layouts.public')
@section('title', 'Academics')
@section('content')
    <div class="bg-brand-light py-16">
        <div class="max-w-6xl mx-auto px-6">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Academics</h1>
            <p class="text-lg text-gray-600">A balanced curriculum that follows the Ghana Education Service syllabus.</p>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-6 py-16">
        <h2 class="text-2xl font-bold text-gray-800 mb-8">Subjects</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @forelse($subjects as $subject)
                <div class="bg-gray-50 p-6 rounded-xl border border-gray-100 text-center">
                    <h3 class="font-bold text-gray-900">{{ $subject->name }}</h3>
                    <p class="text-sm text-gray-500 mt-1">JHS 1 - 3</p>
                </div>
            @empty
                <div class="col-span-4 text-center py-10 text-gray-500">No subjects found in the database.</div>
            @endforelse
        </div>
    </div>
@endsection