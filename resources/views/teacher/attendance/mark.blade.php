@extends('layouts.teacher')

@section('title', 'Attendance for ' . $class->name)

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">{{ $class->name }} - Attendance</h2>
            <p class="text-gray-500">Date: {{ \Carbon\Carbon::parse($today)->format('F j, Y') }}</p>
        </div>
        <a href="{{ route('teacher.attendance.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded font-semibold transition">
            &larr; Back to Classes
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('teacher.attendance.save', $class->id) }}" class="bg-white rounded-lg shadow-md overflow-hidden">
        @csrf
        <input type="hidden" name="date" value="{{ $today }}">

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-100 text-gray-700 border-b">
                    <th class="py-3 px-6">Student Name</th>
                    <th class="py-3 px-6 text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 px-6 font-semibold text-gray-800">{{ $student->full_name }}</td>
                        <td class="py-3 px-6 text-center">
                            <!-- We check if attendance exists for this student, otherwise default to present -->
                            @php
                                $currentStatus = $existingAttendance->has($student->id) ? $existingAttendance[$student->id]->status : 'present';
                            @endphp

                            <div class="flex justify-center space-x-4">
                                <label class="inline-flex items-center">
                                    <input type="radio" name="status[{{ $student->id }}]" value="present" class="form-radio text-green-600" {{ $currentStatus == 'present' ? 'checked' : '' }}>
                                    <span class="ml-2 text-gray-700">Present</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" name="status[{{ $student->id }}]" value="absent" class="form-radio text-red-600" {{ $currentStatus == 'absent' ? 'checked' : '' }}>
                                    <span class="ml-2 text-gray-700">Absent</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" name="status[{{ $student->id }}]" value="late" class="form-radio text-yellow-600" {{ $currentStatus == 'late' ? 'checked' : '' }}>
                                    <span class="ml-2 text-gray-700">Late</span>
                                </label>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="py-8 text-center text-gray-500">No students in this class.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if(count($students) > 0)
            <div class="p-6 bg-gray-50 border-t flex justify-end">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded font-semibold transition">
                    Save Attendance
                </button>
            </div>
        @endif
    </form>
@endsection