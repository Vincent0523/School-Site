@extends('layouts.public')

@section('title', 'Gallery')

@section('content')
    <div class="bg-brand-light py-16">
        <div class="max-w-6xl mx-auto px-6">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">School Gallery</h1>
            <p class="text-lg text-gray-600">Take a look at life at Unity JHS.</p>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-6 py-16">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @forelse($images as $image)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden group">
                    <img src="{{ asset($image->image_path) }}" alt="{{ $image->title }}" class="w-full h-64 object-cover group-hover:scale-105 transition duration-500">
                    @if($image->title)
                        <div class="p-4 text-center">
                            <h3 class="font-bold text-gray-800">{{ $image->title }}</h3>
                        </div>
                    @endif
                </div>
            @empty
                <div class="col-span-3 text-center py-12 text-gray-500">
                    No photos available in the gallery yet.
                </div>
            @endforelse
        </div>
    </div>
@endsection