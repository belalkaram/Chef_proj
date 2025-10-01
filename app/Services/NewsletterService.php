<?php

namespace App\Services;

use App\Models\Newsletter;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class NewsletterService
{
    public function subscribe(string $email): Newsletter
    {
        return Newsletter::firstOrCreate(
            ['email' => $email],
            ['subscribed_at' => now()]
        );
    }

    public function unsubscribe(string $email): bool
    {
        return Newsletter::where('email', $email)->delete();
    }

    public function getAllSubscribers(int $perPage = 15): LengthAwarePaginator
    {
        return Newsletter::latest('subscribed_at')->paginate($perPage);
    }

    public function getRecentSubscribers(int $limit = 5): Collection
    {
        return Newsletter::latest('subscribed_at')
            ->take($limit)
            ->get();
    }

    public function getSubscriberStats(): array
    {
        return [
            'total_subscribers' => Newsletter::count(),
            'recent_subscribers' => $this->getRecentSubscribers(),
            'monthly_subscriptions' => $this->getMonthlySubscriptions(),
        ];
    }

    private function getMonthlySubscriptions(): Collection
    {
        return Newsletter::selectRaw('MONTH(subscribed_at) as month, COUNT(*) as count')
            ->whereYear('subscribed_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();
    }
}
