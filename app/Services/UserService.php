<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function getAllUsers(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = User::query();

        // Apply search filter
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Apply role filter
        if (!empty($filters['role'])) {
            $query->where('role', $filters['role']);
        }

        // Apply status filter
        if (!empty($filters['status'])) {
            $isActive = $filters['status'] === 'active';
            $query->where('is_active', $isActive);
        }

        // Apply sorting
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        $query->orderBy($sortBy, $sortOrder);

        return $query->paginate($perPage);
    }

    public function createUser(array $data): User
    {
        $data['password'] = Hash::make($data['password']);
        
        return User::create($data);
    }

    public function updateUser(User $user, array $data): User
    {
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);
        
        return $user->fresh();
    }

    public function deleteUser(User $user): bool
    {
        // Prevent deleting the last admin
        if ($user->isAdmin() && User::where('role', 'admin')->count() <= 1) {
            return false;
        }

        return $user->delete();
    }

    public function toggleUserStatus(User $user): User
    {
        $user->update(['is_active' => !$user->is_active]);
        
        return $user->fresh();
    }

    public function getRecentUsers(int $limit = 5): Collection
    {
        return User::latest()
            ->take($limit)
            ->get();
    }

    public function getRecentAdmins(int $limit = 5): Collection
    {
        return User::where('role', 'admin')
            ->latest()
            ->take($limit)
            ->get();
    }

    public function getRecentRegularUsers(int $limit = 5): Collection
    {
        return User::where('role', 'user')
            ->latest()
            ->take($limit)
            ->get();
    }

    public function getUserStats(): array
    {
        return [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'admin_users' => User::where('role', 'admin')->count(),
            'regular_users' => User::where('role', 'user')->count(),
            'recent_users' => $this->getRecentUsers(),
            'recent_admins' => $this->getRecentAdmins(),
            'recent_regular_users' => $this->getRecentRegularUsers(),
        ];
    }

    public function getMonthlyUserRegistrations(): Collection
    {
        return User::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();
    }
}
