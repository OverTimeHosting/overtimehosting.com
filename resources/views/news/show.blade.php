{{-- resources/views/livewire/show-page.blade.php --}}
@extends('layouts.main')

@section('content')

    @include('layouts.nav')


    <main class="pb-16 lg:pb-24 bg-white dark:bg-zinc-900 antialiased">
        <header class="bg-[url({{ $article->bg_image ? asset('storage/' . $article->bg_image) : 'default-image.jpg' }})] w-full h-[460px] xl:h-[537px] bg-no-repeat bg-cover bg-center bg-blend-darken relative">
            <div class="absolute top-0 left-0 w-full h-full bg-black bg-opacity-50"></div>
            <div class="absolute top-20 left-1/2 px-4 mx-auto w-full max-w-screen-xl -translate-x-1/2 xl:top-1/2 xl:-translate-y-1/2 xl:px-0">
                <h1 class="mb-4 max-w-4xl text-2xl font-extrabold leading-none text-white sm:text-3xl lg:text-4xl">{{ ($article->title) }}</h1>
                <p class="text-lg font-normal text-zinc-300">{{ ($article->description) }}</p>
            </div>
        </header>
        <div class="flex relative z-20 justify-between p-6 -m-36 mx-4 max-w-screen-xl bg-white dark:bg-zinc-800 rounded xl:-m-32 xl:p-9 xl:mx-auto">
            <div class="hidden mb-6 xl:block lg:w-52">
                <div class="sticky top-6">
                    <aside aria-labelledby="reactions-label" class="mb-2">
                        <h3 id="reactions-label" class="sr-only">Reactions</h3>
                        <div class="flex items-center justify-between mb-2">
                            <!-- Like Reaction Button -->
                            <button type="button" class="reaction-button py-2 px-3 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800"
                                    data-reaction="like" data-news-id="{{ $news->id }}">
                                <svg aria-hidden="true" class="h-6 mb-1" viewBox="0 0 24 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <!-- SVG path here -->
                                </svg>
                                <span class="text-zinc-500 dark:text-zinc-400 text-sm font-medium">
                                    {{ $news->rating->where('emoji_feedback', 'like')->count() }}
                                </span>
                            </button>
                            <!-- Heart Reaction Button -->
                            <button type="button" class="reaction-button py-2 px-3 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800"
                                    data-reaction="heart" data-news-id="{{ $news->id }}">
                                <svg aria-hidden="true" class="h-6 mb-1" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <!-- SVG path here -->
                                </svg>
                                <span class="text-zinc-500 dark:text-zinc-400 text-sm font-medium">
                                    {{ $news->rating->where('emoji_feedback', 'heart')->count() }}
                                </span>
                            </button>
                            <!-- Update for all other reactions similarly -->


                            <!-- Clap Reaction Button -->
                            <button type="button" class="reaction-button py-2 px-3 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800"
                                    data-reaction="clap" data-news-id="{{ $news->id }}">
                                <svg aria-hidden="true" class="h-6 mb-1" viewBox="0 0 25 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <!-- SVG path here -->
                                </svg>
                                <span class="text-zinc-500 text-sm font-medium dark:text-zinc-400">{{ $news->rating->where('type', 'like')->count() }}</span>
                            </button>

                            <!-- Laugh Reaction Button -->
                            <button type="button" class="reaction-button py-2 px-3 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800"
                                    data-reaction="laugh" data-news-id="{{ $news->id }}">
                                <svg aria-hidden="true" class="h-6 mb-1" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <!-- SVG path here -->
                                </svg>
                                <span class="text-zinc-500 text-sm font-medium dark:text-zinc-400">{{ $news->rating->where('type', 'like')->count() }}</span>
                            </button>
                        </div>

                        <!-- Additional Row for Other Reactions -->
                        <div class="flex items-center justify-between">
                            <!-- Thumbs Up Reaction Button -->
                            <button type="button" class="reaction-button py-2 px-3 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800"
                                    data-reaction="thumbs-up" data-news-id="{{ $news->id }}">
                                <svg aria-hidden="true" class="h-6 mb-1" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <!-- SVG path here -->
                                </svg>
                                <span class="text-zinc-500 text-sm font-medium dark:text-zinc-400">{{ $news->rating->where('type', 'like')->count() }}</span>
                            </button>

                            <!-- Surprised Reaction Button -->
                            <button type="button" class="reaction-button py-2 px-3 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800"
                                    data-reaction="surprised" data-news-id="{{ $news->id }}">
                                <svg aria-hidden="true" class="h-6 mb-1" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <!-- SVG path here -->
                                </svg>
                                <span class="text-zinc-500 text-sm font-medium dark:text-zinc-400">{{ $news->rating->where('type', 'like')->count() }}</span>
                            </button>

                            <!-- Angry Reaction Button -->
                            <button type="button" class="reaction-button py-2 px-3 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800"
                                    data-reaction="angry" data-news-id="{{ $news->id }}">
                                <svg aria-hidden="true" class="h-6 mb-1" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <!-- SVG path here -->
                                </svg>
                                <span class="text-zinc-500 text-sm font-medium dark:text-zinc-400">{{ $news->rating->where('type', 'like')->count() }}</span>
                            </button>

                            <!-- Sad Reaction Button -->
                            <button type="button" class="reaction-button py-2 px-3 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800"
                                    data-reaction="sad" data-news-id="{{ $news->id }}">
                                <svg aria-hidden="true" class="h-6 mb-1" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <!-- SVG path here -->
                                </svg>
                                <span class="text-zinc-500 text-sm font-medium dark:text-zinc-400">{{ $news->rating->where('type', 'like')->count() }}</span>
                            </button>
                        </div>
                    </aside>
                    <aside aria-labelledby="categories-label">
                        <h3 id="categories-label" class="sr-only">Categories</h3>
                        <nav class="p-6 mb-6 font-medium text-zinc-500 rounded-lg border border-zinc-200 dark:border-zinc-700 dark:text-zinc-400">
                            <ul class="mb-6 space-y-4">
                                <li>
                                    <a href="{{ route('home') }}" class="flex items-center text-blue-600 dark:text-blue-500">
                                        <svg class="mr-2 h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z"/>
                                        </svg>
                                        Home
                                    </a>
                                </li>
                                @foreach ($categories as $category)
                                    <li>
                                        <a href="{{ route('category.show', $category->id) }}" class="flex items-center hover:text-blue-600 dark:hover:text-blue-500">
                                            <svg class="mr-2 h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm0 16a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Z"/>
                                            </svg>
                                            {{ $category->name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </nav>
                    </aside>
                </div>
            </div>
            <article class="mx-auto w-full max-w-2xl format format-sm sm:format-base lg:format-lg format-blue dark:format-invert">
                <div class="flex justify-between items-center">
                    <aside aria-label="Share social media">
                        <a href="#"
                           class="inline-flex items-center py-2 px-3 mr-2 text-xs font-medium text-zinc-900 no-underline bg-white rounded-lg border border-zinc-200 focus:outline-none hover:bg-zinc-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-zinc-200 dark:focus:ring-zinc-700 dark:bg-zinc-800 dark:text-zinc-400 dark:border-zinc-600 dark:hover:text-white dark:hover:bg-zinc-700">
                            <svg class="mr-2 w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 8 19">
                                <path fill-rule="evenodd" d="M6.135 3H8V0H6.135a4.147 4.147 0 0 0-4.142 4.142V6H0v3h2v9.938h3V9h2.021l.592-3H5V3.591A.6.6 0 0 1 5.592 3h.543Z" clip-rule="evenodd"/>
                            </svg>
                            Share</a>
                        <a href="#"
                           class="inline-flex items-center py-2 px-3 mr-2 text-xs font-medium text-zinc-900 no-underline bg-white rounded-lg border border-zinc-200 focus:outline-none hover:bg-zinc-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-zinc-200 dark:focus:ring-zinc-700 dark:bg-zinc-800 dark:text-zinc-400 dark:border-zinc-600 dark:hover:text-white dark:hover:bg-zinc-700">
                            <svg class="mr-2 w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                <path fill="currentColor" d="M12.186 8.672 18.743.947h-2.927l-5.005 5.9-4.44-5.9H0l7.434 9.876-6.986 8.23h2.927l5.434-6.4 4.82 6.4H20L12.186 8.672Zm-2.267 2.671L8.544 9.515 3.2 2.42h2.2l4.312 5.719 1.375 1.828 5.731 7.613h-2.2l-4.699-6.237Z"/>
                            </svg>
                            Tweet</a>
                        <a href="#"
                           class="inline-flex items-center py-2 px-3 text-xs font-medium text-zinc-900 no-underline bg-white rounded-lg border border-zinc-200 focus:outline-none hover:bg-zinc-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-zinc-200 dark:focus:ring-zinc-700 dark:bg-zinc-800 dark:text-zinc-400 dark:border-zinc-600 dark:hover:text-white dark:hover:bg-zinc-700">
                            <svg class="mr-2 w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 19 19">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.013 7.962a3.519 3.519 0 0 0-4.975 0l-3.554 3.554a3.518 3.518 0 0 0 4.975 4.975l.461-.46m-.461-4.515a3.518 3.518 0 0 0 4.975 0l3.553-3.554a3.518 3.518 0 0 0-4.974-4.975L10.3 3.7"/>
                            </svg>
                            Copy link</a>
                    </aside>
                    <button data-tooltip-target="tooltip-save" class="inline-flex items-center p-2 text-sm font-medium text-center text-zinc-500 bg-white rounded-lg hover:bg-zinc-100 focus:ring-4 focus:outline-none dark:text-zinc-400 focus:ring-zinc-50 dark:bg-zinc-900 dark:hover:bg-zinc-700 dark:focus:ring-zinc-600" type="button">
                        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m13 19-6-5-6 5V2a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v17Z"/>
                        </svg>
                    </button>
                    <div id="tooltip-save" role="tooltip" class="inline-block absolute invisible z-10 py-2 px-3 text-sm font-medium text-white bg-zinc-900 rounded-lg shadow-sm opacity-0 transition-opacity duration-300 tooltip dark:bg-zinc-700">
                        Save this article
                        <div class="tooltip-arrow" data-popper-arrow></div>
                    </div>
                </div>

                <div class="">{!! ($article->body) !!}</div>

                <div class="comments-section mt-8">
                    @foreach($article->comments as $comment)
                        <article class="p-4 lg:p-6 mb-6 text-base bg-white border border-zinc-100 dark:border-zinc-700 rounded-lg dark:bg-zinc-800">
                            <div class="flex">
                                <!-- Upvote / Downvote -->
                                <div class="mr-4">
                                    <div class="rounded-lg bg-zinc-100 w-9 flex flex-col items-center justify-center font-medium dark:bg-zinc-700">
                                        <button type="button" wire:click="upvote({{ $comment->id }})" class="text-zinc-500 dark:text-zinc-400 py-1 dark:hover:bg-zinc-600 rounded-t-lg hover:bg-zinc-200">
                                            +
                                        </button>
                                        <span class="text-zinc-900 font-m py-1 px-2 lg:px-0 text-xs lg:text-sm dark:text-white">
                                    {{ $comment->rating }}
                                </span>
                                        <button type="button" wire:click="downvote({{ $comment->id }})" class="text-zinc-500 dark:text-zinc-400 py-1 dark:hover:bg-zinc-600 rounded-b-lg hover:bg-zinc-200">
                                            -
                                        </button>
                                    </div>
                                </div>

                                <div class="w-full">
                                    <footer class="flex justify-between items-center mb-2">
                                        <p class="font-semibold text-sm text-zinc-900 dark:text-white">
                                            {{ $comment->user->name }}
                                        </p>
                                        @if(auth()->user()->isAdmin())
                                            <button wire:click="deleteComment({{ $comment->id }})" class="text-red-500 hover:underline">Delete</button>
                                        @endif
                                    </footer>
                                    <p class="text-zinc-500 dark:text-zinc-400">{{ $comment->body }}</p>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

            </article>
            <aside class="hidden lg:block lg:w-72" aria-labelledby="sidebar-label">
                <div class="sticky top-6">
                    <h3 id="sidebar-label" class="sr-only">Sidebar</h3>

                    <div class="p-6 mb-6 text-zinc-500 rounded-lg border border-zinc-200 dark:border-zinc-700 dark:text-zinc-400">
                        <a href="#" class="flex items-center mb-4">
                            <div class="mr-3 shrink-0">
                                <img class="mt-1 w-8 h-8 rounded-full"
                                     src="{{ url($author->profile_picture) }}"
                                     alt="{{ $author->name }}">
                            </div>
                            <div class="mr-3">
                                <span class="block font-medium text-zinc-900 dark:text-white">{{ $author->name }}</span>
                                <span class="text-sm">{{ $author->followers_count ?? 0 }} followers</span>
                            </div>
                        </a>
                        <p class="mb-4 text-sm text-zinc-500 dark:text-zinc-400">{{ $author->bio }}</p>
                        <dl class="mb-5">
                            <dt class="mb-2 text-sm font-bold text-zinc-900 uppercase dark:text-white">Discord Username</dt>
                            <dd class="mb-3 text-sm text-zinc-500 dark:text-zinc-400">{{ $author->discord_handle }}</dd>
                            <dt class="mb-2 text-sm font-bold text-zinc-900 uppercase dark:text-white">Joined</dt>
                            <dd class="text-sm text-zinc-500 dark:text-zinc-400">{{ $author->created_at->format('M d, Y') }}</dd>
                        </dl>
                        <button type="button" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800 w-full">Follow</button>
                    </div>



                    <div class="p-6 mb-6 font-medium text-zinc-500 rounded-lg border border-zinc-200 dark:border-zinc-700 dark:text-zinc-400">
                        <form class="mb-6">
                            <label for="default-search"
                                   class="mb-2 text-sm font-medium text-zinc-900 sr-only dark:text-zinc-300">Search</label>
                            <div class="relative">
                                <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                                    <svg class="w-4 h-4 text-zinc-500 dark:text-zinc-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                                    </svg>
                                </div>
                                <input type="search" id="default-search"
                                       class="block py-2.5 pl-9 w-full text-sm text-zinc-900 bg-zinc-50 rounded-lg border border-zinc-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-zinc-700 dark:border-zinc-600 dark:placeholder-zinc-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                       placeholder="Search..." required>
                            </div>
                        </form>
                        <h4 class="mb-6 font-bold text-zinc-900 uppercase dark:text-white">Recommended topics</h4>
                        <div class="flex flex-wrap">
                            <a href="#"
                               class="bg-blue-100 text-blue-800 text-sm font-medium mr-3 px-2.5 py-0.5 rounded dark:bg-blue-200 dark:text-blue-800 mb-3">Technology</a>
                            <a href="#"
                               class="bg-blue-100 text-blue-800 text-sm font-medium mr-3 px-2.5 py-0.5 rounded dark:bg-blue-200 dark:text-blue-800 mb-3">Money</a>
                            <a href="#"
                               class="bg-blue-100 text-blue-800 text-sm font-medium mr-3 px-2.5 py-0.5 rounded dark:bg-blue-200 dark:text-blue-800 mb-3">Art</a>
                            <a href="#"
                               class="bg-blue-100 text-blue-800 text-sm font-medium mr-3 px-2.5 py-0.5 rounded dark:bg-blue-200 dark:text-blue-800 mb-3">Productivity</a>
                            <a href="#"
                               class="bg-blue-100 text-blue-800 text-sm font-medium mr-3 px-2.5 py-0.5 rounded dark:bg-blue-200 dark:text-blue-800 mb-3">Psychology</a>
                            <a href="#"
                               class="bg-blue-100 text-blue-800 text-sm font-medium mr-3 px-2.5 py-0.5 rounded dark:bg-blue-200 dark:text-blue-800 mb-3">Design</a>
                            <a href="#"
                               class="bg-blue-100 text-blue-800 text-sm font-medium mr-3 px-2.5 py-0.5 rounded dark:bg-blue-200 dark:text-blue-800">Mindfulness</a>
                        </div>
                    </div>
                    <div
                        class="p-6 font-medium text-zinc-500 bg-zinc-50 rounded-lg border border-zinc-200 dark:bg-zinc-800 dark:border-zinc-700 dark:text-zinc-400">
                        <h4 class="mb-6 font-bold text-zinc-900 uppercase dark:text-white">Who to follow</h4>
                        <ul class="space-y-4 text-zinc-500 dark:text-zinc-400">
                            <li class="flex justify-between items-start">
                                <div class="mr-3 shrink-0">
                                    <img class="mt-1 w-6 h-6 rounded-full"
                                         src="https://flowbite.com/docs/images/people/profile-picture-3.jpg"
                                         alt="Bonnie Green">
                                </div>
                                <div class="mr-3">
                                    <span class="block font-medium text-zinc-900 dark:text-white">Bonnie Green</span>
                                    <span class="text-sm font-normal">Web developer at Facebook</span>
                                </div>
                                <div>
                                    <button type="button"
                                            class="py-2 px-3 text-sm font-medium text-zinc-900 bg-white rounded-lg border border-zinc-200 focus:outline-none hover:bg-zinc-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-zinc-200 dark:focus:ring-zinc-700 dark:bg-zinc-800 dark:text-zinc-400 dark:border-zinc-600 dark:hover:text-white dark:hover:bg-zinc-700">Follow</button>
                                </div>
                            </li>
                            <li class="flex justify-between items-start">
                                <div class="mr-3 shrink-0">
                                    <img class="mt-1 w-6 h-6 rounded-full"
                                         src="https://flowbite.com/docs/images/people/profile-picture-2.jpg" alt="Jese Leos">
                                </div>
                                <div class="mr-3">
                                    <span class="block font-medium text-zinc-900 dark:text-white">Jese Leos</span>
                                    <span class="text-sm font-normal">Enginner at Alphabet Inc.</span>
                                </div>
                                <div>
                                    <button type="button"
                                            class="py-2 px-3 text-sm font-medium text-zinc-900 bg-white rounded-lg border border-zinc-200 focus:outline-none hover:bg-zinc-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-zinc-200 dark:focus:ring-zinc-700 dark:bg-zinc-800 dark:text-zinc-400 dark:border-zinc-600 dark:hover:text-white dark:hover:bg-zinc-700">Follow</button>
                                </div>
                            </li>
                            <li class="flex justify-between items-start">
                                <div class="mr-3 shrink-0">
                                    <img class="mt-1 w-6 h-6 rounded-full"
                                         src="https://flowbite.com/docs/images/people/profile-picture-5.jpg"
                                         alt="Paul Livingston">
                                </div>
                                <div class="mr-3">
                                    <span class="block font-medium text-zinc-900 dark:text-white">Paul Livingston</span>
                                    <span class="text-sm font-normal">Figma designer at Adobe Inc.</span>
                                </div>
                                <div>
                                    <button type="button"
                                            class="py-2 px-3 text-sm font-medium text-zinc-900 bg-white rounded-lg border border-zinc-200 focus:outline-none hover:bg-zinc-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-zinc-200 dark:focus:ring-zinc-700 dark:bg-zinc-800 dark:text-zinc-400 dark:border-zinc-600 dark:hover:text-white dark:hover:bg-zinc-700">Follow</button>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </aside>
        </div>
    </main>

    <aside class="py-8 lg:py-24 bg-zinc-50 dark:bg-zinc-900 antialiased">

    </aside>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const reactionButtons = document.querySelectorAll('.reaction-button');

            reactionButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const reactionType = button.getAttribute('data-reaction');
                    const newsId = button.getAttribute('data-news-id');

                    fetch(`/news/${newsId}/react`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ reaction: reactionType })
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Update the count on the button
                                const countSpan = button.querySelector('span');
                                countSpan.textContent = data.newCount;
                            } else {
                                alert(data.message || 'Error recording reaction');
                            }
                        })
                        .catch(error => console.error('Error:', error));
                });
            });
        });

    </script>



    @include('layouts.footer')

@endsection
