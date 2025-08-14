<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\News;  // Assuming this is the model for your news articles
use App\Models\Category;     // Assuming you have categories set up

class NewsSearch extends Component
{
    public $categories;
    public $selectedCategory = '';
    public $searchTerm = '';

    // Mount function to set initial values
    public function mount()
    {
        $this->categories = Category::all();  // Retrieve all categories
    }

    // Livewire lifecycle hook to update the list based on search criteria
    public function updatingSearchTerm()
    {
        $this->resetPage();
    }

    public function render()
    {
        $newsArticles = NewsArticle::query()
            ->when($this->selectedCategory, function($query) {
                $query->where('category_id', $this->selectedCategory);
            })
            ->when($this->searchTerm, function($query) {
                $query->where('title', 'like', '%'.$this->searchTerm.'%')
                    ->orWhere('tags', 'like', '%'.$this->searchTerm.'%');
            })
            ->get();  // Retrieves all articles based on search filters

        return view('livewire.news-search', [
            'newsArticles' => $newsArticles,
        ]);
    }
}
