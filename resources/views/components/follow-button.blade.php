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
                        'bg-gray-100 text-gray-600 border-gray-200 hover:bg-red-50 hover:text-red-600' => ! $isFollowing,
                        'text-xs px-3 py-1 rounded-full font-semibold transition border whitespace-nowrap',
                        'bg-red-600 text-white border-red-600 hover:bg-red-700' => $isFollowing,
                    ])>
                {{ $isFollowing ? __('follows.unfollow') : __('follows.follow') }}
            </button>
        </form>
    @endif
@endauth
