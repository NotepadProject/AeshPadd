<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// ── Landing Page ────────────────────────────────────────────
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('notes.all');
    }
    return view('landing');
});

// ── Auth (Guest only) ───────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',           [LoginController::class, 'create'])->name('login');
    Route::post('/login',          [LoginController::class, 'store']);
    Route::get('/register',        [RegisterController::class, 'create'])->name('register');
    Route::post('/register',       [RegisterController::class, 'store']);
    Route::get('/forgot-password', fn() => view('auth.forgot-password'))->name('password.request');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// ── Authenticated ───────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Notes
    Route::get('/all-notes',  [NoteController::class, 'index'])->name('notes.all');
    Route::get('/pinned',     [NoteController::class, 'pinned'])->name('notes.pinned');
    Route::get('/favorites',  [NoteController::class, 'favorites'])->name('notes.favorites');
    Route::get('/archive',    [NoteController::class, 'archive'])->name('notes.archive');
    Route::get('/trash',      [NoteController::class, 'trash'])->name('notes.trash');
    Route::get('/search',     [NoteController::class, 'search'])->name('notes.search');

    Route::get('/notes/create',           [NoteController::class, 'create'])->name('notes.create');
    Route::post('/notes',                 [NoteController::class, 'store'])->name('notes.store');
    Route::get('/notes/{note}',           [NoteController::class, 'show'])->name('notes.show');
    Route::put('/notes/{note}',           [NoteController::class, 'update'])->name('notes.update');
    Route::delete('/notes/{note}',        [NoteController::class, 'destroy'])->name('notes.destroy');

    Route::patch('/notes/{id}/restore',       [NoteController::class, 'restore'])->name('notes.restore');
    Route::delete('/notes/{id}/force-delete', [NoteController::class, 'forceDelete'])->name('notes.force-delete');
    Route::delete('/trash/empty',             [NoteController::class, 'emptyTrash'])->name('notes.empty-trash');

    Route::patch('/notes/{note}/pin',     [NoteController::class, 'togglePin'])->name('notes.toggle-pin');
    Route::patch('/notes/{note}/favorite',[NoteController::class, 'toggleFavorite'])->name('notes.toggle-favorite');
    Route::patch('/notes/{note}/archive', [NoteController::class, 'toggleArchive'])->name('notes.toggle-archive');

    // Folders
    Route::get('/folders/create',      [FolderController::class, 'create'])->name('folders.create');
    Route::post('/folders',            [FolderController::class, 'store'])->name('folders.store');
    Route::get('/folders/{folder}',    [FolderController::class, 'show'])->name('folders.show');
    Route::delete('/folders/{folder}', [FolderController::class, 'destroy'])->name('folders.destroy');

    // Profile & Avatar
    Route::get('/profile',              [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile',              [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/avatar',     [ProfileController::class, 'uploadAvatar'])->name('profile.avatar');
    Route::delete('/profile/avatar',    [ProfileController::class, 'deleteAvatar'])->name('profile.avatar.delete');

    // Admin
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
});
