<?php

namespace App\Livewire;

use App\Models\Work;
use Livewire\Component;

class WorkIndex extends Component
{
    public function render()
    {
        return view('livewire.work-index', [
            'works' => Work::with('tag')->latest()->get(),
        ])->layout('layouts.main'); // Correct layout path
    }
}
