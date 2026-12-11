@extends('layouts.admin')

@section('title', 'Manage Classes')

@section('content')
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
                </tr>
            </thead>
            <tbody>
                @forelse($classes as $class)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 px-6 font-semibold text-gray-800">{{ $class->name }}</td>
                        <td class="py-3 px-6 text-gray-600">{{ $class->level }}</td>
                        <td class="py-3 px-6 text-gray-600">{{ $class->teacher->name ?? 'Not Assigned' }}</td>
                        <td class="py-3 px-6 text-center text-gray-600">{{ $class->students_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-8 text-center text-gray-500">No classes found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection