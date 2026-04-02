<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\AdminLoginLog;

class AuthController extends Controller
{
    /**
     * Show the admin login form.
     */
    public function showLoginForm()
    {
        // Allow users with active roles to access admin panel
        if (Auth::check()) {
            $user = Auth::user();
            $role = \App\Models\Role::where('name', $user->role)->where('is_active', true)->first();
            if ($role) {
                // Check if user has dashboard permission, otherwise redirect to first allowed page
                if ($user->hasPermission('view-dashboard')) {
                    return redirect()->route('admin.dashboard');
                } else {
                    // Get first allowed menu item
                    $menuItems = \App\Services\SidebarService::getMenuItems();
                    if (!empty($menuItems)) {
                        $firstMenuItem = $menuItems[0];
                        if (isset($firstMenuItem['route'])) {
                            return redirect()->route($firstMenuItem['route']);
                        } elseif (isset($firstMenuItem['children']) && !empty($firstMenuItem['children'])) {
                            $firstChild = $firstMenuItem['children'][0];
                            if (isset($firstChild['route'])) {
                                return redirect()->route($firstChild['route']);
                            }
                        }
                    }
                    // Fallback to dashboard
                    return redirect()->route('admin.dashboard');
                }
            }
        }
        return view('admin.auth.login');
    }

    /**
     * Handle admin login.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');
        
        // Check if user exists and has active role (admin panel access)
        $user = \App\Models\User::where('email', $request->email)->first();
        
        if (!$user) {
            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])->withInput($request->only('email'));
        }
        
        // Check if user's role is active
        $role = \App\Models\Role::where('name', $user->role)->where('is_active', true)->first();
        if (!$role) {
            return back()->withErrors([
                'email' => 'You do not have admin access.',
            ])->withInput($request->only('email'));
        }

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            
            // Log the login activity
            $this->logLoginActivity($request, $user);
            
            // Check if user has dashboard permission, otherwise redirect to first allowed page
            $user = Auth::user();
            if ($user->hasPermission('view-dashboard')) {
                return redirect()->intended(route('admin.dashboard'));
            } else {
                // Get first allowed menu item
                $menuItems = \App\Services\SidebarService::getMenuItems();
                if (!empty($menuItems)) {
                    $firstMenuItem = $menuItems[0];
                    if (isset($firstMenuItem['route'])) {
                        return redirect()->route($firstMenuItem['route']);
                    } elseif (isset($firstMenuItem['children']) && !empty($firstMenuItem['children'])) {
                        $firstChild = $firstMenuItem['children'][0];
                        if (isset($firstChild['route'])) {
                            return redirect()->route($firstChild['route']);
                        }
                    }
                }
                // Fallback to dashboard (will show 403 if no permission)
                return redirect()->intended(route('admin.dashboard'));
            }
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput($request->only('email'));
    }

    /**
     * Handle admin logout.
     */
    public function logout(Request $request)
    {
        // Update logout time and session duration
        if (Auth::check()) {
            $userId = Auth::id();
            $loginLog = AdminLoginLog::where('user_id', $userId)
                ->whereNull('logout_at')
                ->latest('login_at')
                ->first();
            
            if ($loginLog) {
                $loginTime = $loginLog->login_at;
                $logoutTime = now();
                $duration = $loginTime->diffInMinutes($logoutTime);
                
                $loginLog->update([
                    'logout_at' => $logoutTime,
                    'session_duration' => $duration,
                ]);
            }
        }
        
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    /**
     * Log admin login activity.
     */
    private function logLoginActivity(Request $request, $user)
    {
        $userAgent = $request->userAgent();
        $parsedInfo = AdminLoginLog::parseUserAgent($userAgent);
        $location = AdminLoginLog::getLocationFromIP($request->ip());

        AdminLoginLog::create([
            'user_id' => $user->id,
            'ip_address' => $request->ip(),
            'user_agent' => $userAgent,
            'browser' => $parsedInfo['browser'],
            'device' => $parsedInfo['device'],
            'platform' => $parsedInfo['platform'],
            'location' => $location,
            'login_at' => now(),
        ]);
    }
}
