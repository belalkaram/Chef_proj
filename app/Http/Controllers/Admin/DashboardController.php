<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\UserService;
use App\Services\RecipeService;
use App\Services\NewsletterService;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        private UserService $userService,
        private RecipeService $recipeService,
        private NewsletterService $newsletterService,
        private NotificationService $notificationService
    ) {}

    public function index()
    {
        // Get statistics from services
        $userStats = $this->userService->getUserStats();
        $recipeStats = $this->recipeService->getRecipeStats();
        $newsletterStats = $this->newsletterService->getSubscriberStats();
        $notificationStats = $this->notificationService->getNotificationStats();

        // Combine all stats
        $stats = array_merge($userStats, $recipeStats, $newsletterStats, $notificationStats);

        // Get monthly data
        $monthlyUsers = $this->userService->getMonthlyUserRegistrations();
        $recipesByTags = $this->recipeService->getRecipesByTags();

        return view('admin.dashboard', compact('stats', 'monthlyUsers', 'recipesByTags'));
    }
}
