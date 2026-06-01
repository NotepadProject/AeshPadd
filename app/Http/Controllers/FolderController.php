<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FolderController extends Controller
{
    public function create()
    {
        return view('folders.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:100',
            'emoji' => 'nullable|string|max:10',
        ]);

        $folder = Auth::user()->folders()->create([
            'name'  => $validated['name'],
            'emoji' => $validated['emoji'] ?? '📁',
        ]);

        return redirect()->route('folders.show', $folder)
            ->with('success', 'Folder "' . $folder->name . '" created!');
    }

    public function show(Folder $folder)
    {
        if ($folder->user_id !== Auth::id()) {
            abort(403);
        }

        $folder->load('notes');

        return view('folders.show', compact('folder'));
    }

    public function destroy(Folder $folder)
    {
        if ($folder->user_id !== Auth::id()) {
            abort(403);
        }

        // Detach notes from folder before deleting
        $folder->notes()->update(['folder_id' => null]);
        $folder->delete();

        return redirect()->route('notes.all')
            ->with('success', 'Folder deleted. Notes were moved to All Notes.');
    }
}
