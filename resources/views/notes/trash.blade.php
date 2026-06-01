<x-app-layout title="Trash">

    <div class="flex flex-1 overflow-hidden">
        <div class="w-80 flex-shrink-0 border-r border-ink-100 flex flex-col overflow-hidden bg-white">
            <div class="px-5 py-4 border-b border-ink-100">
                <div class="flex items-center gap-2 mb-0.5">
                    <svg class="w-4 h-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    <h2 class="text-base font-bold text-ink-900">Trash</h2>
                </div>
                <p class="text-xs text-ink-400">{{ $notes->count() }} deleted note{{ $notes->count() !== 1 ? 's' : '' }}</p>
            </div>
            <div class="flex-1 overflow-y-auto p-3 space-y-2">
                @forelse($notes as $note)
                <div class="note-card opacity-75 hover:opacity-100 transition-opacity">
                    <h3 class="text-sm font-semibold text-ink-700 truncate mb-1">{{ $note->title ?: 'Untitled' }}</h3>
                    <p class="text-xs text-ink-400 line-clamp-2">{{ Str::limit(strip_tags($note->content), 80) ?: 'No content' }}</p>
                    <span class="text-xs text-ink-300 mt-2 block">Deleted {{ $note->deleted_at->diffForHumans() }}</span>
                    <div class="flex items-center gap-2 mt-3">
                        <form method="POST" action="{{ route('notes.restore', $note->id) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="text-xs text-green-600 bg-green-50 hover:bg-green-100 px-2.5 py-1 rounded-lg transition-colors font-medium">
                                Restore
                            </button>
                        </form>
                        <form method="POST" action="{{ route('notes.force-delete', $note->id) }}" id="force-del-{{ $note->id }}">
                            @csrf @method('DELETE')
                            <button type="button"
                                onclick="confirmDelete('force-del-{{ $note->id }}', '{{ addslashes($note->title ?: 'Untitled') }}')"
                                class="text-xs text-red-600 bg-red-50 hover:bg-red-100 px-2.5 py-1 rounded-lg transition-colors font-medium">
                                Delete forever
                            </button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="flex flex-col items-center justify-center py-16 text-center px-6 animate-fade-in">
                    <div class="w-16 h-16 bg-ink-50 rounded-3xl flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-ink-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-ink-700 mb-1">Trash is empty</h3>
                    <p class="text-xs text-ink-400">Deleted notes will appear here</p>
                </div>
                @endforelse
            </div>

            @if($notes->count() > 0)
            <div class="border-t border-ink-100 px-4 py-3">
                <form method="POST" action="{{ route('notes.empty-trash') }}" id="empty-trash-form">
                    @csrf @method('DELETE')
                    <button type="button"
                        onclick="confirmDelete('empty-trash-form', 'all trashed notes')"
                        class="w-full text-xs text-red-500 hover:text-red-700 hover:bg-red-50 py-2 rounded-xl transition-colors font-medium">
                        Empty trash ({{ $notes->count() }} items)
                    </button>
                </form>
            </div>
            @endif
        </div>

        <div class="flex-1 grid-bg flex items-center justify-center">
            <div class="text-center max-w-sm">
                <div class="w-20 h-20 bg-white rounded-3xl flex items-center justify-center mx-auto mb-5 shadow-soft border border-ink-100">
                    <svg class="w-9 h-9 text-ink-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-ink-700 mb-2">Trash</h3>
                <p class="text-sm text-ink-400 leading-relaxed">Deleted notes are kept here until permanently removed.</p>
            </div>
        </div>
    </div>
</x-app-layout>
