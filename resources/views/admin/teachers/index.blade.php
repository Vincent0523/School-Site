@extends('layouts.admin')

@section('title', 'Manage Teachers')

@section('content')
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 border-b flex justify-between items-center bg-gray-50">
            <h2 class="text-xl font-bold text-gray-800">All Teachers</h2>
            <a href="{{ route('admin.teachers.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded font-semibold transition shadow-sm">
                + Add Teacher
            </a>
        </div>
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white text-gray-600 border-b">
                    <th class="py-3 px-6 font-semibold">Name</th>
                    <th class="py-3 px-6 font-semibold">Email</th>
                    <th class="py-3 px-6 font-semibold">Phone</th>
                </tr>
            </thead>
            <tbody>
                @forelse($teachers as $teacher)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 px-6 font-semibold text-gray-800">{{ $teacher->name }}</td>
                        <td class="py-3 px-6 text-gray-600">{{ $teacher->email }}</td>
                        <td class="py-3 px-6 text-gray-600">{{ $teacher->phone ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="py-8 text-center text-gray-500">No teachers found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection