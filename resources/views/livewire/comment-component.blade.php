<div>
    <!-- Add Comment Form -->
    <form wire:submit.prevent="addComment">
        <textarea wire:model="text" placeholder="Add a comment..." required></textarea>
        <button type="submit">Submit</button>
        @error('text') <span class="error">{{ $message }}</span> @enderror
    </form>

    <!-- List of Comments -->
    <ul>
        @foreach ($comments as $comment)
            <li>
                <div>
                    <strong>{{ $comment->user->name }}</strong>
                    @if ($comment->verified_purchase)
                        <span class="verified-badge">Verified Purchase</span>
                    @endif
                </div>
                <p>{{ $comment->text }}</p>
                <button wire:click="markHelpful({{ $comment->id }})">
                    Helpful ({{ $comment->helpful_count }})
                </button>
            </li>
        @endforeach
    </ul>
</div>
