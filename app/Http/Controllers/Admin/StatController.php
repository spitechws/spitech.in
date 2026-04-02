<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stat;
use Illuminate\Http\Request;

class StatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stats = Stat::orderBy('order')->get();
        return view('admin.stats.index', compact('stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.stats.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'value' => 'required|integer|min:0',
            'icon' => 'required|string|max:100',
            'order' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        Stat::create($validated);

        return redirect()->route('admin.stats.index')
            ->with('success', 'Stat created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $stat = Stat::findOrFail($id);
        return view('admin.stats.show', compact('stat'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $stat = Stat::findOrFail($id);
        return view('admin.stats.edit', compact('stat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $stat = Stat::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'value' => 'required|integer|min:0',
            'icon' => 'required|string|max:100',
            'order' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $stat->update($validated);

        return redirect()->route('admin.stats.index')
            ->with('success', 'Stat updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $stat = Stat::findOrFail($id);
        $stat->delete();

        return redirect()->route('admin.stats.index')
            ->with('success', 'Stat deleted successfully.');
    }
}
