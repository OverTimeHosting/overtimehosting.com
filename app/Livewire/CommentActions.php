<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Comment;

class CommentActions extends Component
{
    public $article;

    public function mount($article)
    {
        $this->article = $article;
    }

    public function upvote($commentId)
    {
        $comment = Comment::find($commentId);
        $comment->increment('rating');
    }

    public function downvote($commentId)
    {
        $comment = Comment::find($commentId);
        $comment->decrement('rating');
    }

    public function deleteComment($commentId)
    {
        Comment::destroy($commentId);
    }

    public function render()
    {
        return view('livewire.comment-actions', ['article' => $this->article]);
    }
}
