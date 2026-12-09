@props(['user'])

@auth
    @if (auth()->id() !== $user->id && auth()->user()->hasVerifiedEmail())
        @php
            $isFollowing = auth()->user()
                ->following()
                ->where('users.id', $user->id)
                ->exists();
        @endphp

        <form method="POST" action="{{ route('follows.toggle', $user) }}" class="inline">
            @csrf
            <button type="submit"
                    @class([
                        'whitespace-nowrap rounded-full border px-3 py-1 text-xs font-semibold transition',
                        'border-white/10 bg-white/[0.04] text-zinc-400 hover:border-pink-500/30 hover:text-pink-300' => ! $isFollowing,
                        'border-transparent bg-gradient-to-r from-pink-500 to-violet-500 text-white shadow-sm shadow-pink-950/30 hover:brightness-110' => $isFollowing,
                    ])>
                {{ $isFollowing ? __('follows.unfollow') : __('follows.follow') }}
            </button>
        </form>
    @endif
@endauth
