<div>
    <!-- Filter Section -->
    <div class="mb-6 flex flex-wrap gap-4">
        <form wire:submit.prevent="searchNews">
            <input
                type="text"
                wire:model="search"
                class="border rounded p-2"
                placeholder="Search news, tags, or categories..."
            />
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Search</button>
        </form>


        <select wire:model="category" class="px-4 py-2 border rounded focus:ring focus:ring-blue-300">
            <option value="">All Categories</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>

        <select wire:model="tag" class="px-4 py-2 border rounded focus:ring focus:ring-blue-300">
            <option value="">All Tags</option>
            @foreach($tags as $tag)
                <option value="{{ $tag->id }}">{{ $tag->name }}</option>
            @endforeach
        </select>
    </div>

    <!-- News Articles Section -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($news as $article)
            <div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
                <!-- News Title -->
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">
                    <a href="{{ route('news.show', $article->id) }}">{{ $article->title }}</a>
                </h2>

                <!-- Author and Date -->
                <div class="flex items-center mt-2">
                    <img class="w-8 h-8 rounded-full"
                         src="{{ url($article->author->profile_picture ?? 'default-author.png') }}"
                         alt="{{ $article->author->name }}">
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-700 dark:text-gray-400">
                            {{ $article->author->name }}
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-500">
                            {{ $article->created_at->format('M d, Y') }}
                        </p>
                    </div>
                </div>

                <!-- News Body Excerpt -->
                <p class="mt-3 text-sm text-gray-700 dark:text-gray-300">
                    {{ Str::limit($article->body, 150, '...') }}
                </p>

                <!-- Tags -->
                @if($article->tags)
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach($article->tags as $tag)
                            <span class="bg-{{ $tag->color }}-100 text-{{ $tag->color }}-800 text-xs font-medium inline-flex items-center px-2.5 py-0.5 rounded dark:bg-{{ $tag->color }}-900 dark:text-{{ $tag->color }}-300">
                                <i class="{{ $tag->boxicon }}"></i> {{ $tag->name }}
                            </span>
                        @endforeach
                    </div>
                @endif

                <!-- Read More Link -->
                <div class="mt-4">
                    <a href="{{ route('news.show', $article->id) }}"
                       class="text-blue-600 hover:underline dark:text-blue-400">
                        Read more
                    </a>
                </div>
            </div>
        @empty
            <p class="text-gray-500 dark:text-gray-400">No news articles found.</p>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $news->links() }}
    </div>
</div>
