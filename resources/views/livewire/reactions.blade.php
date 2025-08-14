<div>
    @if($ratingType === 'stars')
        {{-- Star Rating --}}
        <div class="rating-stars">
            @for($i = 1; $i <= 5; $i++)
                <button wire:click="rate({{ $i }})" class="text-yellow-500">
                    ★
                </button>
                <span>{{ $reactionCounts[$i] ?? 0 }}</span>
            @endfor
        </div>
    @else
        {{-- Emoji Reactions --}}
        <div class="rating-emojis flex items-center">
            <button wire:click="rate('like')" class="text-2xl">👍</button>
            <span>{{ $reactionCounts['like'] ?? 0 }}</span>
            <button wire:click="rate('heart')" class="text-2xl">❤️</button>
            <span>{{ $reactionCounts['heart'] ?? 0 }}</span>
            <button wire:click="rate('laugh')" class="text-2xl">😂</button>
            <span>{{ $reactionCounts['laugh'] ?? 0 }}</span>
            <button wire:click="rate('sad')" class="text-2xl">😢</button>
            <span>{{ $reactionCounts['sad'] ?? 0 }}</span>
            <button wire:click="rate('angry')" class="text-2xl">😡</button>
            <span>{{ $reactionCounts['angry'] ?? 0 }}</span>
        </div>
    @endif
</div>
