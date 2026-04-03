<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminUserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
        $this->middleware('permission:view-users')->only(['index', 'show']);
        $this->middleware('permission:create-users')->only(['create', 'store']);
        $this->middleware('permission:edit-users')->only(['edit', 'update']);
        $this->middleware('permission:delete-users')->only(['destroy']);
    }

    public function index(Request $request)
    {
        // Show all users with active roles (admin panel users)
        $activeRoleNames = Role::where('is_active', true)->pluck('name')->toArray();
        $query = User::whereIn('role', $activeRoleNames);
        
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }
        
        if ($request->role) {
            $query->where('role', $request->role);
        }
        
        $users = $query->latest()->paginate(10);
        $roles = Role::where('is_active', true)->get();
        return view('admin.users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = Role::where('is_active', true)->get();
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        // Get all active role names for validation
        $validRoles = Role::where('is_active', true)->pluck('name')->toArray();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:10',
            'gender' => 'nullable|in:male,female,other',
            'date_of_birth' => 'nullable|date',
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', 'in:' . implode(',', $validRoles)],
            'status' => 'required|in:active,inactive',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'state' => 'nullable|string',
            'country' => 'nullable|string',
            'pincode' => 'nullable|string',
            'bio' => 'nullable|string',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => $request->status,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'country' => $request->country,
            'pincode' => $request->pincode,
            'bio' => $request->bio,
        ]);

        $role = Role::where('name', $request->role)->first();
        $roleName = $role ? $role->display_name : ucfirst($request->role);
        return redirect()->route('admin.users.index')->with('success', $roleName . ' created successfully.');
    }

    public function show($id)
    {
        $activeRoleNames = Role::where('is_active', true)->pluck('name')->toArray();
        $user = User::whereIn('role', $activeRoleNames)->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    public function edit($id)
    {
        $activeRoleNames = Role::where('is_active', true)->pluck('name')->toArray();
        $user = User::whereIn('role', $activeRoleNames)->findOrFail($id);
        $roles = Role::where('is_active', true)->get();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        // Get all active role names for validation
        $validRoles = Role::where('is_active', true)->pluck('name')->toArray();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:10',
            'gender' => 'nullable|in:male,female,other',
            'date_of_birth' => 'nullable|date',
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'role' => ['required', 'in:' . implode(',', $validRoles)],
            'status' => 'required|in:active,inactive',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'state' => 'nullable|string',
            'country' => 'nullable|string',
            'pincode' => 'nullable|string',
            'bio' => 'nullable|string',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'role' => $request->role,
            'status' => $request->status,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'country' => $request->country,
            'pincode' => $request->pincode,
            'bio' => $request->bio,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        $role = Role::where('name', $request->role)->first();
        $roleName = $role ? $role->display_name : ucfirst($request->role);
        return redirect()->route('admin.users.index')->with('success', $roleName . ' updated successfully.');
    }

    public function destroy($id)
    {
        $activeRoleNames = Role::where('is_active', true)->pluck('name')->toArray();
        $user = User::whereIn('role', $activeRoleNames)->findOrFail($id);
        
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')->with('error', 'You cannot delete your own account.');
        }
        
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }
}
