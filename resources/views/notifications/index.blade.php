@extends('layouts.guest')

@section('title', __('notifications.title') . ' — CairoTimes')

@section('content')
    <div class="w-full max-w-2xl">

        {{-- Header --}}
        <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="font-display text-3xl font-bold text-amber-50">{{ __('notifications.title') }}</h1>
                <p class="mt-1 text-sm text-amber-200/60">{{ __('notifications.subtitle') }}</p>
            </div>

            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button type="submit"
                        @disabled($unreadCount === 0)
                        class="inline-flex items-center gap-2 rounded-xl border border-amber-400/25 bg-amber-400/10 px-4 py-2 text-xs font-bold text-amber-200 transition hover:border-amber-400/50 hover:bg-amber-400/15 disabled:cursor-not-allowed disabled:opacity-40 disabled:hover:border-amber-400/25 disabled:hover:bg-amber-400/10">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ __('notifications.mark_all_read') }}
                </button>
            </form>
        </div>

        @if (session('status'))
            <div class="mb-4 rounded-xl border border-green-400/20 bg-green-900/30 px-4 py-3 text-sm text-green-200">
                {{ session('status') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-2xl shadow-black/40 overflow-hidden">
            <div class="h-1 bg-gradient-to-r from-amber-400 via-red-600 to-amber-400"></div>

            @if ($notifications->isEmpty())
                <div class="p-16 text-center">
                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <p class="text-gray-500">{{ __('notifications.empty') }}</p>
                </div>
            @else
                @php
                    $emojis = [
                        'like'  => '👍',
                        'love'  => '❤️',
                        'laugh' => '😂',
                        'wow'   => '😮',
                        'sad'   => '😢',
                        'angry' => '😠',
                    ];
                @endphp

                <div class="divide-y divide-gray-100">
                    @foreach ($notifications as $notification)
                        @php
                            $data = $notification->data;
                            $isUnread = is_null($notification->read_at);

                            $url = match ($data['type'] ?? null) {
                                'new_comment', 'new_reaction' => route('articles.show', [
                                    'article' => $data['article_slug'] ?? '',
                                ]),
                                'new_follower' => route('articles.index', [
                                    'author' => \App\Models\User::where('username', $data['actor_username'] ?? '')->value('id'),
                                ]),
                                default => route('feed.foryou'),
                            };

                            $message = match ($data['type'] ?? null) {
                                'new_comment' => __('notifications.comment', [
                                    'name'    => $data['actor_name'] ?? '',
                                    'preview' => $data['preview'] ?? '',
                                ]),
                                'new_reaction' => __('notifications.reaction', [
                                    'name'    => $data['actor_name'] ?? '',
                                    'emoji'   => $emojis[$data['reaction_type'] ?? ''] ?? '',
                                    'article' => $data['article_title'] ?? '',
                                ]),
                                'new_follower' => __('notifications.follow', [
                                    'name' => $data['actor_name'] ?? '',
                                ]),
                                default => __('notifications.new'),
                            };
                        @endphp

                        <div class="relative"
                             data-notification-row="{{ $notification->id }}"
                             @if ($isUnread) data-unread @endif>
                            <a href="{{ $url }}" @class([
                                'block p-4 pe-28 transition hover:bg-gray-50',
                                'bg-red-50/30' => $isUnread,
                            ])>
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center text-white flex-shrink-0">
                                        @if (($data['type'] ?? '') === 'new_comment')
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                            </svg>
                                        @elseif (($data['type'] ?? '') === 'new_reaction')
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                            </svg>
                                        @elseif (($data['type'] ?? '') === 'new_follower')
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                            </svg>
                                        @endif
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm text-gray-900">{{ $message }}</p>
                                        <p class="text-xs text-gray-500 mt-0.5">
                                            {{ $notification->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                </div>
                            </a>

                            @if ($isUnread)
                                <form method="POST" action="{{ route('notifications.read', $notification->id) }}"
                                      class="absolute end-4 top-4"
                                      data-mark-read-form>
                                    @csrf
                                    <button type="submit"
                                            class="rounded-lg border border-red-200 bg-white px-2.5 py-1 text-[11px] font-semibold text-red-600 transition hover:bg-red-50"
                                            aria-label="{{ __('notifications.mark_read') }}">
                                        {{ __('notifications.mark_read') }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="p-4 bg-gray-50 border-t border-gray-100">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
