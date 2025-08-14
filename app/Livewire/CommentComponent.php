<?php

namespace App\Livewire;

use App\Models\Comment;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class CommentComponent extends Component
{
    public $newsId;
    public $text;
    public $helpfulCount;

    protected $rules = [
        'text' => 'required|max:500',
    ];

    public function addComment() {
        $this->validate();

        Comment::create([
            'user_id' => Auth::id(),
            'news_id' => $this->newsId,
            'text' => $this->text,
            'verified_purchase' => $this->isVerified(),
        ]);

        $this->reset('text');  // Clear the input after submission
        $this->emit('commentAdded');  // Emit event to update comments
    }

    public function markHelpful($commentId) {
        $comment = Comment::find($commentId);
        $comment->increment('helpful_count');
        $this->emit('commentMarkedHelpful');
    }

    private function isVerified() {
        // Implement verification check logic here
        return true;
    }

    public function render() {
        return view('livewire.comment-component', [
            'comments' => Comment::where('news_id', $this->newsId)->latest()->get()
        ]);
    }
}
