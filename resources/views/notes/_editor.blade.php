{{-- resources/views/notes/_editor.blade.php --}}
<div class="flex flex-col h-full overflow-hidden bg-white">

    {{-- Toolbar --}}
    <div class="flex items-center justify-between px-6 py-3 border-b border-ink-100 flex-shrink-0">
        <div class="flex items-center gap-2">
            {{-- Pin --}}
            <form method="POST" action="{{ route('notes.toggle-pin', $note) }}">
                @csrf @method('PATCH')
                <button type="submit" title="{{ $note->is_pinned ? 'Unpin' : 'Pin' }}"
                    class="p-1.5 rounded-lg transition-all {{ $note->is_pinned ? 'text-ink-900 bg-ink-100' : 'text-ink-400 hover:text-ink-700 hover:bg-ink-50' }}">
                    <svg class="w-4 h-4" fill="{{ $note->is_pinned ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                    </svg>
                </button>
            </form>

            {{-- Favorite --}}
            <form method="POST" action="{{ route('notes.toggle-favorite', $note) }}">
                @csrf @method('PATCH')
                <button type="submit" title="{{ $note->is_favorite ? 'Unfavorite' : 'Favorite' }}"
                    class="p-1.5 rounded-lg transition-all {{ $note->is_favorite ? 'text-amber-500 bg-amber-50' : 'text-ink-400 hover:text-amber-500 hover:bg-amber-50' }}">
                    <svg class="w-4 h-4" fill="{{ $note->is_favorite ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                    </svg>
                </button>
            </form>

            {{-- Archive --}}
            <form method="POST" action="{{ route('notes.toggle-archive', $note) }}">
                @csrf @method('PATCH')
                <button type="submit" title="{{ $note->is_archived ? 'Unarchive' : 'Archive' }}"
                    class="p-1.5 rounded-lg transition-all {{ $note->is_archived ? 'text-blue-600 bg-blue-50' : 'text-ink-400 hover:text-blue-600 hover:bg-blue-50' }}">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                    </svg>
                </button>
            </form>
        </div>

        <div class="flex items-center gap-3">
            {{-- Auto-save indicator --}}
            <span id="auto-save-indicator" class="text-xs text-ink-300 flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-green-400 auto-save-dot inline-block"></span>
                Auto-save on
            </span>

            {{-- Move to Trash --}}
            <form method="POST" action="{{ route('notes.destroy', $note) }}" id="trash-note-{{ $note->id }}">
                @csrf @method('DELETE')
                <button type="button" onclick="confirmDelete('trash-note-{{ $note->id }}', '{{ addslashes($note->title ?: 'Untitled') }}')"
                    class="text-ink-400 hover:text-red-500 p-1.5 rounded-lg hover:bg-red-50 transition-all" title="Move to trash">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>

    {{-- Editable Note Content --}}
    <form method="POST" action="{{ route('notes.update', $note) }}" id="note-edit-form" class="flex-1 flex flex-col overflow-hidden">
        @csrf @method('PUT')

        <div class="flex-1 overflow-y-auto px-8 py-6">

            {{-- Folder indicator --}}
            @if($note->folder)
            <div class="mb-3">
                <span class="text-xs bg-ink-100 text-ink-500 px-2.5 py-1 rounded-full font-medium">
                    {{ $note->folder->emoji ?? '📁' }} {{ $note->folder->name }}
                </span>
            </div>
            @endif

            {{-- Title --}}
            <input type="text" name="title" id="note-title" value="{{ $note->title }}"
                placeholder="Untitled"
                oninput="triggerAutoSave({{ $note->id }})"
                class="w-full text-3xl font-bold text-ink-900 bg-transparent border-none outline-none placeholder-ink-200 mb-4 resize-none leading-tight">

            {{-- Metadata --}}
            <div class="flex items-center gap-4 mb-6 text-xs text-ink-400">
                <span>Edited {{ $note->updated_at->format('M j, Y · g:ia') }}</span>
                <span>{{ str_word_count(strip_tags($note->content ?? '')) }} words</span>
                @if($note->folder)
                <span>In <strong class="text-ink-600">{{ $note->folder->name }}</strong></span>
                @endif
            </div>

            {{-- Content --}}
            <textarea name="content" id="note-content"
                placeholder="Start writing…"
                oninput="triggerAutoSave({{ $note->id }})"
                class="w-full flex-1 bg-transparent border-none outline-none text-ink-700 text-base leading-relaxed placeholder-ink-200 resize-none min-h-[400px]">{{ $note->content }}</textarea>

            {{-- Hidden fields --}}
            <input type="hidden" name="folder_id" value="{{ $note->folder_id }}">
            <input type="hidden" name="is_pinned" value="{{ $note->is_pinned }}">
            <input type="hidden" name="is_favorite" value="{{ $note->is_favorite }}">
            <input type="hidden" name="is_archived" value="{{ $note->is_archived }}">
        </div>

        {{-- Save bar --}}
        <div class="border-t border-ink-100 px-8 py-3 flex items-center justify-between bg-white flex-shrink-0">
            <div class="flex items-center gap-3">
                <select name="folder_id" class="text-xs bg-ink-50 border border-ink-200 rounded-lg px-2 py-1.5 text-ink-600 focus:outline-none focus:ring-1 focus:ring-ink-900">
                    <option value="">No folder</option>
                    @foreach(auth()->user()->folders as $folder)
                    <option value="{{ $folder->id }}" {{ $note->folder_id == $folder->id ? 'selected' : '' }}>
                        {{ $folder->emoji ?? '📁' }} {{ $folder->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-primary text-xs py-2 px-4">
                Save changes
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
// Auto-submit form on content/title change (debounced)
let formTimer;
document.querySelectorAll('#note-edit-form input, #note-edit-form textarea').forEach(el => {
    el.addEventListener('input', function() {
        clearTimeout(formTimer);
        formTimer = setTimeout(() => {
            document.getElementById('note-edit-form').submit();
        }, 3000);
    });
});
</script>
@endpush
