<div class="tweetbox border-2 border-blue-400 rounded-lg p-3 pb-2 mb-2">
    <form action="/tweets" method="POST" >
        @csrf
        <textarea required placeholder="What's up doc?" name="body" id="" cols="30" rows="5" class="text-xs focus-visble-border-transparent w-full resize-none" autofocus></textarea>
        <hr class="my-1">
        <div class="lg:flex md:flex justify-between py-2 items-center">
            <div class="user-avatar-wrapper">
                <a href="{{ route('profile', auth()->user()->username) }}" class="text-sm">
                    <img class="rounded-full user-avatar shadow" src="{{ auth()->user()->avatar }}" alt="user avatar">
                </a>
            </div>
            <div class="publish-button-wrapper">
                <button type="submit" class="text-sm publish-button bg-blue-400 rounded-xlg shadow pt-1 pb-2 px-10 text-white h-10 hover:bg-blue-500">Publish</button>
            </div>
        </div>
    </form>
    @error('body')
        <div class="error">
            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
        </div>
    @enderror
</div>