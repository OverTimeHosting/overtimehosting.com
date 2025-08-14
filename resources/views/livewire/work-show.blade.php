<div>
    <img src="{{ asset('storage/' . $work->image) }}" alt="{{ $work->title }}" class="w-full">
    <h1 class="text-2xl font-bold">{{ $work->title }}</h1>
    <p>{{ $work->description }}</p>
    <p><a href="{{ $work->link }}" class="text-blue-500" target="_blank">Visit Link</a></p>
    <div class="prose">
        @foreach(json_decode($work->body, true) as $block)
            @if ($block['type'] === 'text')
                <p>{{ $block['data']['content'] }}</p>
            @elseif ($block['type'] === 'image')
                <figure>
                    <img src="{{ asset('storage/' . $block['data']['image']) }}" alt="Image">
                    <figcaption>{{ $block['data']['caption'] }}</figcaption>
                </figure>
            @endif
        @endforeach
    </div>
    <p class="text-sm text-gray-500">Tag: {{ $work->tag->name }}</p>
</div>
