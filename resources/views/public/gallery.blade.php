@extends('layouts.public')

@section('title', 'Photo Gallery')

@section('content')
    <section class="w-full px-10 py-20 bg-white">
        <div class="border-l-4 border-green pl-5 mb-8">
            <p class="text-green text-sm font-bold tracking-[0.3em] uppercase mb-2">Campus Life</p>
            <h1 class="font-serif text-5xl font-bold text-navy leading-tight">Photo Gallery</h1>
        </div>

        <p class="text-gray-700 text-lg leading-relaxed max-w-3xl mb-10">
            A visual journey through life at {{ config('app.school.name') }} — our campus, our students, our proud moments.
        </p>

        {{-- Category pills --}}
        <div class="flex flex-wrap gap-3 mb-12">
            <button class="px-5 py-2 rounded-full text-sm font-semibold bg-navy text-white">All Photos</button>
            <button class="px-5 py-2 rounded-full text-sm font-semibold bg-gray-100 text-navy hover:bg-gray-200">Campus &amp; Facilities</button>
            <button class="px-5 py-2 rounded-full text-sm font-semibold bg-gray-100 text-navy hover:bg-gray-200">Boarding Houses</button>
            <button class="px-5 py-2 rounded-full text-sm font-semibold bg-gray-100 text-navy hover:bg-gray-200">Student Life</button>
            <button class="px-5 py-2 rounded-full text-sm font-semibold bg-gray-100 text-navy hover:bg-gray-200">Events &amp; Ceremonies</button>
            <button class="px-5 py-2 rounded-full text-sm font-semibold bg-gray-100 text-navy hover:bg-gray-200">Sports</button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @forelse($images as $image)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden group">
                    <img src="{{ asset($image->image_path) }}" alt="{{ $image->title }}" class="w-full h-64 object-cover group-hover:scale-105 transition duration-500">
                    @if($image->title)
                        <div class="p-4 text-center">
                            <h3 class="font-bold text-navy">{{ $image->title }}</h3>
                        </div>
                    @endif
                </div>
            @empty
                <div class="col-span-3 text-center py-12 text-gray-500">No photos in the gallery yet.</div>
            @endforelse
        </div>
    </section>
@endsection