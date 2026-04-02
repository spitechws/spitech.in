<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tool;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ToolController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
        $this->middleware('permission:view-tools')->only(['index']);
        $this->middleware('permission:manage-tools')->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tools = Tool::orderBy('order')->get();
        return view('admin.tools.index', compact('tools'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.tools.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:tools',
            'description' => 'nullable|string',
            'icon_class' => 'nullable|string|max:100',
            'logo' => 'nullable|image|max:2048',
            'category' => 'nullable|string|max:100',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Tool::generateSlug($validated['name']);
        }

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $fileName = 'tools/' . time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public', $fileName);
            $validated['logo'] = $fileName;
        }

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        Tool::create($validated);

        return redirect()->route('admin.tools.index')
            ->with('success', 'Tool created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tool $tool)
    {
        return view('admin.tools.show', compact('tool'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tool $tool)
    {
        return view('admin.tools.edit', compact('tool'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tool $tool)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:tools,slug,' . $tool->id,
            'description' => 'nullable|string',
            'icon_class' => 'nullable|string|max:100',
            'logo' => 'nullable|image|max:2048',
            'category' => 'nullable|string|max:100',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        // Generate slug if not provided and changed
        if (empty($validated['slug']) || $validated['slug'] !== $tool->slug) {
            $validated['slug'] = Tool::generateSlug($validated['name']);
        }

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo
            if ($tool->logo && Storage::disk('public')->exists($tool->logo)) {
                Storage::disk('public')->delete($tool->logo);
            }
            
            $file = $request->file('logo');
            $fileName = 'tools/' . time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public', $fileName);
            $validated['logo'] = $fileName;
        }

        $validated['is_active'] = $request->has('is_active');

        $tool->update($validated);

        return redirect()->route('admin.tools.index')
            ->with('success', 'Tool updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tool $tool)
    {
        // Delete logo if exists
        if ($tool->logo && Storage::disk('public')->exists($tool->logo)) {
            Storage::disk('public')->delete($tool->logo);
        }

        $tool->delete();

        return redirect()->route('admin.tools.index')
            ->with('success', 'Tool deleted successfully.');
    }
}
