@extends('layouts.admin')
@section('title', 'New Announcement')
@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.announcements.index') }}" class="text-green-600 hover:underline">&larr; Back to Announcements</a>
        <h2 class="text-2xl font-bold text-gray-800 mt-2">Create Announcement</h2>
    </div>
    <div class="bg-white rounded-lg shadow-md p-6 max-w-3xl">
        <form method="POST" action="{{ route('admin.announcements.store') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Title</label>
                <input type="text" name="title" class="w-full border rounded px-3 py-2" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Audience</label>
                <select name="audience" class="w-full border rounded px-3 py-2" required>
                    <option value="all">Everyone</option>
                    <option value="parents">Parents Only</option>
                    <option value="teachers">Teachers Only</option>
                    <option value="public">Public (Website)</option>
                </select>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Message</label>
                <textarea name="body" rows="5" class="w-full border rounded px-3 py-2" required></textarea>
            </div>
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded font-semibold transition">Publish Announcement</button>
        </form>
    </div>
@endsection