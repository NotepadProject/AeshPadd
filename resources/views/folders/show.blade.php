<x-app-layout title="{{ $folder->emoji }} {{ $folder->name }}">

    <div class="flex flex-1 overflow-hidden">
        <div class="w-80 flex-shrink-0 border-r border-ink-100 flex flex-col overflow-hidden bg-white">
            <div class="px-5 py-4 border-b border-ink-100 flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2 mb-0.5">
                        <span class="text-lg">{{ $folder->emoji ?? '📁' }}</span>
                        <h2 class="text-base font-bold text-ink-900">{{ $folder->name }}</h2>
                    </div>
                    <p class="text-xs text-ink-400">{{ $folder->notes->count() }} note{{ $folder->notes->count() !== 1 ? 's' : '' }}</p>
                </div>
                <div class="flex items-center gap-1">
                    <a href="{{ route('notes.create') }}?folder={{ $folder->id }}"
                        class="text-ink-500 hover:text-ink-900 p-1.5 rounded-lg hover:bg-ink-100 transition-all" title="New note in this folder">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                        </svg>
                    </a>
                    <form method="POST" action="{{ route('folders.destroy', $folder) }}" id="del-folder-{{ $folder->id }}">
                        @csrf @method('DELETE')
                        <button type="button"
                            onclick="confirmDelete('del-folder-{{ $folder->id }}', '{{ addslashes($folder->name) }}')"
                            class="text-ink-400 hover:text-red-500 p-1.5 rounded-lg hover:bg-red-50 transition-all" title="Delete folder">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
            <div class="flex-1 overflow-y-auto p-3 space-y-2">
                @forelse($folder->notes as $note)
                <a href="{{ route('notes.show', $note) }}" class="note-card block">
                    <h3 class="text-sm font-semibold text-ink-900 truncate mb-1">{{ $note->title ?: 'Untitled' }}</h3>
                    <p class="text-xs text-ink-400 line-clamp-2">{{ Str::limit(strip_tags($note->content), 80) ?: 'No content' }}</p>
                    <span class="text-xs text-ink-300 mt-2 block">{{ $note->updated_at->diffForHumans() }}</span>
                </a>
                @empty
                <div class="flex flex-col items-center justify-center py-16 text-center px-6 animate-fade-in">
                    <div class="w-16 h-16 bg-ink-50 rounded-3xl flex items-center justify-center mb-4 text-3xl">
                        {{ $folder->emoji ?? '📁' }}
                    </div>
                    <h3 class="text-sm font-semibold text-ink-700 mb-1">Empty folder</h3>
                    <p class="text-xs text-ink-400 mb-4">Add notes to this folder</p>
                    <a href="{{ route('notes.create') }}" class="btn-primary text-xs py-2 px-4">+ New note</a>
                </div>
                @endforelse
            </div>
        </div>
        <div class="flex-1 grid-bg flex items-center justify-center">
            <div class="text-center max-w-sm">
                <div class="w-20 h-20 bg-white rounded-3xl flex items-center justify-center mx-auto mb-5 shadow-soft border border-ink-100 text-4xl">
                    {{ $folder->emoji ?? '📁' }}
                </div>
                <h3 class="text-lg font-bold text-ink-700 mb-2">{{ $folder->name }}</h3>
                <p class="text-sm text-ink-400 leading-relaxed">Select a note to open it, or create a new one.</p>
                <a href="{{ route('notes.create') }}" class="btn-primary text-sm mt-4 inline-block">+ New note</a>
            </div>
        </div>
    </div>
</x-app-layout>
