<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{
    /**
     * Display all active notes.
     */
    public function index()
    {
        $notes = Auth::user()->notes()
            ->whereNull('deleted_at')
            ->where('is_archived', false)
            ->latest('updated_at')
            ->get();

        return view('notes.allnotes', compact('notes'));
    }

    /**
     * Show a specific note with the notes list.
     */
    public function show(Note $note)
    {
        $this->authorizeNote($note);

        $notes = Auth::user()->notes()
            ->whereNull('deleted_at')
            ->where('is_archived', false)
            ->latest('updated_at')
            ->get();

        $activeNote = $note;

        return view('notes.show', compact('notes', 'activeNote'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('notes.create');
    }

    /**
     * Store a new note.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'     => 'nullable|string|max:255',
            'content'   => 'nullable|string',
            'folder_id' => 'nullable|exists:folders,id',
        ]);

        $note = Auth::user()->notes()->create([
            'title'     => $validated['title'] ?? '',
            'content'   => $validated['content'] ?? '',
            'folder_id' => $validated['folder_id'] ?? null,
            'is_pinned'    => false,
            'is_favorite'  => false,
            'is_archived'  => false,
        ]);

        return redirect()->route('notes.show', $note)
            ->with('success', 'Note created successfully!');
    }

    /**
     * Update a note.
     */
    public function update(Request $request, Note $note)
    {
        $this->authorizeNote($note);

        $validated = $request->validate([
            'title'       => 'nullable|string|max:255',
            'content'     => 'nullable|string',
            'folder_id'   => 'nullable|exists:folders,id',
            'is_pinned'   => 'nullable|boolean',
            'is_favorite' => 'nullable|boolean',
            'is_archived' => 'nullable|boolean',
        ]);

        $note->update([
            'title'       => $validated['title'] ?? $note->title,
            'content'     => $validated['content'] ?? $note->content,
            'folder_id'   => $validated['folder_id'] ?? null,
            'is_pinned'   => $validated['is_pinned'] ?? $note->is_pinned,
            'is_favorite' => $validated['is_favorite'] ?? $note->is_favorite,
            'is_archived' => $validated['is_archived'] ?? $note->is_archived,
        ]);

        return redirect()->route('notes.show', $note)
            ->with('success', 'Note saved.');
    }

    /**
     * Soft delete (move to trash).
     */
    public function destroy(Note $note)
    {
        $this->authorizeNote($note);
        $note->delete();

        return redirect()->route('notes.all')
            ->with('success', 'Note moved to trash.');
    }

    /**
     * Restore from trash.
     */
    public function restore($id)
    {
        $note = Auth::user()->notes()->onlyTrashed()->findOrFail($id);
        $note->restore();

        return redirect()->route('notes.trash')
            ->with('success', 'Note restored!');
    }

    /**
     * Permanently delete.
     */
    public function forceDelete($id)
    {
        $note = Auth::user()->notes()->onlyTrashed()->findOrFail($id);
        $note->forceDelete();

        return redirect()->route('notes.trash')
            ->with('success', 'Note permanently deleted.');
    }

    /**
     * Empty entire trash.
     */
    public function emptyTrash()
    {
        Auth::user()->notes()->onlyTrashed()->forceDelete();

        return redirect()->route('notes.trash')
            ->with('success', 'Trash emptied!');
    }

    /**
     * Toggle pin status.
     */
    public function togglePin(Note $note)
    {
        $this->authorizeNote($note);
        $note->update(['is_pinned' => !$note->is_pinned]);

        return back()->with('success', $note->is_pinned ? 'Note pinned.' : 'Note unpinned.');
    }

    /**
     * Toggle favorite status.
     */
    public function toggleFavorite(Note $note)
    {
        $this->authorizeNote($note);
        $note->update(['is_favorite' => !$note->is_favorite]);

        return back()->with('success', $note->is_favorite ? 'Added to favorites.' : 'Removed from favorites.');
    }

    /**
     * Toggle archive status.
     */
    public function toggleArchive(Note $note)
    {
        $this->authorizeNote($note);
        $note->update(['is_archived' => !$note->is_archived]);

        if ($note->is_archived) {
            return redirect()->route('notes.archive')
                ->with('success', 'Note archived.');
        }

        return redirect()->route('notes.all')
            ->with('success', 'Note unarchived.');
    }

    /**
     * Show pinned notes.
     */
    public function pinned()
    {
        $notes = Auth::user()->notes()
            ->whereNull('deleted_at')
            ->where('is_pinned', true)
            ->where('is_archived', false)
            ->latest('updated_at')
            ->get();

        return view('notes.pinned', compact('notes'));
    }

    /**
     * Show favorite notes.
     */
    public function favorites()
    {
        $notes = Auth::user()->notes()
            ->whereNull('deleted_at')
            ->where('is_favorite', true)
            ->where('is_archived', false)
            ->latest('updated_at')
            ->get();

        return view('notes.favorites', compact('notes'));
    }

    /**
     * Show archived notes.
     */
    public function archive()
    {
        $notes = Auth::user()->notes()
            ->whereNull('deleted_at')
            ->where('is_archived', true)
            ->latest('updated_at')
            ->get();

        return view('notes.archive', compact('notes'));
    }

    /**
     * Show trash.
     */
    public function trash()
    {
        $notes = Auth::user()->notes()
            ->onlyTrashed()
            ->latest('deleted_at')
            ->get();

        return view('notes.trash', compact('notes'));
    }

    /**
     * Search notes.
     */
    public function search(Request $request)
    {
        $query = $request->get('q', '');

        $notes = Auth::user()->notes()
            ->whereNull('deleted_at')
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('content', 'like', "%{$query}%");
            })
            ->latest('updated_at')
            ->get();

        return view('notes.search', compact('notes', 'query'));
    }

    /**
     * Authorize the note belongs to current user.
     */
    private function authorizeNote(Note $note)
    {
        if ($note->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
