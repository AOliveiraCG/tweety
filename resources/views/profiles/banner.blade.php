<header class="profile-header mb-5">

    <!-- Cover Image -->
    <div class="relative"><img  src="/images/profile-cover.jpg" class="cover-img min-h-full rounded-t-lg">

        <!-- Middle Avatar -->
        <div class="tweet-avatar-wrapper flex-1 flex-20 absolute">
            <a href="{{ route('profile', $user->username) }}" class="text-sm relative">
                <img class="rounded-full user-avatar shadow-lg bg-white" src="{{ $user->avatar }}" alt="user avatar">
            </a>
        </div>

    </div>
    <div class="flex justify-between mt-2 items-center relative">

        <!-- Profile Name and Joined date -->
        <div style="max-width:270px">
            <h2 class="font-bold text-2xl mb-0">{{ $user->name }}</h2>
            <p class="text-sm">Joined {{ $user->created_at->diffForHumans() }}</p>
        </div>

        <!-- Edit & Follow Buttons -->
        <div class="flex">
            @can ( 'edit', $user )
                    <a href="{{ $user->path( 'edit' ) }}" 
                    class="text-sm publish-button rounded-full border border-gray-300 pt-1 pb-2 px-4 text-black text-sm mr-2">Edit Profile</a>
            @else
                <form action="/follow/{{ $user->username }}" method="POST">
                    @csrf
                    <button type="submit" class="text-sm publish-button border border-blue-400 bg-blue-400 rounded-full shadow pt-1 pb-2 px-4 text-white text-sm">{{ auth()->user()->isFollowing( $user ) ? 'Unfollow Me' : 'Follow Me'}}</button>
                </form>
            @endcan
    
            @error('teste')
                <div class="error">
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                </div>
            @enderror
        </div>
    </div>

    <p class="text-center text-sm my-3">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam ullamcorper, eros in cursus malesuada, orci arcu vulputate ligula, eget vulputate purus nisl nec elit. Praesent consectetur euismod enim vel dignissim. Curabitur scelerisque erat ac tristique congue. Vivamus quis nisi ut libero tincidunt facilisis. Praesent ut est eu felis vulputate volutpat sed id sem.</p>
    
</header>