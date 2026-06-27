<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        $notifications = $this->notificationService->getUserNotifications($request->user());

        if ($request->expectsJson()) {
            return response()->json($notifications);
        }

        return view('notifications.index', compact('notifications'));
    }

    public function markAsRead(int $id): RedirectResponse|JsonResponse
    {
        $notification = Notification::findOrFail($id);
        $this->notificationService->markAsRead($notification);

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Notification marked as read.']);
        }

        return redirect()->back()->with('success', 'Notification marked as read.');
    }

    public function markAllAsRead(Request $request): RedirectResponse|JsonResponse
    {
        $this->notificationService->markAllAsRead($request->user());

        if ($request->expectsJson()) {
            return response()->json(['message' => 'All notifications marked as read.']);
        }

        return redirect()->back()->with('success', 'All notifications marked as read.');
    }
}
