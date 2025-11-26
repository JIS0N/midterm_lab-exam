<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Home') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <!-- Success Message -->
            @if (session('success'))
                <div class="mb-4 px-4 py-3 bg-green-100 dark:bg-green-900 border border-green-400 dark:border-green-600 text-green-700 dark:text-green-200 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Create Tweet Form (Only for authenticated users) -->
            @auth
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                        <form method="POST" action="{{ route('tweets.store') }}">
                            @csrf
                            <div class="mb-4">
                                <label for="content" class="block text-gray-700 dark:text-gray-200 text-sm font-bold mb-2">
                                    What's happening?
                                </label>
                                <textarea 
                                    name="content" 
                                    id="content" 
                                    rows="3" 
                                    maxlength="280"
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border-gray-300 dark:border-gray-600 leading-tight focus:outline-none focus:shadow-outline @error('content') border-red-500 @enderror"
                                    placeholder="Share your thoughts..." 
                                    required
                                    oninput="updateCharCount()"
                                ></textarea>
                                <div class="flex justify-between items-center mt-2">
                                    <span id="charCount" class="text-sm text-gray-600 dark:text-gray-400">0 / 280</span>
                                    @error('content')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="flex items-center justify-end">
                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg shadow-md hover:shadow-lg transition duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                    Tweet
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endauth

            <!-- Guest Message -->
            @guest
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 text-center">
                        <p class="text-gray-700 dark:text-gray-300 mb-4">Please <a href="{{ route('login') }}" class="text-blue-500 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">login</a> or <a href="{{ route('register') }}" class="text-blue-500 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">register</a> to post tweets.</p>
                    </div>
                </div>
            @endguest

            <!-- Tweets Feed -->
            <div class="space-y-4">
                @forelse ($tweets as $tweet)
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                            <div class="flex justify-between items-start mb-2">
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('users.show', $tweet->user) }}" class="font-bold text-gray-900 dark:text-gray-100 hover:underline">
                                        {{ $tweet->user->name }}
                                    </a>
                                    <span class="text-gray-500 dark:text-gray-400 text-sm">
                                        · {{ $tweet->created_at->diffForHumans() }}
                                    </span>
                                    @if ($tweet->is_edited)
                                        <span class="text-gray-500 text-sm italic">(edited)</span>
                                    @endif
                                </div>
                                
                                @auth
                                    @if ($tweet->user_id === auth()->id())
                                        <div class="flex space-x-3">
                                            <a href="{{ route('tweets.edit', $tweet) }}" class="inline-flex items-center px-3 py-1 bg-blue-100 hover:bg-blue-200 text-blue-700 text-sm font-medium rounded-lg transition duration-200">
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('tweets.destroy', $tweet) }}" onsubmit="return confirm('Are you sure you want to delete this tweet?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center px-3 py-1 bg-red-100 hover:bg-red-200 text-red-700 text-sm font-medium rounded-lg transition duration-200">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                @endauth
                            </div>
                            
                            <p class="text-gray-800 dark:text-gray-200 mb-4">{{ $tweet->content }}</p>
                            
                            <div class="flex items-center space-x-4">
                                @auth
                                    <form method="POST" action="{{ route('likes.toggle', $tweet) }}">
                                        @csrf
                                        <button type="submit" class="flex items-center space-x-2 px-3 py-1.5 rounded-lg transition duration-200 {{ $tweet->isLikedBy(auth()->user()) ? 'bg-red-50 text-red-600 hover:bg-red-100' : 'bg-gray-50 text-gray-600 hover:bg-gray-100 hover:text-red-500' }}">
                                            @if ($tweet->isLikedBy(auth()->user()))
                                                <svg class="w-5 h-5 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                                </svg>
                                            @else
                                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                                </svg>
                                            @endif
                                            <span class="font-medium">{{ $tweet->likes->count() }}</span>
                                        </button>
                                    </form>
                                @else
                                    <div class="flex items-center space-x-2 px-3 py-1.5 bg-gray-50 text-gray-600 rounded-lg">
                                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                        <span class="font-medium">{{ $tweet->likes->count() }}</span>
                                    </div>
                                @endauth
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 text-center text-gray-600 dark:text-gray-400">
                            No tweets yet. Be the first to post!
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <script>
        function updateCharCount() {
            const textarea = document.getElementById('content');
            const charCount = document.getElementById('charCount');
            const length = textarea.value.length;
            charCount.textContent = length + ' / 280';
            
            if (length > 280) {
                charCount.classList.add('text-red-500');
                charCount.classList.remove('text-gray-600');
            } else {
                charCount.classList.add('text-gray-600');
                charCount.classList.remove('text-red-500');
            }
        }
    </script>
</x-app-layout>
