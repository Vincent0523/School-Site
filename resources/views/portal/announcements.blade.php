@extends('layouts.portal')
@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900">School Announcements</h1>
        <p class="text-gray-500 mt-1">Stay updated with the latest news.</p>
    </div>

    <div class="space-y-4">
        @forelse ($announcements as $announcement)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 border-l-4 border-brand">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="text-xl font-bold text-gray-900">{{ $announcement->title }}</h3>
                    <span class="bg-gray-100 text-gray-600 text-xs font-semibold px-3 py-1 rounded-full">
                        {{ $announcement->published_at ? $announcement->published_at->format('M j, Y') : 'Recent' }}
                    </span>
                </div>
                <p class="text-gray-600 leading-relaxed">{{ $announcement->body }}</p>
            </div>
        @empty
            <div class="bg-white p-12 rounded-xl shadow-sm border border-gray-100 text-center text-gray-400">
                No announcements at this time.
            </div>
        @endforelse
    </div>
@endsection