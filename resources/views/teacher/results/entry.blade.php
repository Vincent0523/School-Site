@extends('layouts.teacher')

@section('title', 'Enter Results - ' . $class->name)

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">{{ $class->name }} - Enter Results</h2>
        </div>
        <a href="{{ route('teacher.dashboard') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded font-semibold transition">
            &larr; Back to Classes
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('teacher.results.save', $class->id) }}" class="bg-white rounded-lg shadow-md p-6">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Subject</label>
                <select name="subject_id" class="w-full border rounded px-3 py-2" required>
                    <option value="">-- Select Subject --</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Term</label>
                <select name="term" class="w-full border rounded px-3 py-2" required>
                    <option value="Term 1">Term 1</option>
                    <option value="Term 2">Term 2</option>
                    <option value="Term 3">Term 3</option>
                </select>
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Academic Year</label>
                <input type="number" name="academic_year" value="{{ date('Y') }}" class="w-full border rounded px-3 py-2" required>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-gray-700">
                        <th class="py-3 px-4 border-b">Student Name</th>
                        <th class="py-3 px-4 border-b text-center">Class Score (30%)</th>
                        <th class="py-3 px-4 border-b text-center">Exam Score (70%)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-3 px-4 font-semibold text-gray-800">{{ $student->full_name }}</td>
                            <td class="py-3 px-4 text-center">
                                <input type="number" name="scores[{{ $student->id }}][class_score]" min="0" max="30" step="0.5" class="w-20 border rounded px-2 py-1 text-center" required>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <input type="number" name="scores[{{ $student->id }}][exam_score]" min="0" max="70" step="0.5" class="w-20 border rounded px-2 py-1 text-center" required>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-8 text-center text-gray-500">No students in this class.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(count($students) > 0)
            <div class="mt-6 flex justify-end">
                <button type="submit" class="bg-gray-900 hover:bg-black text-white px-6 py-2 rounded font-semibold transition">
                    Save Results
                </button>
            </div>
        @endif
    </form>
@endsection