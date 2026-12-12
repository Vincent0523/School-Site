@extends('layouts.admin')

@section('title', 'Admission Applications')

@section('content')
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 border-b flex justify-between items-center bg-gray-50">
            <h2 class="text-xl font-bold text-gray-800">Pending Applications</h2>
        </div>
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white text-gray-600 border-b">
                    <th class="py-3 px-6 font-semibold">Parent's Name</th>
                    <th class="py-3 px-6 font-semibold">Child's Name</th>
                    <th class="py-3 px-6 font-semibold">Date of Birth</th>
                    <th class="py-3 px-6 font-semibold">Parent Phone</th>
                    <th class="py-3 px-6 font-semibold">Class</th>
                    <th class="py-3 px-6 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($admissions as $admission)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 px-6 font-semibold text-gray-800">{{ $admission->parent_name }}</td>
                        <td class="py-3 px-6 text-gray-600">{{ $admission->child_name }}</td>
                        <td class="py-3 px-6 text-gray-600">{{ \Carbon\Carbon::parse($admission->date_of_birth)->format('M j, Y') }}</td>
                        <td class="py-3 px-6 text-gray-600">{{ $admission->parent_phone }}</td>
                        <td class="py-3 px-6 text-gray-600">{{ $admission->class_applying }}</td>
                        <td class="py-3 px-6 text-right">
                            <form action="{{ route('admin.admissions.destroy', $admission->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete this application?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 font-semibold transition">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-8 text-center text-gray-500">No admission applications yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection