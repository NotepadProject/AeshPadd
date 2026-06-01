<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Folder;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (!Auth::user()->is_admin) {
            abort(403, 'Access denied. Admins only.');
        }

        $users = User::withCount(['notes', 'folders'])->latest()->get();
        $totalUsers   = User::count();
        $totalNotes   = Note::count();
        $totalFolders = Folder::count();

        return view('admin.dashboard', compact('users', 'totalUsers', 'totalNotes', 'totalFolders'));
    }
}
