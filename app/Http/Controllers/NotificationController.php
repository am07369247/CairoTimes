<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        return view('notifications.index', [
            'notifications' => $user->notifications()->paginate(20),
            'unreadCount'   => $user->unreadNotifications()->count(),
        ]);
    }

    public function dropdown(): JsonResponse
    {
        $user = auth()->user();

        $notifications = $user->notifications()
            ->latest()
            ->take(10)
            ->get();

        return response()->json([
            'unread_count'  => $user->unreadNotifications()->count(),
            'notifications' => $notifications->map(fn ($notification) => [
                'id'         => $notification->id,
                'data'       => $notification->data,
                'read_at'    => $notification->read_at,
                'created_at' => $notification->created_at->diffForHumans(),
                'url'        => $this->urlFor($notification),
                'message'    => $this->messageFor($notification),
            ]),
        ]);
    }

    public function markAsRead(Request $request, string $id): JsonResponse|RedirectResponse
    {
        $notification = auth()->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notification->markAsRead();

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('status', __('notifications.marked_read'));
    }

    public function markAllAsRead(Request $request): JsonResponse|RedirectResponse
    {
        auth()->user()->unreadNotifications->markAsRead();

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('status', __('notifications.all_marked_read'));
    }

    private function urlFor($notification): string
    {
        $data = $notification->data;

        return match ($data['type'] ?? null) {
            'new_comment', 'new_reaction' => route('articles.show', [
                'article' => $data['article_slug'] ?? '',
            ]),
            'new_follower' => route('articles.index', [
                'author' => User::where('username', $data['actor_username'] ?? '')->value('id'),
            ]),
            default => route('feed.foryou'),
        };
    }

    // Why it is in the controller:

    // The notifications page is rendered by Blade, so it can call __('notifications.comment', ...) directly.
    // The toast is JavaScript. It receives JSON from /notifications/dropdown; it cannot run Blade translation helpers.
    // So the controller pre-builds the localized sentence and sends it as message.

    private function messageFor($notification): string
    {
        $data = $notification->data;
        $name = $data['actor_name'] ?? __('notifications.someone');

        return match ($data['type'] ?? null) {
            'new_comment' => __('notifications.comment', [
                'name'    => $name,
                'preview' => $data['preview'] ?? '',
            ]),
            'new_reaction' => __('notifications.reaction', [
                'name'    => $name,
                'emoji'   => $this->reactionEmoji($data['reaction_type'] ?? ''),
                'article' => $data['article_title'] ?? '',
            ]),
            'new_follower' => __('notifications.follow', [
                'name' => $name,
            ]),
            default => __('notifications.new'),
        };
    }

    private function reactionEmoji(string $type): string
    {
        return [
            'like'  => '👍',
            'love'  => '❤️',
            'laugh' => '😂',
            'wow'   => '😮',
            'sad'   => '😢',
            'angry' => '😠',
        // [$type] looks up the key in the array and returns the corresponding emoji. If the key does not exist, it returns an empty string.
        ][$type] ?? '';
    }
}
