<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class NoteSearch extends Component
{
    public string $search = '';

    public function render()
    {
        $notes = Auth::user()->notes()
            ->whereNull('deleted_at')
            ->where('is_archived', false)
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('title', 'like', '%' . $this->search . '%')
                      ->orWhere('content', 'like', '%' . $this->search . '%');
                });
            })
            ->latest('updated_at')
            ->get();

        return view('livewire.note-search', compact('notes'));
    }
}
