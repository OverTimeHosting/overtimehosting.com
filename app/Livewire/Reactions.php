<?php

namespace App\Livewire;

use App\Models\News;
use App\Models\Rating;
use App\Models\Setting;
use Livewire\Component;

class Reactions extends Component
{
    public $newsId;
    public $ratingType;
    public $reactionCounts = [];

    public function mount($newsId)
    {
        $this->newsId = $newsId;
        $this->ratingType = Setting::first()->rating_type ?? 'stars'; // Default to 'stars' if unset
        $this->loadReactionCounts();
    }

    public function rate($value)
    {
        $data = [
            'user_id' => auth()->id(),
            'news_id' => $this->newsId,
        ];

        if ($this->ratingType === 'stars') {
            $data['rating'] = $value;
        } else {
            $data['emoji_feedback'] = $value;
        }

        // Update or create rating/reaction based on `ratingType`
        Rating::updateOrCreate(
            ['user_id' => auth()->id(), 'news_id' => $this->newsId],
            $data
        );

        $this->loadReactionCounts(); // Refresh counts
    }

    private function loadReactionCounts()
    {
        if ($this->ratingType === 'stars') {
            $this->reactionCounts = Rating::where('news_id', $this->newsId)
                ->whereNotNull('rating')
                ->selectRaw('rating, count(*) as count')
                ->groupBy('rating')
                ->pluck('count', 'rating')
                ->toArray();
        } else {
            $this->reactionCounts = Rating::where('news_id', $this->newsId)
                ->whereNotNull('emoji_feedback')
                ->selectRaw('emoji_feedback, count(*) as count')
                ->groupBy('emoji_feedback')
                ->pluck('count', 'emoji_feedback')
                ->toArray();
        }
    }

    public function render()
    {
        return view('livewire.reactions', [
            'reactionCounts' => $this->reactionCounts,
        ]);
    }
}
