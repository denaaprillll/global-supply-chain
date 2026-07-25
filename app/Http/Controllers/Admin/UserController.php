<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display listing of users with search and filter
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        $role = $request->get('role');
        $status = $request->get('status');
        
        $query = User::with('role');
        
        // Search by name, email, or company
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%");
            });
        }
        
        // Filter by role
        if ($role) {
            $query->where('role_id', $role);
        }
        
        // Filter by status (active/inactive based on users.status column)
        if ($status === 'active') {
            $query->where('status', 'active');
        } elseif ($status === 'inactive') {
            $query->where('status', 'inactive');
        }
        
        $users = $query->orderBy('created_at', 'desc')->paginate(15);
        $roles = Role::all();
        
        return view('admin.users.index', compact('users', 'roles', 'search', 'role', 'status'));
    }

    /**
     * Show user details
     */
    public function show(User $user)
    {
        $user->load('role');
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show create user form
     */
    public function create()
    {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store new user
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'role_id' => 'required|exists:roles,id',
            'company_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'profile_photo' => 'nullable|image|max:2048',
            'is_active' => 'boolean'
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
            'company_name' => $request->company_name,
            'phone' => $request->phone,
            'status' => $request->boolean('is_active') ? 'active' : 'inactive',
            'email_verified_at' => $request->boolean('is_active') ? now() : null,
        ];

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profile-photos', 'public');
            $userData['profile_photo'] = $path;
        }

        $user = User::create($userData);

        \App\Services\ActivityLogService::createUser($user);

        return redirect()->route('admin.users.index')
                        ->with('success', 'User berhasil dibuat.');
    }

    /**
     * Show edit user form
     */
    public function edit(User $user)
    {
        $roles = Role::all();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Update user data
     */
    public function update(Request $request, User $user)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|min:6|confirmed',
            'role_id' => 'required|exists:roles,id',
            'company_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'profile_photo' => 'nullable|image|max:2048',
            'is_active' => 'boolean'
        ];
        
        // Prevent changing role of current admin user to non-admin
        if ($user->id === auth()->id()) {
            $newRole = Role::find($request->role_id);
            if ($newRole && $newRole->name !== 'Administrator') {
                return redirect()->route('admin.users.edit', $user)
                               ->with('error', 'Tidak dapat mengubah role Administrator sendiri.');
            }
        }
        
        // Prevent changing the last Administrator to non-admin role
        if ($user->role && $user->role->name === 'Administrator') {
            $adminCount = User::whereHas('role', function($q) { 
                $q->where('role_name', 'Administrator'); 
            })->count();
            
            $newRole = Role::find($request->role_id);
            if ($adminCount <= 1 && $newRole && $newRole->name !== 'Administrator') {
                return redirect()->route('admin.users.edit', $user)
                               ->with('error', 'Tidak dapat mengubah role Administrator terakhir dalam sistem.');
            }
        }

        $request->validate($rules);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'company_name' => $request->company_name,
            'phone' => $request->phone,
            'status' => $request->boolean('is_active') ? 'active' : 'inactive',
            'email_verified_at' => $request->boolean('is_active') ? now() : null,
        ];

        // Update password only if provided
        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            // Delete old photo if exists
            if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                Storage::disk('public')->delete($user->profile_photo);
            }
            
            $path = $request->file('profile_photo')->store('profile-photos', 'public');
            $userData['profile_photo'] = $path;
        }

        $oldData = $user->only(['name', 'email', 'role_id', 'company_name', 'phone', 'email_verified_at']);

        $user->update($userData);

        $newData = $user->only(['name', 'email', 'role_id', 'company_name', 'phone', 'email_verified_at']);
        $changes = [];
        foreach ($newData as $key => $val) {
            if ($oldData[$key] != $val) {
                $changes[$key] = ['old' => $oldData[$key], 'new' => $val];
            }
        }
        \App\Services\ActivityLogService::updateUser($user, $changes);

        return redirect()->route('admin.users.index')
                        ->with('success', 'User berhasil diupdate.');
    }

    /**
     * Delete user
     */
    public function destroy(User $user)
    {
        // Prevent deleting current admin user
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                           ->with('error', 'Tidak dapat menghapus akun sendiri.');
        }
        
        // Prevent deleting the last Administrator
        if ($user->role && $user->role->name === 'Administrator') {
            $adminCount = User::whereHas('role', function($q) { 
                $q->where('role_name', 'Administrator'); 
            })->count();
            
            if ($adminCount <= 1) {
                return redirect()->route('admin.users.index')
                               ->with('error', 'Tidak dapat menghapus Administrator terakhir dalam sistem.');
            }
        }

        // Delete profile photo if exists
        if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
            Storage::disk('public')->delete($user->profile_photo);
        }

        \App\Services\ActivityLogService::deleteUser($user);

        $user->delete();

        return redirect()->route('admin.users.index')
                        ->with('success', 'User berhasil dihapus.');
    }

    /**
     * Toggle user active status
     */
    public function toggleStatus(User $user)
    {
        // Prevent deactivating current admin user
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                           ->with('error', 'Tidak dapat menonaktifkan akun sendiri.');
        }
        
        // Prevent deactivating the last Administrator
        $isAdmin = $user->role && str_contains(strtolower($user->role->role_name), 'admin');
        if ($user->status === 'active' && $isAdmin) {
            $activeAdminCount = User::where('status', 'active')
                                  ->whereHas('role', function($q) { 
                                      $q->where('role_name', 'Admin'); 
                                  })->count();
            
            if ($activeAdminCount <= 1) {
                return redirect()->route('admin.users.index')
                               ->with('error', 'Tidak dapat menonaktifkan Administrator terakhir yang aktif.');
            }
        }

        $newStatus = $user->status === 'active' ? 'inactive' : 'active';
        $user->update([
            'status' => $newStatus
        ]);

        \App\Services\ActivityLogService::toggleUserStatus($user, $newStatus === 'active');

        $status = $newStatus === 'active' ? 'diaktifkan' : 'dinonaktifkan';
        
        return redirect()->route('admin.users.index')
                        ->with('success', "User berhasil {$status}.");
    }

    /**
     * Reset user password
     */
    public function resetPassword(Request $request, User $user)
    {
        $request->validate([
            'new_password' => 'required|min:6|confirmed'
        ]);

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        \App\Services\ActivityLogService::resetUserPassword($user);

        return redirect()->route('admin.users.show', $user)
                        ->with('success', 'Password berhasil direset.');
    }

    /**
     * Export users data
     */
    public function export(Request $request)
    {
        $users = User::with('role')
                    ->when($request->search, function ($q, $search) {
                        $q->where('name', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->when($request->role, function ($q, $role) {
                        $q->where('role_id', $role);
                    })
                    ->orderBy('created_at', 'desc')
                    ->get();

        $filename = 'users_' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($users) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'ID', 'Name', 'Email', 'Role', 'Company', 'Phone', 
                'Status', 'Created At', 'Last Login'
            ]);

            // CSV data
            foreach ($users as $user) {
                fputcsv($file, [
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->role->name ?? 'N/A',
                    $user->company_name,
                    $user->phone,
                    $user->email_verified_at ? 'Active' : 'Inactive',
                    $user->created_at->format('Y-m-d H:i:s'),
                    $user->last_login_at ? $user->last_login_at->format('Y-m-d H:i:s') : 'Never'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
