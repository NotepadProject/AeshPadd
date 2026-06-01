<x-app-layout title="New Note">

    <div class="flex flex-1 overflow-hidden">

        {{-- Left: empty placeholder --}}
        <div class="w-80 flex-shrink-0 border-r border-ink-100 bg-white flex items-center justify-center">
            <div class="text-center px-8">
                <div class="w-12 h-12 bg-ink-50 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-ink-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <p class="text-xs text-ink-400">Creating a new note…</p>
            </div>
        </div>

        {{-- Right: New note form --}}
        <div class="flex-1 flex flex-col overflow-hidden bg-white">

            {{-- Toolbar --}}
            <div class="flex items-center justify-between px-6 py-3 border-b border-ink-100">
                <a href="{{ route('notes.all') }}" class="text-ink-400 hover:text-ink-900 text-sm flex items-center gap-1.5 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back
                </a>
                <span class="text-xs font-semibold text-ink-400 uppercase tracking-wider">New Note</span>
                <div></div>
            </div>

            {{-- Form --}}
            <form method="POST" action="{{ route('notes.store') }}" class="flex-1 flex flex-col overflow-hidden">
                @csrf

                @if ($errors->any())
                <div class="mx-8 mt-4 p-3 bg-red-50 border border-red-100 rounded-xl">
                    @foreach ($errors->all() as $error)
                    <p class="text-sm text-red-600">{{ $error }}</p>
                    @endforeach
                </div>
                @endif

                <div class="flex-1 overflow-y-auto px-8 py-6">
                    <input type="text" name="title" value="{{ old('title') }}"
                        placeholder="Untitled"
                        autofocus
                        class="w-full text-3xl font-bold text-ink-900 bg-transparent border-none outline-none placeholder-ink-200 mb-6 leading-tight">

                    <textarea name="content"
                        placeholder="Start writing something meaningful…"
                        class="w-full bg-transparent border-none outline-none text-ink-700 text-base leading-relaxed placeholder-ink-200 resize-none min-h-[400px]">{{ old('content') }}</textarea>
                </div>

                <div class="border-t border-ink-100 px-8 py-3 flex items-center justify-between bg-white flex-shrink-0">
                    <select name="folder_id" class="text-xs bg-ink-50 border border-ink-200 rounded-lg px-2 py-1.5 text-ink-600 focus:outline-none focus:ring-1 focus:ring-ink-900">
                        <option value="">No folder</option>
                        @foreach(auth()->user()->folders as $folder)
                        <option value="{{ $folder->id }}" {{ old('folder_id') == $folder->id ? 'selected' : '' }}>
                            {{ $folder->emoji ?? '📁' }} {{ $folder->name }}
                        </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn-primary text-xs py-2 px-5">
                        Create note →
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
