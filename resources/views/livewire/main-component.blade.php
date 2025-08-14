<section class="bg-white dark:bg-zinc-900 antialiased">
    <div class="max-w-screen-xl px-4 py-8 mx-auto lg:px-6 sm:py-16 lg:py-24">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-2 lg:gap-20">

            <!-- Featured Latest Article with Image -->
            @if($latestNews)
                <article class="rounded-lg border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-800 p-3 hover:shadow-md transition-shadow duration-300">
                    <a href="{{ route('news.show', $latestNews->id) }}" title="{{ $latestNews->title }}">
                        <img class="object-cover w-full rounded-lg" src="{{ $latestNews->news_logo ? asset('storage/' . $latestNews->bg_image) : 'default-image.jpg' }}" alt="featured image">
                    </a>

                    <div class="mt-5 space-y-3">
                        @foreach($latestNews->tags as $tag)
                            <span class="text-white text-xs font-medium inline-flex items-center px-2.5 py-0.5 rounded " style="background-color: {{ $tag->color }};">
                                    <i class="bx {{ $tag->boxicon }} mr-1"></i> {{ $tag->name }}
                                </span>
                        @endforeach

                        <h2 class="text-2xl font-bold leading-tight tracking-tight text-zinc-900 dark:text-white">
                            <a href="{{ route('news.show', $latestNews->id) }}" class="hover:underline" title="{{ $latestNews->title }}">
                                {{ $latestNews->title }}
                            </a>
                        </h2>

                        <div class="flex items-center gap-3">
                            <img class="w-8 h-8 rounded-full" src="{{ url($latestNews->author->profile_picture ?? 'default-author.png') }}" alt="{{ $latestNews->author->name }}">
                            <div class="text-md font-medium leading-tight text-zinc-900 dark:text-white">
                                <div>{{ $latestNews->author->name }}</div>
                                <div class="text-sm font-normal text-zinc-500 dark:text-zinc-400">
                                    Posted on {{ $latestNews->created_at->format('M d') }}
                                </div>
                            </div>
                        </div>


                        <p class="text-base font-normal text-zinc-500 dark:text-zinc-400">
                            {{ Str::limit($latestNews->description, 100) }}
                        </p>

                        <a href="{{ route('news.show', $latestNews->id) }}" class="inline-flex items-center text-base font-semibold leading-tight text-blue-600 hover:underline dark:text-blue-500">
                            Read more
                            <svg aria-hidden="true" class="w-4 h-4 ml-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                        </a>
                    </div>
                </article>
            @endif

            <!-- Recent Articles (Text Only) -->
            <div class="mx-auto max-w-screen-xl space-y-8 px-4 sm:px-6 lg:px-8">
                <div class="space-y-6">
                    @foreach($recentNews as $news)
                        <article class="rounded-lg border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-800 p-3 hover:shadow-md transition-shadow duration-300">
                            <!-- Tags -->
                            <div class="flex flex-wrap gap-2 mb-4">
                                @foreach($news->tags as $tag)
                                    <span class="text-white text-xs font-medium inline-flex items-center px-2.5 py-0.5 rounded" style="background-color: {{ $tag->color }};">
                                        <i class="bx {{ $tag->boxicon }} mr-1"></i> {{ $tag->name }}
                                    </span>
                                @endforeach
                            </div>

                            <!-- Title -->
                            <h2 class="text-xl font-bold leading-tight tracking-tight text-zinc-900 dark:text-white mb-1">
                                <a href="{{ route('news.show', $news->id) }}" class="hover:underline" title="{{ $news->title }}">
                                    {{ $news->title }}
                                </a>
                            </h2>

                            <!-- Description -->
                            <p class="text-sm font-normal text-zinc-500 dark:text-zinc-400 mb-4">
                                {{ Str::limit($news->description, 100) }}
                            </p>

                            <!-- Read More Link -->
                            <a href="{{ route('news.show', $news->id) }}" class="inline-flex items-center text-sm font-semibold leading-tight text-blue-600 hover:underline dark:text-blue-500">
                                Read more
                                <svg aria-hidden="true" class="w-4 h-4 ml-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>
