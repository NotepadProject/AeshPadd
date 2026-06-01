<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-ink-50 min-h-screen">

<div class="max-w-6xl mx-auto px-6 py-8">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center gap-4">
            <div class="w-10 h-10 bg-ink-900 rounded-2xl flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-ink-900">Admin Dashboard</h1>
                <p class="text-sm text-ink-400">AeshPadd Management</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('notes.all') }}" class="btn-secondary text-sm">← App</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn-ghost text-sm">Logout</button>
            </form>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-2xl p-5 border border-ink-100 shadow-card">
            <p class="text-xs font-semibold text-ink-400 uppercase tracking-wider mb-2">Total Users</p>
            <p class="text-3xl font-bold text-ink-900">{{ $totalUsers }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-ink-100 shadow-card">
            <p class="text-xs font-semibold text-ink-400 uppercase tracking-wider mb-2">Total Notes</p>
            <p class="text-3xl font-bold text-ink-900">{{ $totalNotes }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-ink-100 shadow-card">
            <p class="text-xs font-semibold text-ink-400 uppercase tracking-wider mb-2">Total Folders</p>
            <p class="text-3xl font-bold text-ink-900">{{ $totalFolders }}</p>
        </div>
        <div class="bg-ink-900 rounded-2xl p-5 border border-ink-800 shadow-card">
            <p class="text-xs font-semibold text-ink-400 uppercase tracking-wider mb-2">Admin</p>
            <p class="text-sm font-bold text-white truncate">{{ auth()->user()->name }}</p>
        </div>
    </div>

    {{-- Users Table --}}
    <div class="bg-white rounded-2xl border border-ink-100 shadow-card overflow-hidden">
        <div class="px-6 py-4 border-b border-ink-100">
            <h2 class="text-base font-bold text-ink-900">All Users</h2>
            <p class="text-xs text-ink-400">{{ $users->count() }} registered accounts</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-ink-100 bg-ink-50">
                        <th class="px-6 py-3 text-left text-xs font-semibold text-ink-500 uppercase tracking-wider">#</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-ink-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-ink-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-ink-500 uppercase tracking-wider">Notes</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-ink-500 uppercase tracking-wider">Folders</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-ink-500 uppercase tracking-wider">Joined</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-50">
                    @foreach($users as $user)
                    <tr class="hover:bg-ink-50 transition-colors">
                        <td class="px-6 py-4 text-sm text-ink-400">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-ink-900 flex items-center justify-center flex-shrink-0">
                                    <span class="text-xs font-bold text-white">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-ink-900">{{ $user->name }}</p>
                                    @if($user->id === auth()->id())
                                    <span class="text-xs bg-ink-900 text-white px-1.5 py-0.5 rounded-full">You</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-ink-600">{{ $user->email }}</td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-semibold text-ink-900">{{ $user->notes_count }}</span>
                            <span class="text-xs text-ink-400 ml-1">notes</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-semibold text-ink-900">{{ $user->folders_count }}</span>
                            <span class="text-xs text-ink-400 ml-1">folders</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-ink-400">{{ $user->created_at->format('M j, Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
