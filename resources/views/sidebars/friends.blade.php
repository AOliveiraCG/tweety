<div class="friends-list-wrapper bg-blue-100 border border-blue-300 rounded-lg py-4 px-4">

    <!-- Title -->
    <h3 class="mb-4 font-bold text-xl ">Following</h3>
    <ul>
        @if ( auth()->user() )
            @forelse ( auth()->user()->follows as $friend )
            <li class="my-3 {{ $loop->last ? 'mb-0':'' }}">
                <div class="flex items-center">

                    <!-- Avatar -->
                    <div class="following-avatar-wrapper">
                        <a href="{{ route('profile', $friend->username) }}" class="text-sm"><img class="rounded-full" width="50" height="50" src="{{ $friend->avatar }}" alt="user avatar"></a>
                    </div>

                    <!-- Name -->
                    <div class="user-name flex-1 px-2">
                        <a href="{{ route('profile', $friend->username) }}" class="text-sm">{{ $friend->name }}</a>
                    </div>
                </div>
            </li>
            @empty
            <p class="my-3">
                You are not following anyone yet.
            </p>
            @endforelse
        @endif
    </ul>
</div>