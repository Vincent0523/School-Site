@extends('layouts.public')

@section('title', 'School News')

@section('content')
    <div class="bg-brand-light py-16">
        <div class="max-w-6xl mx-auto px-6">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">School News & Announcements</h1>
            <p class="text-lg text-gray-600">Stay up to date with the latest happenings at Unity JHS.</p>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-6 py-16 space-y-8">
        @forelse($announcements as $news)
            <div class="bg-white rounded-xl shadow-md border border-gray-100 p-8">
                <div class="flex justify-between items-start mb-4">
                    <h2 class="text-2xl font-bold text-gray-900">{{ $news->title }}</h2>
                    <span class="bg-brand-light text-brand text-sm font-semibold px-3 py-1 rounded-full">
                        {{ $news->published_at ? $news->published_at->format('M j, Y') : 'Recent' }}
                    </span>
                </div>
                <p class="text-gray-600 leading-relaxed">{{ $news->body }}</p>
            </div>
        @empty
            <div class="text-center py-12 bg-gray-50 rounded-xl">
                <p class="text-gray-500 text-lg">No news or announcements available at this time.</p>
            </div>
        @endforelse
    </div>
@endsection