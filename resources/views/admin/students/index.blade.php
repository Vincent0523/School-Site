@extends('layouts.admin')

@section('title', 'Manage Students')

@section('content')
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 border-b flex justify-between items-center bg-gray-50">
            <h2 class="text-xl font-bold text-gray-800">All Students</h2>
            <a href="{{ route('admin.students.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded font-semibold transition shadow-sm">
                + Add Student
            </a>
        </div>
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white text-gray-600 border-b">
                    <th class="py-3 px-6 font-semibold">Admission No</th>
                    <th class="py-3 px-6 font-semibold">Name</th>
                    <th class="py-3 px-6 font-semibold">Class</th>
                    <th class="py-3 px-6 font-semibold">Login Email</th>
                    <th class="py-3 px-6 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 px-6 text-gray-600">{{ $student->admission_no }}</td>
                        <td class="py-3 px-6 font-semibold text-gray-800">{{ $student->full_name }}</td>
                        <td class="py-3 px-6 text-gray-600">{{ $student->classRoom->name }}</td>
                        <td class="py-3 px-6 text-gray-600">{{ $student->parent->email ?? 'No Account' }}</td>
                        <td class="py-3 px-6 text-right">
                            <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this student? This will also delete their login account.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 font-semibold transition">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-gray-500">No students found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection