@extends('layouts.portal')

@section('title', 'My Children')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($children as $child)
            <div class="bg-white rounded-lg shadow-md overflow-hidden border-t-4 border-blue-500">
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-gray-800 mb-1">{{ $child->full_name }}</h3>
                    <p class="text-gray-500 mb-4">Admission No: {{ $child->admission_no }}</p>
                    
                    <div class="bg-blue-50 p-4 rounded-lg mb-4">
                        <p class="text-sm text-gray-600">Class</p>
                        <p class="text-lg font-semibold text-blue-800">{{ $child->classRoom->name }}</p>
                    </div>

                    <div class="flex space-x-3 mt-4">
                        <a href="{{ route('portal.results', $child->id) }}" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-center py-2 rounded font-semibold transition">View Results</a>
                        <a href="{{ route('portal.attendance', $child->id) }}" class="flex-1 bg-green-600 hover:bg-green-700 text-white text-center py-2 rounded font-semibold transition">Attendance</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12">
                <p class="text-gray-500 text-xl">No children linked to your account.</p>
            </div>
        @endforelse
    </div>
@endsection