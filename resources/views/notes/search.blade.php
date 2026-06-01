<x-app-layout title="Search">

    <div class="flex flex-1 overflow-hidden">
        <div class="w-80 flex-shrink-0 border-r border-ink-100 flex flex-col overflow-hidden bg-white">
            <div class="px-5 py-4 border-b border-ink-100">
                <h2 class="text-base font-bold text-ink-900">Search results</h2>
                <p class="text-xs text-ink-400">
                    @if(request('q'))
                        {{ $notes->count() }} result{{ $notes->count() !== 1 ? 's' : '' }} for "{{ request('q') }}"
                    @else
                        Enter a search term
                    @endif
                </p>
            </div>
            <div class="flex-1 overflow-y-auto p-3 space-y-2">
                @forelse($notes as $note)
                <a href="{{ route('notes.show', $note) }}" class="note-card block">
                    <h3 class="text-sm font-semibold text-ink-900 truncate mb-1">{{ $note->title ?: 'Untitled' }}</h3>
                    <p class="text-xs text-ink-400 line-clamp-2">{{ Str::limit(strip_tags($note->content), 100) ?: 'No content' }}</p>
                    <span class="text-xs text-ink-300 mt-2 block">{{ $note->updated_at->diffForHumans() }}</span>
                </a>
                @empty
                <div class="flex flex-col items-center justify-center py-16 text-center px-6">
                    <div class="w-16 h-16 bg-ink-50 rounded-3xl flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-ink-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-ink-700 mb-1">No results found</h3>
                    <p class="text-xs text-ink-400">Try a different search term</p>
                </div>
                @endforelse
            </div>
        </div>
        <div class="flex-1 grid-bg flex items-center justify-center">
            <div class="text-center max-w-sm">
                <div class="w-20 h-20 bg-white rounded-3xl flex items-center justify-center mx-auto mb-5 shadow-soft border border-ink-100">
                    <svg class="w-9 h-9 text-ink-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-ink-700 mb-2">Search Notes</h3>
                <p class="text-sm text-ink-400">Select a result to open it.</p>
            </div>
        </div>
    </div>
</x-app-layout>
