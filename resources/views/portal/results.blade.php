@extends('layouts.portal')
@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900">Full Academic Results</h1>
        <p class="text-gray-500 mt-1">All published results for {{ $student->full_name }}.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-brand-light text-brand-dark border-b border-brand/20">
                    <th class="py-4 px-6 font-bold uppercase tracking-wider text-sm">Subject</th>
                    <th class="py-4 px-6 font-bold uppercase tracking-wider text-sm text-center">Class (30%)</th>
                    <th class="py-4 px-6 font-bold uppercase tracking-wider text-sm text-center">Exam (70%)</th>
                    <th class="py-4 px-6 font-bold uppercase tracking-wider text-sm text-center">Total</th>
                    <th class="py-4 px-6 font-bold uppercase tracking-wider text-sm text-center">Grade</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($results as $result)
                    <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                        <td class="py-4 px-6 font-semibold text-gray-800">{{ $result->subject->name }}</td>
                        <td class="py-4 px-6 text-center text-gray-600">{{ $result->class_score }}</td>
                        <td class="py-4 px-6 text-center text-gray-600">{{ $result->exam_score }}</td>
                        <td class="py-4 px-6 text-center font-bold text-gray-900 text-lg">{{ $result->total_score }}</td>
                        <td class="py-4 px-6 text-center">
                            <span class="bg-brand text-white font-bold px-3 py-1 rounded-md text-sm shadow-sm">{{ $result->grade }}</span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-12 text-center text-gray-400">No published results found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection