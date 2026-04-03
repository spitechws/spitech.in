<?php

namespace App\Http\Controllers\Admin;

use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class SliderController extends BaseAdminController
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
        $this->middleware('permission:view-sliders')->only(['index', 'show']);
        $this->middleware('permission:create-sliders')->only(['create', 'store']);
        $this->middleware('permission:edit-sliders')->only(['edit', 'update']);
        $this->middleware('permission:delete-sliders')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sliders = Slider::orderBy('order')->get();
        return view('admin.sliders.index', compact('sliders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.sliders.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:image,video,youtube',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'video' => 'nullable|mimes:mp4,avi,mov,wmv|max:5120',
            'youtube_url' => 'nullable|url',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'cta_button_text' => 'nullable|string|max:255',
            'cta_button_link' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
            'order' => 'nullable|integer|min:0',
        ]);

        $data = $request->only(['type', 'title', 'subtitle', 'cta_button_text', 'cta_button_link', 'status', 'order']);
        $data['order'] = $data['order'] ?? 0;

        if ($request->type === 'image') {
            if (!$request->hasFile('image')) {
                return back()->withErrors(['image' => 'Image is required for image type slider.'])->withInput();
            }
            try {
                $result = $this->uploadFile($request->file('image'), 'sliders', 'images');
                if ($result['success']) {
                    $data['image'] = $result['path'];
                } else {
                    return back()->withErrors(['image' => $result['error'] ?? 'Failed to upload image'])->withInput();
                }
            } catch (\Exception $e) {
                \Log::error('Slider image upload error: ' . $e->getMessage());
                return back()->withErrors(['image' => 'Failed to upload image'])->withInput();
            }
            $data['video'] = null;
            $data['youtube_url'] = null;
        }

        if ($request->type === 'video') {
            if (!$request->hasFile('video')) {
                return back()->withErrors(['video' => 'Video is required for video type slider.'])->withInput();
            }
            try {
                $result = $this->uploadFile($request->file('video'), 'sliders', 'videos');
                if ($result['success']) {
                    $data['video'] = $result['path'];
                } else {
                    return back()->withErrors(['video' => $result['error'] ?? 'Failed to upload video'])->withInput();
                }
            } catch (\Exception $e) {
                \Log::error('Slider video upload error: ' . $e->getMessage());
                return back()->withErrors(['video' => 'Failed to upload video'])->withInput();
            }
            $data['image'] = null;
            $data['youtube_url'] = null;
        }

        if ($request->type === 'youtube') {
            if (!$request->youtube_url) {
                return back()->withErrors(['youtube_url' => 'YouTube URL is required for YouTube type slider.'])->withInput();
            }
            $data['youtube_url'] = $request->youtube_url;
            $data['image'] = null;
            $data['video'] = null;
        }

        Slider::create($data);

        return redirect()->route('admin.sliders.index')->with('success', 'Slider created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $slider = Slider::findOrFail($id);
        return view('admin.sliders.show', compact('slider'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $slider = Slider::findOrFail($id);
        return view('admin.sliders.edit', compact('slider'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $slider = Slider::findOrFail($id);

        $request->validate([
            'type' => 'required|in:image,video,youtube',
            'image' => 'required_if:type,image|image|mimes:jpeg,png,jpg,gif|max:5120',
            'video' => 'required_if:type,video|mimes:mp4,avi,mov,wmv|max:5120',
            'youtube_url' => 'required_if:type,youtube|nullable|url',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'cta_button_text' => 'nullable|string|max:255',
            'cta_button_link' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
            'order' => 'nullable|integer|min:0',
        ]);

        $data = $request->only(['type', 'title', 'subtitle', 'cta_button_text', 'cta_button_link', 'status', 'order']);
        $data['order'] = $data['order'] ?? 0;

        if ($request->type === 'image') {
            if ($request->hasFile('image')) {
                try {
                    $result = $this->uploadAndReplace($request->file('image'), $slider->image, 'sliders', 'images');
                    if ($result['success']) {
                        $data['image'] = $result['path'];
                    } else {
                        return back()->withErrors(['image' => $result['error'] ?? 'Failed to upload image'])->withInput();
                    }
                } catch (\Exception $e) {
                    \Log::error('Slider image update error: ' . $e->getMessage());
                    return back()->withErrors(['image' => 'Failed to upload image'])->withInput();
                }
            } else {
                $data['image'] = $slider->image;
            }
            $data['video'] = null;
            $data['youtube_url'] = null;
        }

        if ($request->type === 'video') {
            if ($request->hasFile('video')) {
                try {
                    $result = $this->uploadAndReplace($request->file('video'), $slider->video, 'sliders', 'videos');
                    if ($result['success']) {
                        $data['video'] = $result['path'];
                    } else {
                        return back()->withErrors(['video' => $result['error'] ?? 'Failed to upload video'])->withInput();
                    }
                } catch (\Exception $e) {
                    \Log::error('Slider video update error: ' . $e->getMessage());
                    return back()->withErrors(['video' => 'Failed to upload video'])->withInput();
                }
            } else {
                $data['video'] = $slider->video;
            }
            $data['image'] = null;
            $data['youtube_url'] = null;
        }

        if ($request->type === 'youtube') {
            $data['youtube_url'] = $request->youtube_url;
            $data['image'] = null;
            $data['video'] = null;
        }

        $slider->update($data);

        return redirect()->route('admin.sliders.index')->with('success', 'Slider updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $slider = Slider::findOrFail($id);

        // Delete files using base helper
        $this->deleteFile($slider->image);
        $this->deleteFile($slider->video);

        $slider->delete();

        return redirect()->route('admin.sliders.index')->with('success', 'Slider deleted successfully.');
    }
}
