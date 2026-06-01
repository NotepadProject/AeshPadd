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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { colors: { ink: { 50:'#f8f8f8',100:'#f0f0f0',200:'#e4e4e4',300:'#d1d1d1',400:'#b4b4b4',500:'#8a8a8a',600:'#636363',700:'#444444',800:'#2a2a2a',900:'#1a1a1a' } } } }
        }
    </script>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(file_exists(public_path('build/manifest.json'))): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <style>
        * { -webkit-font-smoothing: antialiased; }
        body { font-family: 'Inter', system-ui, sans-serif; margin: 0; }
        .input-field {
            width: 100%; background: #f8f8f8; border: 1px solid #e4e4e4;
            border-radius: 12px; padding: 12px 16px; font-size: 14px;
            color: #1a1a1a; outline: none; transition: all 0.15s; box-sizing: border-box;
        }
        .input-field:focus { border-color: #1a1a1a; box-shadow: 0 0 0 3px rgba(26,26,26,0.08); }
        .btn-primary {
            background: #1a1a1a; color: white; padding: 12px 16px; width: 100%;
            border-radius: 12px; font-size: 14px; font-weight: 600; border: none;
            cursor: pointer; transition: background 0.15s; font-family: 'Inter', sans-serif;
        }
        .btn-primary:hover { background: #444; }
        .grid-bg {
            background-image: linear-gradient(rgba(0,0,0,0.04) 1px, transparent 1px), linear-gradient(90deg, rgba(0,0,0,0.04) 1px, transparent 1px);
            background-size: 24px 24px;
        }
        .swal2-popup { border-radius: 20px !important; font-family: 'Inter', sans-serif !important; }
        .swal2-confirm { border-radius: 12px !important; background: #1a1a1a !important; }
    </style>
</head>
<body class="h-full bg-white">

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
<script>document.addEventListener('DOMContentLoaded',()=>Swal.fire({icon:'success',title:<?php echo json_encode(session('success_title', 'Welcome!'), 512) ?>,text:<?php echo json_encode(session('success'), 15, 512) ?>,confirmButtonText:'Continue',timer:4000,timerProgressBar:true}));</script>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('welcome')): ?>
<script>document.addEventListener('DOMContentLoaded',()=>Swal.fire({icon:'success',title:'Welcome back! 👋',text:<?php echo json_encode(session('welcome'), 15, 512) ?>,confirmButtonText:"Let's go",timer:3000,timerProgressBar:true}));</script>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<div class="min-h-screen grid-bg flex items-center justify-center p-4">
    <div class="w-full" style="max-width:420px;">

        <!-- Logo -->
        <div class="text-center mb-8">
            <div style="display:inline-flex;align-items:center;justify-content:center;width:48px;height:48px;background:#1a1a1a;border-radius:16px;margin-bottom:16px;box-shadow:0 8px 30px rgba(0,0,0,0.12);">
                <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </div>
            <h1 style="font-size:24px;font-weight:700;color:#1a1a1a;margin:0;">AeshPadd</h1>
            <p style="font-size:13px;color:#b4b4b4;margin:4px 0 0 0;">Your private, elegant workspace</p>
        </div>

        <!-- Card -->
        <div style="background:white;border-radius:24px;box-shadow:0 8px 40px rgba(0,0,0,0.08);border:1px solid #f0f0f0;padding:32px;">
            <?php echo e($slot); ?>

        </div>

        <p style="text-align:center;font-size:11px;color:#d1d1d1;margin-top:24px;">© <?php echo e(date('Y')); ?> AeshPadd. Crafted with care.</p>
    </div>
</div>

</body>
</html>
<?php /**PATH /Users/muhammadsahelfadillah/Downloads/mynotepad 2/resources/views/components/guest-layout.blade.php ENDPATH**/ ?>