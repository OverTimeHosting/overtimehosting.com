<?php

namespace App\Livewire;

use App\Models\News;
use Livewire\Component;

class MainComponent extends Component
{
    public $latestNews;
    public $recentNews;

    public function mount()
    {
        $this->recentNews = News::all()->each(function ($news) {
            // Check if `tags` is JSON; decode it if it is.
            if (is_string($news->tags)) {
                // Decode if JSON, else split by commas.
                $news->tags = json_decode($news->tags, true) ?: explode(',', $news->tags);
            }

            // If tags are still not an array, make them an empty array
            $news->tags = is_array($news->tags) ? $news->tags : [];
        });

        // Get the latest news article
        $this->latestNews = News::latest()->first();

        // Get the next 3 most recent articles after the latest
        $this->recentNews = News::latest()
            ->skip(1)  // Skip the latest news since it's already displayed
            ->take(3)
            ->get();
    }

    public function render()
    {
        return view('livewire.main-component', [
            'latestNews' => $this->latestNews,
            'recentNews' => $this->recentNews,
        ]);
    }
}
