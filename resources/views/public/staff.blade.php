@extends('layouts.public')
@section('title', 'Our Staff')
@section('content')
    <div class="bg-brand-light py-16">
        <div class="max-w-6xl mx-auto px-6">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Our Staff</h1>
            <p class="text-lg text-gray-600">Qualified, caring teachers who know every student by name.</p>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-6 py-16">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($staff as $member)
                <div class="bg-gray-50 p-6 rounded-xl border border-gray-100">
                    <div class="w-12 h-12 bg-brand rounded-full flex items-center justify-center text-white font-bold mb-4">
                        {{ substr($member->name, 0, 1) }}
                    </div>
                    <h3 class="font-bold text-gray-900">{{ $member->name }}</h3>
                    <p class="text-sm text-gray-500 capitalize">{{ $member->role }}</p>
                </div>
            @endforeach
        </div>
    </div>
@endsection