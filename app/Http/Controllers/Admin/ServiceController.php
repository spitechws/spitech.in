<?php

namespace App\Http\Controllers\Admin;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ServiceController extends BaseAdminController
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
        $this->middleware('permission:view-services')->only(['index', 'show']);
        $this->middleware('permission:create-services')->only(['create', 'store']);
        $this->middleware('permission:edit-services')->only(['edit', 'update']);
        $this->middleware('permission:delete-services')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = Service::orderBy('order')->orderBy('name')->get();
        return view('admin.services.index', compact('services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.services.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'icon' => 'nullable|string|max:100', // Icon class (e.g., bi bi-code)
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'features' => 'nullable|string',
            'whatsapp_number' => 'nullable|string|max:20',
            'meta_keywords' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'order' => 'nullable|integer|min:0',
        ], [
            'name.required' => 'Service name is required.',
            'status.required' => 'Status is required.',
        ]);

        $data = [
            'name' => trim($request->name),
            'icon' => $request->icon ? trim($request->icon) : null,
            'short_description' => $request->short_description ? trim($request->short_description) : null,
            'description' => $request->description ? trim($request->description) : null,
            'whatsapp_number' => $request->whatsapp_number ? trim($request->whatsapp_number) : null,
            'meta_keywords' => $request->meta_keywords ? trim($request->meta_keywords) : null,
            'meta_description' => $request->meta_description ? trim($request->meta_description) : null,
            'status' => $request->status,
            'order' => (int)($request->order ?? 0),
        ];

        // Handle features (convert from textarea to array)
        if ($request->features) {
            $features = array_filter(array_map('trim', explode("\n", $request->features)));
            $data['features'] = $features;
        }

        // Generate slug if not provided
        if (empty($request->slug)) {
            $data['slug'] = Service::generateSlug($request->name);
        } else {
            $data['slug'] = \Illuminate\Support\Str::slug(trim($request->slug));
        }

        // Handle image upload using base helper
        if ($request->hasFile('image')) {
            try {
                $result = $this->uploadFile($request->file('image'), 'services');
                if ($result['success']) {
                    $data['image'] = $result['path'];
                } else {
                    return back()->withErrors(['image' => $result['error'] ?? 'Failed to upload image'])->withInput();
                }
            } catch (\Exception $e) {
                \Log::error('Service image upload error: ' . $e->getMessage());
                return back()->withErrors(['image' => 'Failed to upload image'])->withInput();
            }
        }
        
        // Handle icon
        $data['icon'] = $request->icon ? trim($request->icon) : null;

        try {
            Service::create($data);
            return redirect()->route('admin.services.index')->with('success', 'Service created successfully.');
        } catch (\Exception $e) {
            \Log::error('Service creation error: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Failed to create service. Please check the logs for details.']);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $service = Service::findOrFail($id);
        return view('admin.services.show', compact('service'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $service = Service::findOrFail($id);
        return view('admin.services.edit', compact('service'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $service = Service::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug,' . $id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'icon' => 'nullable|string|max:100',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'features' => 'nullable|string',
            'whatsapp_number' => 'nullable|string|max:20',
            'meta_keywords' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'order' => 'nullable|integer|min:0',
        ]);

        $data = [
            'name' => trim($request->name),
            'short_description' => $request->short_description ? trim($request->short_description) : null,
            'description' => $request->description ? trim($request->description) : null,
            'whatsapp_number' => $request->whatsapp_number ? trim($request->whatsapp_number) : null,
            'meta_keywords' => $request->meta_keywords ? trim($request->meta_keywords) : null,
            'meta_description' => $request->meta_description ? trim($request->meta_description) : null,
            'status' => $request->status,
            'order' => (int)($request->order ?? 0),
        ];

        // Handle features (convert from textarea to array)
        if ($request->features) {
            $features = array_filter(array_map('trim', explode("\n", $request->features)));
            $data['features'] = $features;
        } else {
            $data['features'] = null;
        }

        // Handle slug
        if (empty($request->slug)) {
            $data['slug'] = Service::generateSlug($request->name);
        } else {
            $data['slug'] = \Illuminate\Support\Str::slug(trim($request->slug));
        }

        // Handle image upload using base helper
        if ($request->hasFile('image')) {
            try {
                $result = $this->uploadAndReplace($request->file('image'), $service->image, 'services');
                if ($result['success']) {
                    $data['image'] = $result['path'];
                } else {
                    return back()->withErrors(['image' => $result['error'] ?? 'Failed to upload image'])->withInput();
                }
            } catch (\Exception $e) {
                \Log::error('Service image upload error: ' . $e->getMessage());
                return back()->withErrors(['image' => 'Failed to upload image'])->withInput();
            }
        }
        
        // Handle icon
        $data['icon'] = $request->icon ? trim($request->icon) : null;
        
        // Handle image deletion
        if ($request->has('delete_image') && $request->delete_image == '1') {
            $this->deleteFile($service->image);
            $data['image'] = null;
        }

        $service->update($data);

        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $service = Service::findOrFail($id);

        // Delete image if exists
        $this->deleteFile($service->image);

        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully.');
    }
}
