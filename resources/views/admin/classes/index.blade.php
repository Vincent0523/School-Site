@extends('layouts.admin')

@section('title', 'Manage Classes')

@section('content')
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 border-b flex justify-between items-center bg-gray-50">
            <h2 class="text-xl font-bold text-gray-800">All Classes</h2>
            <a href="{{ route('admin.classes.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded font-semibold transition shadow-sm">
                + Add Class
            </a>
        </div>
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white text-gray-600 border-b">
                    <th class="py-3 px-6 font-semibold">Class Name</th>
                    <th class="py-3 px-6 font-semibold">Level</th>
                    <th class="py-3 px-6 font-semibold">Class Teacher</th>
                    <th class="py-3 px-6 font-semibold text-center">Students</th>
                    <th class="py-3 px-6 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($classes as $class)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 px-6 font-semibold text-gray-800">{{ $class->name }}</td>
                        <td class="py-3 px-6 text-gray-600">{{ $class->level }}</td>
                        <td class="py-3 px-6 text-gray-600">{{ $class->teacher->name ?? 'Not Assigned' }}</td>
                        <td class="py-3 px-6 text-center text-gray-600">{{ $class->students_count }}</td>
                        <td class="py-3 px-6 text-right">
                            <form action="{{ route('admin.classes.destroy', $class->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this class? Students in this class will also be deleted.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 font-semibold transition">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-gray-500">No classes found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection