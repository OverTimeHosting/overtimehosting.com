<?php

namespace App\Livewire;

use App\Models\Work;
use Livewire\Component;

class WorkShow extends Component
{
    public Work $work;

    public function mount(Work $work)
    {
        $this->work = $work;
    }

    public function render()
    {
        return view('livewire.work-show', [
            'works' => Work::with('tag')->latest()->get(),
        ])->layout('components.layouts.app'); // Correct layout path
    }
}
