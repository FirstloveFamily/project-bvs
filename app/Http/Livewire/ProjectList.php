<?php

namespace App\Http\Livewire;

use App\Models\Project;
use Livewire\Component;

class ProjectList extends Component
{
    public $projects;

    public function mount()
    {
        $this->projects = Project::orderByDesc('created_at')->get();
    }

    public function render()
    {
        return view('livewire.project-list');
    }
}
