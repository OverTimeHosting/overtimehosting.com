<?php

namespace App\Livewire;

use App\Models\TeamMember; // Adjust this namespace if needed
use Livewire\Component;


class TeamMembers extends Component
{
    public function render()
    {
        return view('livewire.team-members', [
            'teamMembers' => TeamMember::all(), // Fetch all team members
        ]);
    }
}
