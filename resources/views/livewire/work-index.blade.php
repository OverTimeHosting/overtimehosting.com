<div class="grid grid-cols-3 gap-4">
    @foreach ($works as $work)
        <div class="border p-4">
            <img src="{{ asset('storage/' . $work->image) }}" alt="{{ $work->title }}" class="w-full">
            <h2 class="text-lg font-bold">{{ $work->title }}</h2>
            <p>{{ $work->description }}</p>
            <a href="{{ route('work.show', $work->id) }}" class="text-blue-500">View More</a>
        </div>
    @endforeach
</div>
