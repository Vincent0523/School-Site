@extends('layouts.teacher')

@section('title', 'Select Class for Attendance')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Mark Attendance</h2>
        <p class="text-gray-500">Select a class to take attendance for today.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($classes as $class)
            <div class="bg-white rounded-lg shadow-md border-t-4 border-green-600 p-6">
                <h3 class="text-2xl font-bold text-gray-800 mb-1">{{ $class->name }}</h3>
                <p class="text-gray-500 mb-4">Level: {{ $class->level }}</p>
                
                <div class="bg-green-50 p-4 rounded-lg mb-4">
                    <p class="text-sm text-gray-600">Total Students</p>
                    <p class="text-lg font-semibold text-green-800">{{ $class->students_count }}</p>
                </div>

                <a href="{{ route('teacher.attendance.mark', $class->id) }}" class="block w-full bg-green-600 hover:bg-green-700 text-white text-center py-2 rounded font-semibold transition">
                    Take Attendance &rarr;
                </a>
            </div>
        @empty
            <div class="col-span-3 text-center py-12">
                <p class="text-gray-500 text-xl">You have not been assigned to any classes yet.</p>
            </div>
        @endforelse
    </div>
@endsection