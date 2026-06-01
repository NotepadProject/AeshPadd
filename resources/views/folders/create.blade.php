<x-app-layout title="New Folder">

    <div class="flex flex-1 overflow-hidden">
        <div class="flex-1 grid-bg flex items-center justify-center p-6">
            <div class="bg-white rounded-3xl shadow-elevated border border-ink-100 p-8 w-full max-w-md animate-fade-in">
                <div class="mb-6">
                    <h2 class="text-xl font-bold text-ink-900">Create Folder</h2>
                    <p class="text-sm text-ink-400 mt-1">Organize your notes into folders</p>
                </div>

                @if ($errors->any())
                <div class="mb-4 p-3 bg-red-50 border border-red-100 rounded-xl">
                    @foreach ($errors->all() as $error)
                    <p class="text-sm text-red-600">{{ $error }}</p>
                    @endforeach
                </div>
                @endif

                <form method="POST" action="{{ route('folders.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-semibold text-ink-600 mb-1.5 uppercase tracking-wider">Folder Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" required autofocus
                            class="input-field" placeholder="e.g. Work, Personal, Ideas">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-ink-600 mb-1.5 uppercase tracking-wider">Emoji (optional)</label>
                        <input type="text" name="emoji" value="{{ old('emoji', '📁') }}"
                            class="input-field" placeholder="📁" maxlength="5">
                        <p class="text-xs text-ink-400 mt-1">Pick an emoji to represent this folder</p>
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <a href="{{ route('notes.all') }}" class="btn-secondary flex-1 text-center">Cancel</a>
                        <button type="submit" class="btn-primary flex-1 text-center">Create folder →</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
