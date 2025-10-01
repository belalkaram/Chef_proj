<?php

namespace App\Services;

use App\Models\Notification;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class NotificationService
{
    public function createNotification(string $type, string $title, string $message, array $data = []): Notification
    {
        return Notification::create([
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data,
            'is_read' => false,
        ]);
    }

    public function getUnreadNotifications(int $limit = 10): Collection
    {
        return Notification::where('is_read', false)
            ->latest()
            ->take($limit)
            ->get();
    }

    public function getAllNotifications(int $perPage = 15): LengthAwarePaginator
    {
        return Notification::latest()->paginate($perPage);
    }

    public function markAsRead(Notification $notification): Notification
    {
        $notification->update(['is_read' => true, 'read_at' => now()]);
        return $notification->fresh();
    }

    public function markAllAsRead(): int
    {
        return Notification::where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);
    }

    public function deleteNotification(Notification $notification): bool
    {
        return $notification->delete();
    }

    public function getNotificationById(int $id): ?Notification
    {
        return Notification::find($id);
    }

    public function getNotificationStats(): array
    {
        return [
            'total_notifications' => Notification::count(),
            'unread_count' => Notification::where('is_read', false)->count(),
            'recent_notifications' => $this->getUnreadNotifications(5),
        ];
    }

    // Helper methods for specific notification types
    public function notifyUserCreated(string $userName): Notification
    {
        return $this->createNotification(
            'user_created',
            'New User Registered',
            "A new user '{$userName}' has registered to the system.",
            ['user_name' => $userName]
        );
    }

    public function notifyRecipeCreated(string $recipeName): Notification
    {
        return $this->createNotification(
            'recipe_created',
            'New Recipe Added',
            "A new recipe '{$recipeName}' has been added to the system.",
            ['recipe_name' => $recipeName]
        );
    }

    public function notifyNewsletterSubscription(string $email): Notification
    {
        return $this->createNotification(
            'newsletter_subscription',
            'New Newsletter Subscription',
            "New email subscription: {$email}",
            ['email' => $email]
        );
    }

    public function notifyUserStatusChanged(string $userName, bool $isActive): Notification
    {
        $status = $isActive ? 'activated' : 'deactivated';
        return $this->createNotification(
            'user_status_changed',
            'User Status Changed',
            "User '{$userName}' has been {$status}.",
            ['user_name' => $userName, 'status' => $status]
        );
    }
}
