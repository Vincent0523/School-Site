@extends('layouts.admin')

@section('title', 'Overview')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Stat Card 1 -->
        <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-green-500">
            <h3 class="text-gray-500 text-sm font-medium">Total Students</h3>
            <p class="text-3xl font-bold text-gray-800">2</p>
        </div>
        
        <!-- Stat Card 2 -->
        <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-blue-500">
            <h3 class="text-gray-500 text-sm font-medium">Total Teachers</h3>
            <p class="text-3xl font-bold text-gray-800">2</p>
        </div>
        
        <!-- Stat Card 3 -->
        <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-purple-500">
            <h3 class="text-gray-500 text-sm font-medium">Active Classes</h3>
            <p class="text-3xl font-bold text-gray-800">3</p>
        </div>
    </div>
@endsection