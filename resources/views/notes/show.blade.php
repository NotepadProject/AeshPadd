<x-app-layout title="{{ $activeNote->title ?: 'Untitled' }}">

    <div class="flex flex-1 overflow-hidden">

        {{-- Notes List --}}
        <div class="w-80 flex-shrink-0 border-r border-ink-100 flex flex-col overflow-hidden bg-white">
            <div class="px-5 py-4 border-b border-ink-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-ink-900">All Notes</h2>
                    <p class="text-xs text-ink-400">{{ $notes->count() }} note{{ $notes->count() !== 1 ? 's' : '' }}</p>
                </div>
                <a href="{{ route('notes.create') }}" class="text-ink-500 hover:text-ink-900 p-1.5 rounded-lg hover:bg-ink-100 transition-all">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                </a>
            </div>
            <div class="flex-1 overflow-y-auto p-3 space-y-2">
                @forelse($notes as $note)
                <a href="{{ route('notes.show', $note) }}"
                    class="note-card block {{ $activeNote->id === $note->id ? 'active' : '' }}">
                    <div class="flex items-start justify-between gap-2 mb-1.5">
                        <h3 class="text-sm font-semibold text-ink-900 truncate">{{ $note->title ?: 'Untitled' }}</h3>
                        <div class="flex items-center gap-1 flex-shrink-0">
                            @if($note->is_pinned)<svg class="w-3 h-3 text-ink-400" fill="currentColor" viewBox="0 0 24 24"><path d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>@endif
                            @if($note->is_favorite)<svg class="w-3 h-3 text-amber-400" fill="currentColor" viewBox="0 0 24 24"><path d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>@endif
                        </div>
                    </div>
                    <p class="text-xs text-ink-400 line-clamp-2">{{ Str::limit(strip_tags($note->content), 80) ?: 'No content' }}</p>
                    <div class="flex items-center gap-2 mt-2">
                        <span class="text-xs text-ink-300">{{ $note->updated_at->diffForHumans() }}</span>
                        @if($note->folder)<span class="text-xs bg-ink-100 text-ink-500 px-2 py-0.5 rounded-full">{{ $note->folder->name }}</span>@endif
                    </div>
                </a>
                @empty
                <div class="flex flex-col items-center justify-center py-16 text-center px-6">
                    <p class="text-sm text-ink-400">No notes yet</p>
                    <a href="{{ route('notes.create') }}" class="btn-primary text-xs py-2 px-4 mt-3">+ New note</a>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Editor --}}
        <div class="flex-1 flex flex-col overflow-hidden">
            @include('notes._editor', ['note' => $activeNote])
        </div>
    </div>
</x-app-layout>
