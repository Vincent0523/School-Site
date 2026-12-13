@extends('layouts.admin')

@section('title', 'Manage Gallery')

@section('content')
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Upload Form -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Upload New Photo</h2>
                <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Image Title (Optional)</label>
                        <input type="text" name="title" class="w-full border rounded px-3 py-2" placeholder="e.g. Sports Day">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Select Image</label>
                        <input type="file" name="image" class="w-full border rounded px-3 py-2" required accept="image/*">
                        @error('image') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition">
                        Upload Image
                    </button>
                </form>
            </div>
        </div>

        <!-- Image Gallery -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Gallery Images</h2>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @forelse($images as $image)
                        <div class="relative group rounded-lg overflow-hidden border">
                            <img src="{{ asset($image->image_path) }}?v={{ time() }}" alt="{{ $image->title }}" class="w-full h-32 object-cover">
                            
                            <!-- Delete Button Overlay -->
                            <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                                <form action="{{ route('admin.gallery.destroy', $image->id) }}" method="POST" onsubmit="return confirm('Delete this image?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm font-bold">Delete</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-3 text-center py-8 text-gray-500">No images uploaded yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection