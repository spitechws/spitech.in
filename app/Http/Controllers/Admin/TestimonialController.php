<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestimonialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $testimonials = Testimonial::orderBy('order')->get();
        return view('admin.testimonial.index', compact('testimonials'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.testimonial.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:video,text',
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'description' => 'required|string',
            'video_url' => 'nullable|url',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'use_default_thumbnail' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'rating' => 'nullable|integer|min:1|max:5',
            'is_active' => 'nullable|boolean',
            'order' => 'nullable|integer|min:0',
        ]);

        // Extract YouTube video ID if video URL provided
        if ($request->has('video_url') && $request->video_url) {
            $validated['video_id'] = Testimonial::extractYouTubeId($request->video_url);
        }

        // Handle thumbnail upload for video testimonials
        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('testimonials/thumbnails', 'public');
            $validated['use_default_thumbnail'] = false;
        }

        // Handle image upload for text testimonials
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('testimonials/images', 'public');
        }

        $validated['is_active'] = $request->has('is_active');
        $validated['use_default_thumbnail'] = $request->has('use_default_thumbnail');
        $validated['order'] = $request->order ?? 0;

        Testimonial::create($validated);

        return redirect()->route('admin.testimonial.index')
            ->with('success', 'Testimonial created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $testimonial = Testimonial::findOrFail($id);
        return view('admin.testimonial.edit', compact('testimonial'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $testimonial = Testimonial::findOrFail($id);
        
        $validated = $request->validate([
            'type' => 'required|in:video,text',
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'description' => 'required|string',
            'video_url' => 'nullable|url',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'use_default_thumbnail' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'rating' => 'nullable|integer|min:1|max:5',
            'is_active' => 'nullable|boolean',
            'order' => 'nullable|integer|min:0',
        ]);

        // Extract YouTube video ID if video URL provided
        if ($request->has('video_url') && $request->video_url) {
            $validated['video_id'] = Testimonial::extractYouTubeId($request->video_url);
        }

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail')) {
            // Delete old thumbnail if exists
            if ($testimonial->thumbnail && Storage::disk('public')->exists($testimonial->thumbnail)) {
                Storage::disk('public')->delete($testimonial->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('testimonials/thumbnails', 'public');
            $validated['use_default_thumbnail'] = false;
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($testimonial->image && Storage::disk('public')->exists($testimonial->image)) {
                Storage::disk('public')->delete($testimonial->image);
            }
            $validated['image'] = $request->file('image')->store('testimonials/images', 'public');
        }

        $validated['is_active'] = $request->has('is_active');
        $validated['use_default_thumbnail'] = $request->has('use_default_thumbnail');
        $validated['order'] = $request->order ?? 0;

        $testimonial->update($validated);

        return redirect()->route('admin.testimonial.index')
            ->with('success', 'Testimonial updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $testimonial = Testimonial::findOrFail($id);
        
        // Delete associated files
        if ($testimonial->thumbnail && Storage::disk('public')->exists($testimonial->thumbnail)) {
            Storage::disk('public')->delete($testimonial->thumbnail);
        }
        if ($testimonial->image && Storage::disk('public')->exists($testimonial->image)) {
            Storage::disk('public')->delete($testimonial->image);
        }
        
        $testimonial->delete();

        return redirect()->route('admin.testimonial.index')
            ->with('success', 'Testimonial deleted successfully.');
    }
}
