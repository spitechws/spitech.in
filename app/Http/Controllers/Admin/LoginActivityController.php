<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminLoginLog;
use Illuminate\Http\Request;

class LoginActivityController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
        $this->middleware('permission:view-dashboard')->only(['index']);
    }

    /**
     * Show login activity page.
     */
    public function index(Request $request)
    {
        $query = AdminLoginLog::with('user');

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Device filter
        if ($request->filled('device')) {
            $query->where('device', $request->device);
        }

        // Date range filter
        if ($request->filled('from_date')) {
            $query->whereDate('login_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('login_at', '<=', $request->to_date);
        }

        // Status filter (active/inactive sessions)
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->whereNull('logout_at');
            } else if ($request->status === 'completed') {
                $query->whereNotNull('logout_at');
            }
        }

        $activities = $query->latest('login_at')->paginate(20)->withQueryString();

        // Statistics
        $stats = [
            'total_sessions' => AdminLoginLog::count(),
            'active_sessions' => AdminLoginLog::whereNull('logout_at')->count(),
            'completed_sessions' => AdminLoginLog::whereNotNull('logout_at')->count(),
            'unique_devices' => AdminLoginLog::distinct('device')->count('device'),
        ];

        // Recent activities for sidebar
        $recentActivities = AdminLoginLog::with('user')
            ->latest('login_at')
            ->take(10)
            ->get();

        return view('admin.settings.login-activity.index', compact('activities', 'stats', 'recentActivities'));
    }

    /**
     * Show details of a specific login activity.
     */
    public function show($id)
    {
        $activity = AdminLoginLog::with('user')->findOrFail($id);
        
        // Get user's other recent sessions
        $otherSessions = AdminLoginLog::where('user_id', $activity->user_id)
            ->where('id', '!=', $id)
            ->latest('login_at')
            ->take(5)
            ->get();

        return view('admin.settings.login-activity.show', compact('activity', 'otherSessions'));
    }
}
