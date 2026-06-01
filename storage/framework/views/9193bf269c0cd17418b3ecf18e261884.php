<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot Password</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen grid-bg flex items-center justify-center p-4 bg-white">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-12 h-12 bg-ink-900 rounded-2xl mb-4 shadow-elevated">
                <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-ink-900">Reset Password</h1>
            <p class="text-sm text-ink-400 mt-1">Password reset is not configured</p>
        </div>
        <div class="bg-white rounded-3xl shadow-elevated border border-ink-100 p-8 text-center">
            <p class="text-ink-600 text-sm mb-6">
                Password reset via email is not enabled in this demo.<br>
                Please use the demo credentials to sign in.
            </p>
            <div class="bg-ink-50 rounded-2xl p-4 mb-6 text-left space-y-2">
                <p class="text-xs font-semibold text-ink-500 uppercase tracking-wider mb-2">Demo Accounts</p>
                <p class="text-sm text-ink-700"><span class="font-medium">Admin:</span> admin@serene.com / admin123</p>
                <p class="text-sm text-ink-700"><span class="font-medium">Demo:</span> demo@serene.com / demo123</p>
            </div>
            <a href="<?php echo e(route('login')); ?>" class="btn-primary w-full block text-center py-3 rounded-xl">
                ← Back to Sign In
            </a>
        </div>
    </div>
</body>
</html>
<?php /**PATH /Users/muhammadsahelfadillah/Downloads/mynotepad 2/resources/views/auth/forgot-password.blade.php ENDPATH**/ ?>