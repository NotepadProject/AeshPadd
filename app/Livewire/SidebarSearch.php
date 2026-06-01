<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class SidebarSearch extends Component
{
    public string $search = '';
    public bool $isOpen = false;

    public function updatedSearch(): void
    {
        $this->isOpen = strlen($this->search) > 0;
    }

    public function clear(): void
    {
        $this->search = '';
        $this->isOpen = false;
    }

    public function render()
    {
        $results = collect();

        if (strlen($this->search) >= 1) {
            $results = Auth::user()->notes()
                ->whereNull('deleted_at')
                ->where('is_archived', false)
                ->where(function ($q) {
                    $q->where('title', 'like', '%' . $this->search . '%')
                      ->orWhere('content', 'like', '%' . $this->search . '%');
                })
                ->latest('updated_at')
                ->take(8)
                ->get();

            $this->isOpen = true;
        }

        return view('livewire.sidebar-search', compact('results'));
    }
}
