<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => ['title' => 'Profil Saya']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Profil Saya']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<div style="flex:1;overflow-y:auto;padding:40px;background:#f8f8f8;" class="grid-bg">
    <div style="max-width:560px;margin:0 auto;">

        
        <div style="margin-bottom:32px;">
            <h1 style="font-size:24px;font-weight:700;color:#1a1a1a;margin:0 0 4px 0;">Profil Saya</h1>
            <p style="font-size:14px;color:#8a8a8a;margin:0;">Kelola informasi akun dan foto profilmu</p>
        </div>

        
        <div style="background:white;border-radius:24px;border:1px solid #f0f0f0;padding:28px;margin-bottom:16px;box-shadow:0 2px 12px rgba(0,0,0,0.04);">
            <h2 style="font-size:15px;font-weight:600;color:#1a1a1a;margin:0 0 20px 0;">Foto Profil</h2>

            <div style="display:flex;align-items:center;gap:24px;">

                
                <div style="position:relative;flex-shrink:0;">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::user()->avatar): ?>
                        <img src="<?php echo e(Storage::url(Auth::user()->avatar)); ?>"
                            alt="Avatar"
                            style="width:88px;height:88px;border-radius:50%;object-fit:cover;border:3px solid #f0f0f0;">
                    <?php else: ?>
                        <div style="width:88px;height:88px;border-radius:50%;background:#1a1a1a;display:flex;align-items:center;justify-content:center;border:3px solid #f0f0f0;">
                            <span style="font-size:32px;font-weight:700;color:white;"><?php echo e(strtoupper(substr(Auth::user()->name, 0, 1))); ?></span>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                
                <div style="flex:1;">
                    <form method="POST" action="<?php echo e(route('profile.avatar')); ?>" enctype="multipart/form-data" id="avatar-form">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PATCH'); ?>

                        <label for="avatar-input"
                            style="display:inline-flex;align-items:center;gap:8px;background:#1a1a1a;color:white;padding:9px 18px;border-radius:12px;font-size:13px;font-weight:600;cursor:pointer;transition:background 0.15s;font-family:'Inter',sans-serif;"
                            onmouseover="this.style.background='#444';"
                            onmouseout="this.style.background='#1a1a1a';">
                            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Upload Foto
                        </label>
                        <input id="avatar-input" type="file" name="avatar" accept="image/*" style="display:none;"
                            onchange="previewAvatar(this); document.getElementById('avatar-form').submit();">

                        <p style="font-size:12px;color:#b4b4b4;margin:8px 0 0 0;">JPG, PNG, WebP. Maks 2MB.</p>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->has('avatar')): ?>
                            <p style="font-size:12px;color:#dc2626;margin:6px 0 0 0;"><?php echo e($errors->first('avatar')); ?></p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </form>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::user()->avatar): ?>
                    <form method="POST" action="<?php echo e(route('profile.avatar.delete')); ?>" style="margin-top:8px;">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button type="submit"
                            style="background:none;border:none;cursor:pointer;font-size:12px;color:#dc2626;padding:0;font-family:'Inter',sans-serif;text-decoration:underline;">
                            Hapus foto
                        </button>
                    </form>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>

        
        <div style="background:white;border-radius:24px;border:1px solid #f0f0f0;padding:28px;box-shadow:0 2px 12px rgba(0,0,0,0.04);">
            <h2 style="font-size:15px;font-weight:600;color:#1a1a1a;margin:0 0 20px 0;">Informasi Akun</h2>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any() && !$errors->has('avatar')): ?>
            <div style="margin-bottom:16px;padding:12px;background:#fef2f2;border:1px solid #fecaca;border-radius:12px;">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <p style="font-size:13px;color:#dc2626;margin:0;"><?php echo e($error); ?></p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <form method="POST" action="<?php echo e(route('profile.update')); ?>" style="display:flex;flex-direction:column;gap:16px;">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

                <div>
                    <label style="display:block;font-size:11px;font-weight:600;color:#636363;margin-bottom:6px;text-transform:uppercase;letter-spacing:0.06em;">Nama</label>
                    <input type="text" name="name" value="<?php echo e(Auth::user()->name); ?>" required
                        class="input-field" placeholder="Nama kamu">
                </div>

                <div>
                    <label style="display:block;font-size:11px;font-weight:600;color:#636363;margin-bottom:6px;text-transform:uppercase;letter-spacing:0.06em;">Email</label>
                    <input type="email" value="<?php echo e(Auth::user()->email); ?>" disabled
                        style="width:100%;background:#f8f8f8;border:1px solid #e4e4e4;border-radius:12px;padding:12px 16px;font-size:14px;color:#8a8a8a;box-sizing:border-box;cursor:not-allowed;">
                    <p style="font-size:11px;color:#b4b4b4;margin:4px 0 0 0;">Email tidak bisa diubah</p>
                </div>

                <div style="display:flex;gap:10px;padding-top:4px;">
                    <a href="<?php echo e(route('notes.all')); ?>"
                        style="flex:1;text-align:center;padding:11px;background:#f0f0f0;color:#444;border-radius:12px;font-size:13px;font-weight:600;text-decoration:none;transition:background 0.15s;"
                        onmouseover="this.style.background='#e4e4e4';"
                        onmouseout="this.style.background='#f0f0f0';">
                        Batal
                    </a>
                    <button type="submit" class="btn-primary" style="flex:1;padding:11px;">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;margin-top:16px;">
            <?php
                $totalNotes  = Auth::user()->notes()->whereNull('deleted_at')->count();
                $totalFolders = Auth::user()->folders()->count();
                $joinedDays  = Auth::user()->created_at->diffInDays(now());
            ?>
            <div style="background:white;border-radius:16px;border:1px solid #f0f0f0;padding:16px;text-align:center;">
                <p style="font-size:22px;font-weight:700;color:#1a1a1a;margin:0;"><?php echo e($totalNotes); ?></p>
                <p style="font-size:11px;color:#b4b4b4;margin:2px 0 0 0;">Catatan</p>
            </div>
            <div style="background:white;border-radius:16px;border:1px solid #f0f0f0;padding:16px;text-align:center;">
                <p style="font-size:22px;font-weight:700;color:#1a1a1a;margin:0;"><?php echo e($totalFolders); ?></p>
                <p style="font-size:11px;color:#b4b4b4;margin:2px 0 0 0;">Folder</p>
            </div>
            <div style="background:white;border-radius:16px;border:1px solid #f0f0f0;padding:16px;text-align:center;">
                <p style="font-size:22px;font-weight:700;color:#1a1a1a;margin:0;"><?php echo e($joinedDays); ?></p>
                <p style="font-size:11px;color:#b4b4b4;margin:2px 0 0 0;">Hari bergabung</p>
            </div>
        </div>

    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function previewAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.querySelector('img[alt="Avatar"]');
            if (img) img.src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
<?php $__env->stopPush(); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4619374cef299e94fd7263111d0abc69)): ?>
<?php $attributes = $__attributesOriginal4619374cef299e94fd7263111d0abc69; ?>
<?php unset($__attributesOriginal4619374cef299e94fd7263111d0abc69); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4619374cef299e94fd7263111d0abc69)): ?>
<?php $component = $__componentOriginal4619374cef299e94fd7263111d0abc69; ?>
<?php unset($__componentOriginal4619374cef299e94fd7263111d0abc69); ?>
<?php endif; ?>
<?php /**PATH /Users/muhammadsahelfadillah/Downloads/mynotepad 2/resources/views/profile/edit.blade.php ENDPATH**/ ?>