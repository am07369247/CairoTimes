
@php
    $depth = $depth ?? 0;

    $comment->loadMissing(['user', 'article', 'replies.user']);

    $user = $comment->user;

    $initials = mb_substr($user->firstname, 0, 1)
        . mb_substr($user->lastname, 0, 1);

    $editId = 'edit-' . $comment->id;
@endphp

<div @class([
    'rounded-xl border p-5 transition-colors',
    'border-amber-400/15 bg-black/25 hover:border-amber-400/25' => $depth === 0,
    'border-red-900/60 bg-red-950/10' => $depth > 0,
])>

    {{-- Comment header --}}
    <div class="flex items-start justify-between gap-3">

        <div class="flex min-w-0 items-center gap-3">

            {{-- Avatar --}}
            <div class="grid h-10 w-10 shrink-0 place-items-center overflow-hidden rounded-full border border-amber-400/20 bg-gradient-to-br from-red-900 to-black text-sm font-bold text-amber-300">
                @if ($user->avatar)
                    <img src="{{ Storage::url($user->avatar) }}"
                         alt="{{ $user->firstname }}"
                         class="h-full w-full object-cover">
                @else
                    {{ $initials }}
                @endif
            </div>

            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-sm font-bold text-amber-100">
                        {{ $user->firstname }} {{ $user->lastname }}
                    </span>

                    @if ($comment->user_id === $comment->article->user_id)
                        <span class="rounded border border-amber-400/20 bg-amber-400/10 px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wider text-amber-300">
                            {{ __('comments.author_badge') }}
                        </span>
                    @endif
                </div>

                <p class="mt-1 text-xs text-amber-100/45">
                    {{ $comment->created_at->format('M d, Y · h:i A') }}

                    @if ($comment->updated_at->gt($comment->created_at->addMinute()))
                        <span class="ms-1 italic">{{ __('comments.edited') }}</span>
                    @endif
                </p>
            </div>
        </div>

        {{-- Edit / Delete --}}
        @auth
            <div class="flex shrink-0 items-center gap-2">
                @can('update', $comment)
                    <button type="button"
                        data-toggle="{{ $editId }}"
                        class="rounded-lg border border-amber-400/30 px-3.5 py-2 text-xs font-semibold text-amber-300 transition hover:bg-amber-400/10">
                        {{ __('comments.edit') }}
                    </button>
                @endcan

                @can('delete', $comment)
                    <form method="POST"
                        action="{{ route('comments.destroy', $comment) }}"
                        onsubmit="return confirm(@js(__('comments.confirm_delete')))">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="rounded-lg border border-red-500/30 bg-red-950/30 px-3.5 py-2 text-xs font-semibold text-red-300 transition hover:bg-red-900/40">
                            {{ __('comments.delete') }}
                        </button>
                    </form>
                @endcan
            </div>
        @endauth
    </div>

    {{-- Comment content --}}
    <p class="mb-5 mt-5 whitespace-pre-line break-words text-sm leading-7 text-amber-100/70">
        {{ $comment->content }}
    </p>

    {{-- Edit form --}}
    @can('update', $comment)
        <form method="POST"
            action="{{ route('comments.update', $comment) }}"
            id="{{ $editId }}"
            class="mb-5 hidden">
            @csrf
            @method('PATCH')

            <textarea name="content" rows="3" required maxlength="2000"
                class="w-full rounded-lg border border-amber-400/20 bg-black/30 p-3 text-sm text-amber-100 focus:border-amber-400/50 focus:outline-none">{{ $comment->content }}</textarea>

            <div class="mt-3 flex justify-end gap-2">
                <button type="button" data-toggle="{{ $editId }}"
                    class="rounded-lg border border-amber-400/20 px-4 py-2 text-xs text-amber-100/60 hover:text-amber-100">
                    {{ __('comments.cancel') }}
                </button>

                <button type="submit"
                    class="rounded-lg bg-gradient-to-r from-red-700 to-red-600 px-4 py-2 text-xs font-semibold text-white hover:from-red-600 hover:to-red-500">
                    {{ __('comments.save') }}
                </button>
            </div>
        </form>
    @endcan

    {{-- Reply form --}}
    @auth
        @if (auth()->user()->hasVerifiedEmail())
            <form method="POST"
                action="{{ route('comments.store', $comment->article) }}"
                class="mt-4">
                @csrf

                <input type="hidden" name="parent_id" value="{{ $comment->id }}">

                <textarea name="content"
                    rows="3"
                    required
                    maxlength="2000"
                    placeholder="{{ __('comments.reply_placeholder') }}"
                    class="w-full resize-y rounded-lg border border-amber-400/15 bg-black/30 px-3 py-3 text-xs text-amber-100 placeholder:text-amber-100/30 focus:border-amber-400/50 focus:outline-none">{{ old('parent_id') == $comment->id ? old('content') : '' }}</textarea>

                <button type="submit"
                    class="mt-2 rounded-lg bg-gradient-to-r from-red-700 to-red-600 px-5 py-2 text-xs font-semibold text-amber-50 transition hover:from-red-600 hover:to-red-500">
                    {{ __('comments.reply') }}
                </button>
            </form>
        @endif
    @endauth

    {{-- Nested replies --}}
    @if ($comment->replies->isNotEmpty())
        <div class="ms-5 mt-5 space-y-4 border-s-2 border-amber-400/25 ps-5 sm:ms-12">
            @foreach ($comment->replies as $reply)
                @include('articles._comment', [
                    'comment' => $reply,
                    'depth' => $depth + 1,
                ])
            @endforeach
        </div>
    @endif

</div>
