@extends('layouts.portal')

@section('page_title', $student->first_name . "'s dashboard")

@section('content')
    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 flex justify-between items-center mb-8">
        <div class="flex items-center space-x-3">
            <span class="text-2xl">🎓</span>
            <p class="text-yellow-800 font-medium">
                <strong>Term 2 results are now available</strong> · You were notified by SMS
            </p>
        </div>
        <a href="{{ route('portal.results') }}" class="bg-brand hover:bg-brand-dark text-white font-semibold px-6 py-2 rounded-lg transition">
            View results
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <p class="text-gray-500 text-sm font-medium mb-2">Class position</p>
            <p class="text-4xl font-extrabold text-gray-900 mb-4">{{ $position }} <span class="text-2xl text-gray-400 font-normal">/ {{ $totalStudents }}</span></p>
            <span class="bg-green-100 text-green-700 text-xs font-bold px-3 py-1 rounded-full">Up 3 places</span>
        </div>
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <p class="text-gray-500 text-sm font-medium mb-2">Average score</p>
            <p class="text-4xl font-extrabold text-gray-900 mb-4">{{ $averageScore }}%</p>
            <span class="bg-green-100 text-green-700 text-xs font-bold px-3 py-1 rounded-full">+3.1 vs Term 1</span>
        </div>
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <p class="text-gray-500 text-sm font-medium mb-2">Attendance</p>
            <p class="text-4xl font-extrabold text-gray-900 mb-4">{{ $attendanceRate }}%</p>
            <span class="bg-blue-100 text-blue-700 text-xs font-bold px-3 py-1 rounded-full">{{ $absentDays }} days absent</span>
        </div>
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <p class="text-gray-500 text-sm font-medium mb-2">Fees balance</p>
            <p class="text-4xl font-extrabold text-gray-900 mb-4">GH₵ 150</p>
            <span class="bg-orange-100 text-orange-700 text-xs font-bold px-3 py-1 rounded-full">Due 20 Jan</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Subject performance · Term 2</h2>
            <div class="space-y-6">
                @forelse($results as $result)
                    <div class="flex items-center">
                        <div class="w-40 text-gray-600 font-medium">{{ $result->subject->name }}</div>
                        <div class="flex-1 mx-4">
                            <div class="w-full bg-gray-100 rounded-full h-3">
                                <div class="h-3 rounded-full {{ $result->total_score >= 75 ? 'bg-green-500' : ($result->total_score >= 65 ? 'bg-yellow-400' : 'bg-red-500') }}" style="width: {{ $result->total_score }}%"></div>
                            </div>
                        </div>
                        <div class="w-10 text-right font-bold text-gray-800">{{ $result->total_score }}</div>
                    </div>
                @empty
                    <p class="text-gray-400">No results published yet.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-900">Announcements</h2>
                <span class="bg-red-100 text-red-600 text-xs font-bold px-2 py-1 rounded-md">New</span>
            </div>
            <div class="space-y-6">
                @forelse($announcements as $announcement)
                    <div class="flex items-start space-x-4">
                        <div class="w-10 h-10 bg-brand-light rounded-lg flex flex-shrink-0 items-center justify-center text-brand">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-gray-900">{{ $announcement->title }}</h3>
                            <p class="text-xs text-gray-500 mt-1">{{ $announcement->published_at ? $announcement->published_at->format('D, M j · g:i A') : 'Recently' }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">No new announcements.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection