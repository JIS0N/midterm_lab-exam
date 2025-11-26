<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Tweet') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                    <form method="POST" action="{{ route('tweets.update', $tweet) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label for="content" class="block text-gray-700 dark:text-gray-200 text-sm font-bold mb-2">
                                Edit your tweet
                            </label>
                            <textarea 
                                name="content" 
                                id="content" 
                                rows="3" 
                                maxlength="280"
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border-gray-300 dark:border-gray-600 leading-tight focus:outline-none focus:shadow-outline @error('content') border-red-500 @enderror"
                                required
                                oninput="updateCharCount()"
                            >{{ old('content', $tweet->content) }}</textarea>
                            <div class="flex justify-between items-center mt-2">
                                <span id="charCount" class="text-sm text-gray-600 dark:text-gray-400">{{ strlen($tweet->content) }} / 280</span>
                                @error('content')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <a href="{{ route('tweets.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 font-medium rounded-lg transition duration-200">
                                Cancel
                            </a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-6 rounded-lg transition duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                Update Tweet
                            </button>
                        </div>
                    </form>
                </div>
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
        
        // Initialize character count on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateCharCount();
        });
    </script>
</x-app-layout>
