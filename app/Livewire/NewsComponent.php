<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\News;
use App\Models\Category;
use App\Models\Tag;

class NewsComponent extends Component
{
    use WithPagination;

    public $search = '';
    public ?int $category = null;
    public ?int $tag = null;

    protected $queryString = ['search', 'category', 'tag'];

    public function updatingCategory()
    {
        $this->resetPage();
    }

    public function updatingTag()
    {
        $this->resetPage();
    }

    public function searchNews()
    {
        $this->resetPage(); // Reset pagination when a new search is performed
    }




    public function render()
    {
        $query = News::query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'LIKE', '%' . $this->search . '%')
                    ->orWhere('description', 'LIKE', '%' . $this->search . '%')
                    ->orWhere('body', 'LIKE', '%' . $this->search . '%')
                    ->orWhereHas('tags', function ($query) {
                        $query->where('name', 'LIKE', '%' . $this->search . '%');
                    })
                    ->orWhereHas('category', function ($query) {
                        $query->where('name', 'LIKE', '%' . $this->search . '%');
                    });
            });
        }

        $news = $query->with(['tags', 'category'])->paginate(10);

        return view('livewire.news-component', [
            'news' => $news,
            'categories' => Category::all(),
            'tags' => Tag::all(),
        ]);
    }

}
