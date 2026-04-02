<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Industry;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class IndustryController extends BaseAdminController
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $industries = Industry::orderBy('order')->get();
        return view('admin.industries.index', compact('industries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.industries.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:industries,slug',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'solutions' => 'nullable|array',
            'icon_class' => 'nullable|string|max:100',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'required|boolean',
        ]);

        $data = $validated;
        
        // Generate slug if not provided
        if (empty($request->slug)) {
            $data['slug'] = Str::slug($request->name);
        }
        
        // Convert solutions array to JSON
        if (!empty($request->solutions)) {
            $data['solutions'] = array_filter(array_map('trim', $request->solutions));
        }

        Industry::create($data);
        return redirect()->route('admin.industries.index')->with('success', 'Industry created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $industry = Industry::findOrFail($id);
        return view('admin.industries.show', compact('industry'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $industry = Industry::findOrFail($id);
        return view('admin.industries.edit', compact('industry'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $industry = Industry::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:industries,slug,' . $id,
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'solutions' => 'nullable|array',
            'icon_class' => 'nullable|string|max:100',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'required|boolean',
        ]);

        $data = $validated;
        
        // Generate slug if not provided
        if (empty($request->slug)) {
            $data['slug'] = Str::slug($request->name);
        }
        
        // Convert solutions array to JSON
        if (!empty($request->solutions)) {
            $data['solutions'] = array_filter(array_map('trim', $request->solutions));
        }

        $industry->update($data);
        return redirect()->route('admin.industries.index')->with('success', 'Industry updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $industry = Industry::findOrFail($id);
        $industry->delete();
        return redirect()->route('admin.industries.index')->with('success', 'Industry deleted successfully.');
    }
}
