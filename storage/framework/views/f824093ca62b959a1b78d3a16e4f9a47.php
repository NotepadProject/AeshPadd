<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title' => '']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['title' => '']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e($title); ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Tailwind CDN (fallback so it works without npm run build) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        ink: {
                            50:  '#f8f8f8',
                            100: '#f0f0f0',
                            200: '#e4e4e4',
                            300: '#d1d1d1',
                            400: '#b4b4b4',
                            500: '#8a8a8a',
                            600: '#636363',
                            700: '#444444',
                            800: '#2a2a2a',
                            900: '#1a1a1a',
                            950: '#0d0d0d',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Try Vite assets if built, silently skip if not -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(file_exists(public_path('build/manifest.json'))): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>


    <style>
        * { -webkit-font-smoothing: antialiased; }
        body { font-family: 'Inter', system-ui, sans-serif; }

        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #d1d1d1; border-radius: 99px; }

        .sidebar-link {
            display: flex; align-items: center; gap: 12px;
            padding: 8px 12px; border-radius: 12px;
            color: #636363; font-size: 14px; font-weight: 500;
            transition: all 0.15s; text-decoration: none;
        }
        .sidebar-link:hover { background: #f0f0f0; color: #1a1a1a; }
        .sidebar-link.active { background: #1a1a1a; color: #ffffff; }

        .note-card {
            background: white; border: 1px solid #f0f0f0;
            border-radius: 16px; padding: 16px; cursor: pointer;
            transition: all 0.2s; display: block; text-decoration: none;
        }
        .note-card:hover { border-color: #d1d1d1; box-shadow: 0 4px 12px rgba(0,0,0,0.06); }
        .note-card.active { border-color: #1a1a1a; }

        .btn-primary {
            background: #1a1a1a; color: white; padding: 8px 16px;
            border-radius: 12px; font-size: 14px; font-weight: 500;
            border: none; cursor: pointer; transition: background 0.15s;
            text-decoration: none; display: inline-block;
        }
        .btn-primary:hover { background: #444; }

        .btn-secondary {
            background: #f0f0f0; color: #444; padding: 8px 16px;
            border-radius: 12px; font-size: 14px; font-weight: 500;
            border: none; cursor: pointer; transition: background 0.15s;
            text-decoration: none; display: inline-block;
        }
        .btn-secondary:hover { background: #e4e4e4; }

        .input-field {
            width: 100%; background: #f8f8f8; border: 1px solid #e4e4e4;
            border-radius: 12px; padding: 12px 16px; font-size: 14px;
            color: #1a1a1a; outline: none; transition: all 0.15s;
            box-sizing: border-box;
        }
        .input-field:focus { border-color: #1a1a1a; box-shadow: 0 0 0 3px rgba(26,26,26,0.08); }

        .grid-bg {
            background-image:
                linear-gradient(rgba(0,0,0,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0,0,0,0.04) 1px, transparent 1px);
            background-size: 24px 24px;
        }

        @keyframes fadeIn { from { opacity:0; transform:translateY(4px); } to { opacity:1; transform:translateY(0); } }
        .animate-fade-in { animation: fadeIn 0.3s ease-out; }

        @keyframes pulseDot { 0%,100% { opacity:1; } 50% { opacity:0.3; } }
        .auto-save-dot { animation: pulseDot 2s ease-in-out infinite; }

        /* SweetAlert overrides */
        .swal2-popup { border-radius: 20px !important; font-family: 'Inter', sans-serif !important; }
        .swal2-confirm { border-radius: 12px !important; background: #1a1a1a !important; }
        .swal2-cancel { border-radius: 12px !important; background: #f0f0f0 !important; color: #1a1a1a !important; }
    </style>
</head>
<body class="h-full bg-white" style="margin:0; overflow:hidden;">


<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
<script>
document.addEventListener('DOMContentLoaded',()=>Swal.fire({icon:'success',title:<?php echo json_encode(session('success_title', 'Success'), 512) ?>,text:<?php echo json_encode(session('success'), 15, 512) ?>,timer:3000,timerProgressBar:true,confirmButtonText:'Got it'}));
</script>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('welcome')): ?>
<script>
document.addEventListener('DOMContentLoaded',()=>Swal.fire({icon:'success',title:'Welcome back! 👋',text:<?php echo json_encode(session('welcome'), 15, 512) ?>,timer:3000,timerProgressBar:true,confirmButtonText:"Let's go"}));
</script>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
<script>
document.addEventListener('DOMContentLoaded',()=>Swal.fire({icon:'error',title:'Error',text:<?php echo json_encode(session('error'), 15, 512) ?>,confirmButtonText:'OK'}));
</script>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<div style="display:flex; height:100vh; overflow:hidden;">

    <!-- ===== SIDEBAR ===== -->
    <aside style="width:256px; flex-shrink:0; background:#f8f8f8; border-right:1px solid #f0f0f0; display:flex; flex-direction:column; overflow:hidden;">

        <!-- Logo -->
        <div style="padding:20px; border-bottom:1px solid #f0f0f0;">
            <a href="<?php echo e(route('notes.all')); ?>" style="display:flex; align-items:center; gap:12px; text-decoration:none;">
                <div style="width:32px;height:32px;background:#1a1a1a;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <div>
                    <p style="font-size:14px;font-weight:700;color:#1a1a1a;margin:0;line-height:1;">AeshPadd</p>
                    <p style="font-size:11px;color:#b4b4b4;margin:2px 0 0 0;">Your private workspace</p>
                </div>
            </a>
        </div>

        <!-- New Note -->
        <div style="padding:16px 16px 8px;">
            <a href="<?php echo e(route('notes.create')); ?>" class="btn-primary" style="display:flex;align-items:center;justify-content:center;gap:8px;width:100%;padding:10px;border-radius:16px;box-sizing:border-box;text-align:center;">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                New note
            </a>
        </div>

        <!-- Search (Livewire real-time) -->
        <div style="padding:8px 16px 16px;">
            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('sidebar-search');

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-994552867-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>
        </div>

        <!-- Nav Links -->
        <nav style="flex:1;overflow-y:auto;padding:0 12px 16px;">

            <p style="font-size:10px;font-weight:600;color:#b4b4b4;text-transform:uppercase;letter-spacing:0.08em;padding:0 8px;margin:0 0 8px;">Library</p>

            <?php
                $totalNotes   = auth()->user()->notes()->whereNull('deleted_at')->where('is_archived',false)->count();
                $pinnedCount  = auth()->user()->notes()->whereNull('deleted_at')->where('is_pinned',true)->where('is_archived',false)->count();
                $favCount     = auth()->user()->notes()->whereNull('deleted_at')->where('is_favorite',true)->where('is_archived',false)->count();
                $archiveCount = auth()->user()->notes()->whereNull('deleted_at')->where('is_archived',true)->count();
                $trashCount   = auth()->user()->notes()->onlyTrashed()->count();
            ?>

            <a href="<?php echo e(route('notes.all')); ?>" class="sidebar-link <?php echo e(request()->routeIs('notes.all') ? 'active' : ''); ?>">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span style="flex:1;">All Notes</span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($totalNotes > 0): ?><span style="font-size:11px;padding:1px 7px;border-radius:99px;background:<?php echo e(request()->routeIs('notes.all') ? '#444' : '#e4e4e4'); ?>;color:<?php echo e(request()->routeIs('notes.all') ? '#ddd' : '#636363'); ?>;"><?php echo e($totalNotes); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </a>

            <a href="<?php echo e(route('notes.pinned')); ?>" class="sidebar-link <?php echo e(request()->routeIs('notes.pinned') ? 'active' : ''); ?>">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                <span style="flex:1;">Pinned</span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pinnedCount > 0): ?><span style="font-size:11px;padding:1px 7px;border-radius:99px;background:#e4e4e4;color:#636363;"><?php echo e($pinnedCount); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </a>

            <a href="<?php echo e(route('notes.favorites')); ?>" class="sidebar-link <?php echo e(request()->routeIs('notes.favorites') ? 'active' : ''); ?>">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                <span style="flex:1;">Favorites</span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($favCount > 0): ?><span style="font-size:11px;padding:1px 7px;border-radius:99px;background:#e4e4e4;color:#636363;"><?php echo e($favCount); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </a>

            <a href="<?php echo e(route('notes.archive')); ?>" class="sidebar-link <?php echo e(request()->routeIs('notes.archive') ? 'active' : ''); ?>">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                <span style="flex:1;">Archive</span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($archiveCount > 0): ?><span style="font-size:11px;padding:1px 7px;border-radius:99px;background:#e4e4e4;color:#636363;"><?php echo e($archiveCount); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </a>

            <a href="<?php echo e(route('notes.trash')); ?>" class="sidebar-link <?php echo e(request()->routeIs('notes.trash') ? 'active' : ''); ?>">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                <span style="flex:1;">Trash</span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($trashCount > 0): ?><span style="font-size:11px;padding:1px 7px;border-radius:99px;background:#e4e4e4;color:#636363;"><?php echo e($trashCount); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </a>

            <!-- Folders -->
            <div style="margin-top:20px;">
                <div style="display:flex;align-items:center;justify-content:space-between;padding:0 8px;margin-bottom:8px;">
                    <p style="font-size:10px;font-weight:600;color:#b4b4b4;text-transform:uppercase;letter-spacing:0.08em;margin:0;">Folders</p>
                    <a href="<?php echo e(route('folders.create')); ?>" style="color:#b4b4b4;text-decoration:none;display:flex;" title="New folder">
                        <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    </a>
                </div>

                <?php $sidebarFolders = auth()->user()->folders()->withCount('notes')->get(); ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $sidebarFolders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sFolder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a href="<?php echo e(route('folders.show', $sFolder)); ?>" class="sidebar-link <?php echo e(request()->routeIs('folders.show') && request()->route('folder') && request()->route('folder')->id === $sFolder->id ? 'active' : ''); ?>">
                    <span style="font-size:14px;flex-shrink:0;"><?php echo e($sFolder->emoji ?? '📁'); ?></span>
                    <span style="flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo e($sFolder->name); ?></span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sFolder->notes_count > 0): ?><span style="font-size:11px;padding:1px 7px;border-radius:99px;background:#e4e4e4;color:#636363;flex-shrink:0;"><?php echo e($sFolder->notes_count); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <p style="padding:8px 12px;font-size:12px;color:#b4b4b4;font-style:italic;">No folders yet</p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

        </nav>

        <!-- User footer -->
        <div style="padding:12px 16px;border-top:1px solid #f0f0f0;">
            <div style="display:flex;align-items:center;gap:10px;">

                
                <a href="<?php echo e(route('profile.edit')); ?>" style="flex-shrink:0;text-decoration:none;" title="Edit profil">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::user()->avatar): ?>
                        <img src="<?php echo e(Storage::url(Auth::user()->avatar)); ?>"
                            alt="Avatar"
                            style="width:34px;height:34px;border-radius:50%;object-fit:cover;border:2px solid #f0f0f0;transition:border-color 0.15s;"
                            onmouseover="this.style.borderColor='#1a1a1a';"
                            onmouseout="this.style.borderColor='#f0f0f0';">
                    <?php else: ?>
                        <div style="width:34px;height:34px;border-radius:50%;background:#1a1a1a;display:flex;align-items:center;justify-content:center;border:2px solid #f0f0f0;transition:border-color 0.15s;"
                            onmouseover="this.style.borderColor='#444';"
                            onmouseout="this.style.borderColor='#f0f0f0';">
                            <span style="font-size:13px;font-weight:700;color:white;"><?php echo e(strtoupper(substr(Auth::user()->name,0,1))); ?></span>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </a>

                
                <div style="flex:1;min-width:0;">
                    <a href="<?php echo e(route('profile.edit')); ?>" style="text-decoration:none;">
                        <p style="font-size:13px;font-weight:600;color:#1a1a1a;margin:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo e(Auth::user()->name); ?></p>
                        <p style="font-size:11px;color:#b4b4b4;margin:1px 0 0 0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo e(Auth::user()->email); ?></p>
                    </a>
                </div>

                
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit"
                        style="background:none;border:none;cursor:pointer;color:#b4b4b4;padding:6px;border-radius:8px;display:flex;align-items:center;"
                        title="Keluar"
                        onmouseover="this.style.color='#1a1a1a';this.style.background='#f0f0f0';"
                        onmouseout="this.style.color='#b4b4b4';this.style.background='none';">
                        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- ===== MAIN ===== -->
    <main style="flex:1;display:flex;flex-direction:column;overflow:hidden;">
        <?php echo e($slot); ?>

    </main>

</div>

<script>
function confirmDelete(formId, itemName) {
    Swal.fire({
        title: 'Delete permanently?',
        text: '"' + itemName + '" will be removed forever.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete',
        cancelButtonText: 'Cancel',
        reverseButtons: true,
    }).then(r => { if (r.isConfirmed) document.getElementById(formId).submit(); });
}
let _ast;
function triggerAutoSave() {
    clearTimeout(_ast);
    const el = document.getElementById('auto-save-indicator');
    if (el) el.textContent = 'Saving…';
    _ast = setTimeout(() => {
        if (el) { el.textContent = 'Saved ✓'; setTimeout(() => { if(el) el.textContent = 'Auto-save on'; }, 2000); }
    }, 1200);
}
</script>
<?php echo $__env->yieldPushContent('scripts'); ?>
<?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

</body>
</html>
<?php /**PATH /Users/muhammadsahelfadillah/Downloads/mynotepad 2/resources/views/components/app-layout.blade.php ENDPATH**/ ?>