@php
    $depth = $depth ?? 0;
    $user  = $comment->user;

    $initials = mb_substr($user->firstname, 0, 1)
        . mb_substr($user->lastname, 0, 1);

    $editId = 'edit-' . $comment->id;
@endphp

<div @class([
    'rounded-2xl border p-5 transition-colors',
    'border-white/[0.07] bg-white/[0.02] hover:border-pink-500/20' => $depth === 0,
    'border-white/[0.05] bg-white/[0.015]' => $depth > 0,
])>

    {{-- Header --}}
    <div class="flex items-start justify-between gap-3">
        <div class="flex min-w-0 items-center gap-3">
            <div class="grid h-10 w-10 shrink-0 place-items-center overflow-hidden rounded-full border border-white/10 bg-gradient-to-br from-pink-500/25 to-violet-500/25 text-sm font-bold text-pink-200">
                @if ($user->avatar)
                    <img src="{{ Storage::url($user->avatar) }}" alt="{{ $user->firstname }}" class="h-full w-full object-cover">
                @else
                    {{ $initials }}
                @endif
            </div>

            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-sm font-bold text-zinc-200">
                        {{ $user->firstname }} {{ $user->lastname }}
                    </span>

                    @if ($comment->user_id === $comment->article->user_id)
                        <span class="rounded border border-pink-500/20 bg-pink-500/10 px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wider text-pink-300">
                            {{ __('comments.author_badge') }}
                        </span>
                    @endif
                </div>

                <p class="mt-1 text-xs text-zinc-600">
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
                            class="rounded-lg border border-pink-500/25 px-3.5 py-2 text-xs font-semibold text-pink-300 transition hover:bg-pink-500/10">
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
                                class="rounded-lg border border-rose-500/30 bg-rose-500/10 px-3.5 py-2 text-xs font-semibold text-rose-300 transition hover:bg-rose-500/15">
                            {{ __('comments.delete') }}
                        </button>
                    </form>
                @endcan
            </div>
        @endauth
    </div>

    {{-- Content --}}
    <p class="mb-5 mt-5 whitespace-pre-line break-words text-sm leading-7 text-zinc-400">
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
                      class="w-full rounded-lg border border-white/10 bg-[#0d0d12] p-3 text-sm text-zinc-100 focus:border-pink-500/50 focus:outline-none focus:ring-2 focus:ring-pink-500/10">{{ $comment->content }}</textarea>

            <div class="mt-3 flex justify-end gap-2">
                <button type="button" data-toggle="{{ $editId }}"
                        class="rounded-lg border border-white/10 px-4 py-2 text-xs text-zinc-500 transition hover:text-white">
                    {{ __('comments.cancel') }}
                </button>

                <button type="submit" class="btn-primary px-4 py-2 text-xs">
                    {{ __('comments.save') }}
                </button>
            </div>
        </form>
    @endcan

    {{-- Reply form --}}
    @auth
        @if (auth()->user()->hasVerifiedEmail())
            <form method="POST" action="{{ route('comments.store', $comment->article) }}" class="mt-4">
                @csrf

                <input type="hidden" name="parent_id" value="{{ $comment->id }}">

                <textarea name="content"
                          rows="3"
                          required
                          maxlength="2000"
                          placeholder="{{ __('comments.reply_placeholder') }}"
                          class="w-full resize-y rounded-lg border border-white/10 bg-[#0d0d12] px-3 py-3 text-xs text-zinc-100 placeholder:text-zinc-600 focus:border-pink-500/50 focus:outline-none focus:ring-2 focus:ring-pink-500/10">{{ old('parent_id') == $comment->id ? old('content') : '' }}</textarea>

                <button type="submit" class="btn-primary mt-2 px-5 py-2 text-xs">
                    {{ __('comments.reply') }}
                </button>
            </form>
        @endif
    @endauth

    {{-- Replies --}}
    @if ($comment->replies->isNotEmpty())
        <div class="ms-5 mt-5 space-y-4 border-s-2 border-pink-500/20 ps-5 sm:ms-12">
            @foreach ($comment->replies as $reply)
                @include('articles._comment', [
                    'comment' => $reply,
                    'depth'   => $depth + 1,
                ])
            @endforeach
        </div>
    @endif

</div>
