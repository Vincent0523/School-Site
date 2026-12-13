<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class GalleryController extends Controller
{
    public function index()
    {
        $images = Gallery::latest()->get();
        return view('admin.gallery.index', compact('images'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
            'title' => 'nullable|string|max:255'
        ]);

        if ($request->hasFile('image')) {
            $destinationPath = public_path('gallery');
            
            // Auto-create folder if it doesn't exist
            if (!File::isDirectory($destinationPath)) {
                File::makeDirectory($destinationPath, 0777, true, true);
            }

            $image = $request->file('image');
            $name = time() . '.' . $image->getClientOriginalExtension();
            
            // Move the image
            $image->move($destinationPath, $name);

            Gallery::create([
                'title' => $request->title,
                'image_path' => 'gallery/' . $name,
            ]);
        }

        return back()->with('success', 'Image uploaded successfully.');
    }

    public function destroy(Gallery $gallery)
    {
        $filePath = public_path($gallery->image_path);
        if (File::exists($filePath)) {
            File::delete($filePath);
        }

        $gallery->delete();

        return back()->with('success', 'Image deleted successfully.');
    }
}