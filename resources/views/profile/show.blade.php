<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $user->name }}'s Profile
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <!-- User Stats -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-4">{{ $user->name }}</h3>
                    <div class="flex space-x-6 text-sm text-gray-600 dark:text-gray-400">
                        <div>
                            <span class="font-bold text-gray-900 dark:text-gray-100">{{ $totalTweets }}</span> Tweets
                        </div>
                        <div>
                            <span class="font-bold text-gray-900 dark:text-gray-100">{{ $totalLikes }}</span> Likes Received
                        </div>
                        <div>
                            <span class="font-bold text-gray-900 dark:text-gray-100">{{ $user->created_at->format('M Y') }}</span> Joined
                        </div>
                    </div>
                </div>
            </div>

            <!-- User's Tweets -->
            <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-4">Tweets</h3>
            <div class="space-y-4">
                @forelse ($tweets as $tweet)
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                            <div class="flex justify-between items-start mb-2">
                                <div class="flex items-center space-x-2">
                                    <span class="font-bold text-gray-900 dark:text-gray-100">{{ $tweet->user->name }}</span>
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
                            No tweets yet.
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                <a href="{{ route('tweets.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 font-medium rounded-lg transition duration-200">
                    ← Back to Home
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
