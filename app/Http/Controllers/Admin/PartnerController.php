<?php

namespace App\Http\Controllers\Admin;

use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class PartnerController extends BaseAdminController
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
        $this->middleware('permission:view-partners')->only(['index', 'show']);
        $this->middleware('permission:create-partners')->only(['create', 'store']);
        $this->middleware('permission:edit-partners')->only(['edit', 'update']);
        $this->middleware('permission:delete-partners')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $partners = Partner::orderBy('order')->orderBy('name')->get();
        return view('admin.partners.index', compact('partners'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.partners.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:1000',
            'portal_url' => 'nullable|url|max:255',
            'status' => 'required|in:active,inactive',
            'order' => 'nullable|integer|min:0',
        ], [
            'name.required' => 'Partner name is required.',
            'status.required' => 'Status is required.',
        ]);

        $data = [
            'name' => trim($request->name),
            'short_description' => $request->short_description ? trim($request->short_description) : null,
            'description' => $request->description ? trim($request->description) : null,
            'portal_url' => $request->portal_url ? trim($request->portal_url) : null,
            'status' => $request->status,
            'order' => (int)($request->order ?? 0),
        ];

        // Handle logo upload using base helper
        if ($request->hasFile('logo')) {
            try {
                $result = $this->uploadFile($request->file('logo'), 'partners');
                if ($result['success']) {
                    $data['logo'] = $result['path'];
                } else {
                    return back()->withErrors(['logo' => $result['error'] ?? 'Failed to upload logo'])->withInput();
                }
            } catch (\Exception $e) {
                \Log::error('Partner logo upload error: ' . $e->getMessage());
                return back()->withErrors(['logo' => 'Failed to upload logo'])->withInput();
            }
        }

        try {
            Partner::create($data);
            return redirect()->route('admin.partners.index')->with('success', 'Partner created successfully.');
        } catch (\Exception $e) {
            Log::error('Partner creation error: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Failed to create partner. Please check the logs for details.']);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $partner = Partner::findOrFail($id);
        return view('admin.partners.show', compact('partner'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $partner = Partner::findOrFail($id);
        return view('admin.partners.edit', compact('partner'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $partner = Partner::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:1000',
            'portal_url' => 'nullable|url|max:255',
            'status' => 'required|in:active,inactive',
            'order' => 'nullable|integer|min:0',
        ]);

        $data = [
            'name' => trim($request->name),
            'short_description' => $request->short_description ? trim($request->short_description) : null,
            'description' => $request->description ? trim($request->description) : null,
            'portal_url' => $request->portal_url ? trim($request->portal_url) : null,
            'status' => $request->status,
            'order' => (int)($request->order ?? 0),
        ];

        // Handle logo upload using base helper
        if ($request->hasFile('logo')) {
            try {
                $result = $this->uploadAndReplace($request->file('logo'), $partner->logo, 'partners');
                if ($result['success']) {
                    $data['logo'] = $result['path'];
                } else {
                    return back()->withErrors(['logo' => $result['error'] ?? 'Failed to upload logo'])->withInput();
                }
            } catch (\Exception $e) {
                \Log::error('Partner logo update error: ' . $e->getMessage());
                return back()->withErrors(['logo' => 'Failed to upload logo'])->withInput();
            }
        }
        
        // Handle logo deletion
        if ($request->has('delete_logo') && $request->delete_logo == '1') {
            $this->deleteFile($partner->logo);
            $data['logo'] = null;
        }

        $partner->update($data);

        return redirect()->route('admin.partners.index')->with('success', 'Partner updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $partner = Partner::findOrFail($id);

        // Delete logo if exists using base helper
        $this->deleteFile($partner->logo);

        $partner->delete();

        return redirect()->route('admin.partners.index')->with('success', 'Partner deleted successfully.');
    }
}
