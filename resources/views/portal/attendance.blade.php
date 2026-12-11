@extends('layouts.portal')
@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900">Attendance Record</h1>
        <p class="text-gray-500 mt-1">Daily attendance for {{ $student->full_name }}.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-600 border-b border-gray-200">
                    <th class="py-4 px-6 font-bold uppercase tracking-wider text-sm">Date</th>
                    <th class="py-4 px-6 font-bold uppercase tracking-wider text-sm text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($attendance as $record)
                    <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                        <td class="py-4 px-6 font-semibold text-gray-800">{{ \Carbon\Carbon::parse($record->date)->format('l, F j, Y') }}</td>
                        <td class="py-4 px-6 text-center">
                            @if($record->status == 'present')
                                <span class="bg-green-100 text-green-800 font-bold px-3 py-1 rounded-md text-sm">Present</span>
                            @elseif($record->status == 'absent')
                                <span class="bg-red-100 text-red-800 font-bold px-3 py-1 rounded-md text-sm">Absent</span>
                            @else
                                <span class="bg-yellow-100 text-yellow-800 font-bold px-3 py-1 rounded-md text-sm">{{ ucfirst($record->status) }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="py-12 text-center text-gray-400">No attendance records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection