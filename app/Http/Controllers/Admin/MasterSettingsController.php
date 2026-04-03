<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MasterSettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
        $this->middleware('permission:manage-settings')->only(['index', 'update']);
    }

    public function index()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('admin.master-settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'admin_login_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'admin_login_bg' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'admin_panel_title' => 'nullable|string|max:255',
        ]);

        // Handle Admin Login Logo
        if ($request->hasFile('admin_login_logo')) {
            $oldFile = Setting::get('admin_login_logo');
            if ($oldFile && Storage::disk('public')->exists($oldFile)) {
                Storage::disk('public')->delete($oldFile);
            }
            $file = $request->file('admin_login_logo');
            $fileName = 'admin/master/login_logo_' . time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public', $fileName);
            Setting::set('admin_login_logo', $fileName);
        }

        // Handle Admin Login Background
        if ($request->hasFile('admin_login_bg')) {
            $oldFile = Setting::get('admin_login_bg');
            if ($oldFile && Storage::disk('public')->exists($oldFile)) {
                Storage::disk('public')->delete($oldFile);
            }
            $file = $request->file('admin_login_bg');
            $fileName = 'admin/master/login_bg_' . time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public', $fileName);
            Setting::set('admin_login_bg', $fileName);
        }

        // Handle Admin Panel Title
        if ($request->filled('admin_panel_title')) {
            Setting::set('admin_panel_title', $request->admin_panel_title);
        }

        return redirect()->route('admin.master-settings.index')->with('success', 'Master settings updated successfully.');
    }
}
