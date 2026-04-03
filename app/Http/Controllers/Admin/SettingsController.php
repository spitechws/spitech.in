<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Helpers\SiteSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
        $this->middleware('permission:view-settings')->only(['index']);
        $this->middleware('permission:manage-settings')->only(['update']);
    }

    public function index()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->except(['_token', '_method']);
        
        foreach ($data as $key => $value) {
            if ($key === 'logo' || $key === 'favicon') {
                if ($request->hasFile($key)) {
                    $oldFile = Setting::get($key);
                    if ($oldFile && Storage::disk('public')->exists($oldFile)) {
                        Storage::disk('public')->delete($oldFile);
                    }
                    $file = $request->file($key);
                    $fileName = 'admin/' . $key . '/' . time() . '_' . $file->getClientOriginalName();
                    $file->storeAs('public', $fileName);
                    Setting::set($key, $fileName);
                }
            } else {
                Setting::set($key, $value ?? '');
            }
        }

        // Clear settings cache
        SiteSettings::clearCache();

        return redirect()->route('admin.settings.index')->with('success', 'Settings updated successfully.');
    }
}
