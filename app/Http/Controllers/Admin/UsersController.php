<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Yajra\DataTables\Facades\DataTables;

class UsersController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->get_data();
        }

        // prepare columns if blade wants them
        $columns = [
            ['data' => 'name', 'name' => 'name', 'th' => 'Name'],
            ['data' => 'email', 'name' => 'email', 'th' => 'Email'],
            ['data' => 'roles', 'name' => 'roles', 'th' => 'Role'],
            ['data' => 'status', 'name' => 'status', 'th' => 'Status'],
            ['data' => 'created_at', 'name' => 'created_at', 'th' => 'Joined'],
            ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'th' => 'Action'],
        ];

        return view('admin.users.index', [
            'columns' => $columns,
            'url' => route('admin.users.index'),
            'table_id' => 'usersTable',
            'server_side' => true,
        ]);
    }

    /**
     * Get users data for DataTable.
     */
    public function get_data()
    {
        $users = User::query()->latest();

        return DataTables::of($users)
            ->addIndexColumn()
            ->addColumn('avatar', function ($user) {
                return '<img src="https://ui-avatars.com/api/?name=' . urlencode($user->name) . '" alt="' . $user->name . '" class="w-8 h-8 rounded-full">';
            })
            ->addColumn('name', function ($user) {
                return '<div class="flex items-center gap-3">
                    <img src="https://ui-avatars.com/api/?name=' . urlencode($user->name) . '" alt="' . $user->name . '" class="w-8 h-8 rounded-full">
                    <span class="text-sm font-medium text-gray-900">' . $user->name . '</span>
                </div>';
            })
            ->addColumn('email', function ($user) {
                return $user->email;
            })
            ->addColumn('roles', function ($user) {
                $roles = $user->roles->pluck('name')->toArray();
                if (empty($roles)) {
                    return '<span class="px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">No Role</span>';
                }
                return collect($roles)->map(function ($role) {
                    $colors = [
                        'admin' => 'bg-red-100 text-red-800',
                        'manager' => 'bg-blue-100 text-blue-800',
                        'user' => 'bg-green-100 text-green-800',
                    ];
                    $color = $colors[$role] ?? 'bg-gray-100 text-gray-800';
                    return '<span class="px-3 py-1 rounded-full text-xs font-medium ' . $color . '">' . ucfirst($role) . '</span>';
                })->implode(' ');
            })
            ->addColumn('status', function ($user) {
                $status = $user->is_active ? 'Active' : 'Inactive';
                $color = $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                return '<span class="px-3 py-1 rounded-full text-xs font-medium ' . $color . '">' . $status . '</span>';
            })
            ->addColumn('created_at', function ($user) {
                return $user->created_at->format('M d, Y');
            })
            ->addColumn('action', function ($user) {
                return '<div class="flex items-center gap-2">
                    <a href="' . route('admin.users.edit', $user->id) . '" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">Edit</a>
                    <button onclick="deleteUser(' . $user->id . ')" class="text-red-600 hover:text-red-900 text-sm font-medium">Delete</button>
                </div>';
            })
            ->rawColumns(['avatar', 'name', 'roles', 'status', 'action'])
            ->make(true);
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['nullable', 'string', 'in:admin,user,manager'],
        ]);

        try {
            $validated['password'] = bcrypt($validated['password']);
            $user = User::create($validated);

            // Assign role if provided
            if (!empty($validated['role'])) {
                $user->assignRole($validated['role']);
            }

            return redirect()->route('admin.users.index')
                ->with('success', 'User created successfully. Email: ' . $user->email);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Failed to create user: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'role' => ['nullable', 'string', 'in:admin,user,manager'],
        ]);

        try {
            if (!empty($validated['password'])) {
                $validated['password'] = bcrypt($validated['password']);
            } else {
                unset($validated['password']);
            }

            $user->update($validated);

            // Update role if provided
            if (!empty($validated['role'])) {
                $user->syncRoles($validated['role']);
            }

            return redirect()->route('admin.users.index')
                ->with('success', 'User updated successfully');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Failed to update user: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {
        // Prevent deleting the authenticated user
        if ($user->id === Auth::id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'You cannot delete your own account');
        }

        try {
            $user->delete();
            return redirect()->route('admin.users.index')
                ->with('success', 'User deleted successfully');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Failed to delete user: ' . $e->getMessage());
        }
    }

    /**
     * Search users via AJAX
     */
    public function search(Request $request)
    {
        $query = $request->input('q');

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $users = User::where('name', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->limit(10)
            ->select('id', 'name', 'email')
            ->get();

        return response()->json($users);
    }
}
