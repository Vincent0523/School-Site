@extends('layouts.admin')
@section('title', 'Manage Announcements')
@section('content')
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 border-b flex justify-between items-center bg-gray-50">
            <h2 class="text-xl font-bold text-gray-800">All Announcements</h2>
            <a href="{{ route('admin.announcements.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded font-semibold transition shadow-sm">+ New Announcement</a>
        </div>
        <div class="divide-y divide-gray-200">
            @forelse($announcements as $announcement)
                <div class="p-6 flex justify-between items-start">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">{{ $announcement->title }}</h3>
                        <p class="text-sm text-gray-500 mb-2">Audience: <span class="capitalize text-green-600">{{ $announcement->audience }}</span></p>
                        <p class="text-gray-600">{{ $announcement->body }}</p>
                    </div>
                    <div class="ml-4">
                        <form action="{{ route('admin.announcements.destroy', $announcement->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this announcement?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 font-semibold transition">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-gray-500">No announcements found.</div>
            @endforelse
        </div>
    </div>
@endsection