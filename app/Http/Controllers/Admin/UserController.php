<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    public function __construct(
        private UserService $userService,
        private NotificationService $notificationService
    ) {}

    public function index(Request $request)
    {
        // Only show admins, remove role filter
        $filters = $request->only(['search', 'status', 'sort_by', 'sort_order']);
        $filters['role'] = 'admin'; // Force admin role only
        $users = $this->userService->getAllUsers($filters, 15);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,user',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        try {
            $user = $this->userService->createUser($validated);
            
            // Create notification
            $this->notificationService->notifyUserCreated($user->name);

            return redirect()->route('admin.users.index')
                            ->with('success', 'User created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Failed to create user: ' . $e->getMessage());
        }
    }

    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:admin,user',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        try {
            $this->userService->updateUser($user, $validated);

            return redirect()->route('admin.users.index')
                            ->with('success', 'User updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Failed to update user: ' . $e->getMessage());
        }
    }

    public function destroy(User $user)
    {
        try {
            $deleted = $this->userService->deleteUser($user);
            
            if (!$deleted) {
                return redirect()->route('admin.users.index')
                                ->with('error', 'Cannot delete the last admin user.');
            }

            return redirect()->route('admin.users.index')
                            ->with('success', 'User deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('admin.users.index')
                            ->with('error', 'Failed to delete user: ' . $e->getMessage());
        }
    }

    public function toggleStatus(Request $request, User $user): JsonResponse
    {
        $request->validate([
            'is_active' => 'required|boolean',
        ]);

        try {
            $user->update(['is_active' => $request->is_active]);
            
            // Create notification
            $this->notificationService->notifyUserStatusChanged($user->name, $request->is_active);

            return response()->json([
                'success' => true,
                'message' => 'User status updated successfully.',
                'is_active' => $user->is_active,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update user status: ' . $e->getMessage(),
            ], 500);
        }
    }
}
