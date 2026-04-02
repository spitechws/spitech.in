<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeamMemberController extends BaseAdminController
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index()
    {
        $teamMembers = TeamMember::orderBy('department')->orderBy('order')->get();
        return view('admin.team-members.index', compact('teamMembers'));
    }

    public function create()
    {
        return view('admin.team-members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'message' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            'department' => 'required|string|max:100',
            'order' => 'nullable|integer|min:0',
            'is_featured' => 'required|boolean',
            'experience_years' => 'nullable|integer|min:0',
            'projects_count' => 'nullable|integer|min:0',
            'is_active' => 'required|boolean',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('team-members', 'public');
        }

        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_active'] = $request->has('is_active');

        TeamMember::create($validated);
        return redirect()->route('admin.team-members.index')->with('success', 'Team member created successfully.');
    }

    public function edit(string $id)
    {
        $teamMember = TeamMember::findOrFail($id);
        return view('admin.team-members.edit', compact('teamMember'));
    }

    public function update(Request $request, string $id)
    {
        $teamMember = TeamMember::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'message' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            'department' => 'required|string|max:100',
            'order' => 'nullable|integer|min:0',
            'is_featured' => 'required|boolean',
            'experience_years' => 'nullable|integer|min:0',
            'projects_count' => 'nullable|integer|min:0',
            'is_active' => 'required|boolean',
        ]);

        if ($request->hasFile('photo')) {
            if ($teamMember->photo) {
                Storage::disk('public')->delete($teamMember->photo);
            }
            $validated['photo'] = $request->file('photo')->store('team-members', 'public');
        }

        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_active'] = $request->has('is_active');

        $teamMember->update($validated);
        return redirect()->route('admin.team-members.index')->with('success', 'Team member updated successfully.');
    }

    public function destroy(string $id)
    {
        $teamMember = TeamMember::findOrFail($id);
        if ($teamMember->photo) {
            Storage::disk('public')->delete($teamMember->photo);
        }
        $teamMember->delete();
        return redirect()->route('admin.team-members.index')->with('success', 'Team member deleted successfully.');
    }
}
