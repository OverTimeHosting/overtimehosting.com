<section class="bg-white dark:bg-zinc-900">
    <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
        <div class="mx-auto max-w-screen-sm text-center mb-8 lg:mb-16">
            <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-zinc-900 dark:text-white">Our Team</h2>
            <p class="font-light text-zinc-500 lg:mb-16 sm:text-xl dark:text-zinc-400">Meet our talented team driving our vision forward.</p>
        </div>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @forelse ($teamMembers as $member)
                <div class="bg-white rounded-lg border border-zinc-200 shadow-sm dark:bg-zinc-800 dark:border-zinc-700">
                    @if ($member->photo)
                        <img class="p-4 w-full rounded-lg" src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->name }}">
                    @endif
                    <div class="px-5 pb-5">
                        <h3 class="text-xl font-bold tracking-tight text-zinc-900 dark:text-white">
                            {{ $member->name }}
                        </h3>
                        <span class="text-zinc-500">{{ $member->role }}</span>
                        <p class="mt-3 mb-4 font-light text-zinc-500 dark:text-zinc-400">
                            {{ $member->bio ?? 'No bio available' }}
                        </p>
                        <ul class="flex space-x-4 sm:mt-0">
                            {{-- Social Media Links --}}
                            @foreach ($member->social_links ?? [] as $link)
                                <li>
                                    <a href="{{ $link['url'] }}" target="_blank" class="text-zinc-500 hover:text-zinc-900 dark:hover:text-white">
                                        {!! $link['icon'] !!}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @empty
                <p class="text-zinc-500 dark:text-zinc-400">No team members to display.</p>
            @endforelse
        </div>
    </div>
</section>
