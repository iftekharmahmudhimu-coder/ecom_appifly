<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class UsersController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->get_data($request);
        }

        $columns = [
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'th' => '#', 'orderable' => false, 'searchable' => false],
            ['data' => 'name', 'name' => 'name', 'th' => 'Name'],
            ['data' => 'userid', 'name' => 'userid', 'th' => 'User ID'],
            ['data' => 'email', 'name' => 'email', 'th' => 'Email'],
            ['data' => 'roles', 'name' => 'roles', 'th' => 'Role', 'orderable' => false, 'searchable' => false],
            ['data' => 'status', 'name' => 'is_active', 'th' => 'Status', 'orderable' => false, 'searchable' => false],
            ['data' => 'created_at', 'name' => 'created_at', 'th' => 'Joined'],
            ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'th' => 'Action'],
        ];

        return view('admin.users.index', [
            'title' => 'Users',
            'page_title' => 'Users Management',
            'breadcrumb' => [
                ['title' => 'User Management'],
                ['title' => 'Users'],
            ],
            'columns' => $columns,
            'url' => route('admin.users.get_data'),
            'table_id' => 'users_table',
            'server_side' => true,
            'order' => [[5, 'desc']],
            'action_button' => '<a href="' . route('admin.users.create') . '" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium"><i class="fas fa-user-plus"></i><span>Add User</span></a>',
        ]);
    }

    /**
     * Get users data for DataTable.
     */
    public function get_data(Request $request)
    {
        $users = User::with('roles')
            ->whereHas('roles', function ($q) {
                $q->where('name', '!=', 'customer');
            })
            ->latest();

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
                    <a href="' . route('admin.users.show', $user->id) . '" class="inline-flex items-center gap-1 rounded-md bg-sky-50 px-2.5 py-1 text-xs font-semibold text-sky-700 hover:bg-sky-100"><i class="fas fa-eye"></i><span>View</span></a>
                    <a href="' . route('admin.users.edit', $user->id) . '" class="inline-flex items-center gap-1 rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 hover:bg-indigo-100"><i class="fas fa-pen"></i><span>Edit</span></a>
                    <button type="button" onclick="deleteUser(' . $user->id . ')" class="inline-flex items-center gap-1 rounded-md bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 hover:bg-red-100"><i class="fas fa-trash"></i><span>Delete</span></button>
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
        $roles = Role::query()
            ->whereNotIn('name', ['customer'])
            ->orderBy('name')
            ->pluck('name');

        return view('admin.users.create', compact('roles'));
    }

    /**
     * Display the specified user.
     */
    public function show(User $user)
    {
        return redirect()->route('admin.users.edit', $user);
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
            'role' => ['nullable', 'string', 'exists:roles,name', Rule::notIn(['customer'])],
        ]);

        try {
            $selected_role = $validated['role'] ?? null;
            unset($validated['role']);

            $validated['password'] = $validated['password'] ? bcrypt($validated['password']) : bcrypt(env('DEFAULT_PASSWORD', 'welcome@123'));
            $validated['can_access_admin_panel'] = true;
            $user = User::create($validated);

            // Assign role if provided
            if (!empty($selected_role)) {
                $user->assignRole($selected_role);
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
        $roles = Role::query()
            ->whereNotIn('name', ['customer'])
            ->orderBy('name')
            ->pluck('name');
        $current_role = $user->roles->pluck('name')->first();

        return view('admin.users.edit', compact('user', 'roles', 'current_role'));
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
            'role' => ['nullable', 'string', 'exists:roles,name', Rule::notIn(['customer'])],
        ]);

        try {
            $selected_role = $validated['role'] ?? null;
            unset($validated['role']);

            if (!empty($validated['password'])) {
                $validated['password'] = bcrypt($validated['password']);
            } else {
                unset($validated['password']);
            }

            $validated['can_access_admin_panel'] = true;
            $user->update($validated);

            // Update role
            if (!empty($selected_role)) {
                $user->syncRoles([$selected_role]);
            } else {
                $user->syncRoles([]);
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
            if (request()->expectsJson() || request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You cannot delete your own account',
                ], 422);
            }

            return redirect()->route('admin.users.index')
                ->with('error', 'You cannot delete your own account');
        }

        try {
            $user->delete();

            if (request()->expectsJson() || request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'User deleted successfully',
                ]);
            }

            return redirect()->route('admin.users.index')
                ->with('success', 'User deleted successfully');
        } catch (\Exception $e) {
            if (request()->expectsJson() || request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete user: ' . $e->getMessage(),
                ], 500);
            }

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

