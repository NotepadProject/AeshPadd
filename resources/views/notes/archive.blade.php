<x-app-layout title="Archive">

    <div class="flex flex-1 overflow-hidden">
        <div class="w-80 flex-shrink-0 border-r border-ink-100 flex flex-col overflow-hidden bg-white">
            <div class="px-5 py-4 border-b border-ink-100">
                <div class="flex items-center gap-2 mb-0.5">
                    <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                    </svg>
                    <h2 class="text-base font-bold text-ink-900">Archive</h2>
                </div>
                <p class="text-xs text-ink-400">{{ $notes->count() }} archived note{{ $notes->count() !== 1 ? 's' : '' }}</p>
            </div>
            <div class="flex-1 overflow-y-auto p-3 space-y-2">
                @forelse($notes as $note)
                <div class="note-card">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex-1 min-w-0">
                            <h3 class="text-sm font-semibold text-ink-900 truncate mb-1">{{ $note->title ?: 'Untitled' }}</h3>
                            <p class="text-xs text-ink-400 line-clamp-2">{{ Str::limit(strip_tags($note->content), 80) ?: 'No content' }}</p>
                            <span class="text-xs text-ink-300 mt-2 block">{{ $note->updated_at->diffForHumans() }}</span>
                        </div>
                        <form method="POST" action="{{ route('notes.toggle-archive', $note) }}" class="flex-shrink-0">
                            @csrf @method('PATCH')
                            <button type="submit" class="text-xs text-blue-600 bg-blue-50 hover:bg-blue-100 px-2.5 py-1 rounded-lg transition-colors font-medium">
                                Restore
                            </button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="flex flex-col items-center justify-center py-16 text-center px-6 animate-fade-in">
                    <div class="w-16 h-16 bg-blue-50 rounded-3xl flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-blue-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-ink-700 mb-1">Archive is empty</h3>
                    <p class="text-xs text-ink-400">Archived notes will appear here</p>
                </div>
                @endforelse
            </div>
        </div>
        <div class="flex-1 grid-bg flex items-center justify-center">
            <div class="text-center max-w-sm">
                <div class="w-20 h-20 bg-white rounded-3xl flex items-center justify-center mx-auto mb-5 shadow-soft border border-ink-100">
                    <svg class="w-9 h-9 text-blue-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-ink-700 mb-2">Archive</h3>
                <p class="text-sm text-ink-400 leading-relaxed">Notes you've archived for safe keeping.</p>
            </div>
        </div>
    </div>
</x-app-layout>
