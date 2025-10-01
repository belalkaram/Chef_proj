<?php

namespace App\Http\Controllers;

use App\Services\NewsletterService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class NewsletterController extends Controller
{
    public function __construct(
        private NewsletterService $newsletterService,
        private NotificationService $notificationService
    ) {}

    public function subscribe(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ]);

        try {
            $subscription = $this->newsletterService->subscribe($request->email);
            
            // Create notification for admin
            $this->notificationService->notifyNewsletterSubscription($request->email);

            return response()->json([
                'success' => true,
                'message' => 'Thank you for subscribing to our newsletter!',
                'data' => $subscription
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to subscribe. Please try again.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function unsubscribe(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        try {
            $result = $this->newsletterService->unsubscribe($request->email);

            return response()->json([
                'success' => $result,
                'message' => $result ? 'Successfully unsubscribed.' : 'Email not found in our newsletter list.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to unsubscribe. Please try again.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
