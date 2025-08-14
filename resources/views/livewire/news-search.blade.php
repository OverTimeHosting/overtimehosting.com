<div class="flex justify-between px-4 mx-auto max-w-screen-xl">
    <!-- Category Dropdown -->
    <div class="lg:w-1/4">
        <select wire:model="selectedCategory" class="p-2 bg-white border border-gray-300 rounded dark:bg-gray-800 dark:border-gray-700 dark:text-white">
            <option value="">All Categories</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <!-- Search Input -->
    <div class="lg:w-1/2">
        <input
            wire:model="searchTerm"
            type="text"
            class="w-full p-2 bg-white border border-gray-300 rounded dark:bg-gray-800 dark:border-gray-700 dark:text-white"
            placeholder="Search for news articles or tags..."
        >
    </div>
</div>

<!-- News Articles List -->
<div class="grid grid-cols-1 gap-4 mt-4 lg:grid-cols-2 xl:grid-cols-3">
    @foreach($newsArticles as $article)
        <div class="p-4 bg-white border border-gray-200 rounded-lg dark:bg-gray-800 dark:border-gray-700">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $article->title }}</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $article->excerpt }}</p>
            <div class="text-xs text-primary-600 dark:text-primary-400">{{ $article->category->name }}</div>
        </div>
    @endforeach
</div>
