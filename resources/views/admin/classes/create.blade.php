@extends('layouts.admin')

@section('title', 'Add New Class')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.classes.index') }}" class="text-green-600 hover:underline">&larr; Back to Classes</a>
        <h2 class="text-2xl font-bold text-gray-800 mt-2">Create Class</h2>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.classes.store') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Class Name</label>
                <input type="text" name="name" class="w-full border rounded px-3 py-2" placeholder="e.g. JHS 2B" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Level</label>
                <input type="text" name="level" class="w-full border rounded px-3 py-2" placeholder="e.g. JHS2" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Assign Class Teacher (Optional)</label>
                <select name="teacher_id" class="w-full border rounded px-3 py-2">
                    <option value="">-- Select Teacher --</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded font-semibold transition">Save Class</button>
        </form>
    </div>
@endsection