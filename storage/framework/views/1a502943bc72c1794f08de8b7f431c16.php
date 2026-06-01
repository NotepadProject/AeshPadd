<div style="display:flex; flex:1; overflow:hidden;">

    
    <div style="width:320px; flex-shrink:0; border-right:1px solid #f0f0f0; display:flex; flex-direction:column; overflow:hidden; background:white;">

        
        <div style="padding:16px; border-bottom:1px solid #f0f0f0;">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">
                <div>
                    <h2 style="font-size:15px; font-weight:700; color:#1a1a1a; margin:0;">Semua Catatan</h2>
                    <p style="font-size:12px; color:#b4b4b4; margin:2px 0 0 0;">
                        <?php echo e($notes->count()); ?> catatan
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($search): ?>
                            untuk "<strong><?php echo e($search); ?></strong>"
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </p>
                </div>
                <a href="<?php echo e(route('notes.create')); ?>"
                    style="color:#8a8a8a; padding:6px; border-radius:8px; display:flex; text-decoration:none;"
                    onmouseover="this.style.background='#f0f0f0';this.style.color='#1a1a1a';"
                    onmouseout="this.style.background='none';this.style.color='#8a8a8a';"
                    title="Catatan baru">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                </a>
            </div>

            
            <div style="position:relative;">
                <svg style="position:absolute; left:10px; top:50%; transform:translateY(-50%); color:#b4b4b4;"
                    width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
                </svg>
                <input
                    type="text"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Cari catatan…"
                    style="width:100%; padding:9px 12px 9px 32px; background:#f8f8f8; border:1px solid #e4e4e4; border-radius:12px; font-size:13px; color:#1a1a1a; outline:none; box-sizing:border-box; font-family:'Inter',sans-serif;"
                    onfocus="this.style.borderColor='#1a1a1a'; this.style.boxShadow='0 0 0 3px rgba(26,26,26,0.08)';"
                    onblur="this.style.borderColor='#e4e4e4'; this.style.boxShadow='none';"
                >

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($search): ?>
                <button
                    wire:click="$set('search', '')"
                    style="position:absolute; right:8px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; color:#b4b4b4; padding:2px; display:flex;"
                    title="Hapus pencarian">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        
        <div style="flex:1; overflow-y:auto; padding:12px; display:flex; flex-direction:column; gap:8px;">

            
            <div wire:loading style="text-align:center; padding:20px;">
                <div style="display:inline-flex; align-items:center; gap:8px; color:#b4b4b4; font-size:13px;">
                    <svg style="animation:spin 1s linear infinite;" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Mencari…
                </div>
            </div>

            <div wire:loading.remove>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $notes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $note): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a href="<?php echo e(route('notes.show', $note)); ?>" class="note-card"
                    style="display:block; text-decoration:none;">

                    <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:8px; margin-bottom:6px;">
                        <h3 style="font-size:13px; font-weight:600; color:#1a1a1a; margin:0; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; flex:1;">
                            
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($search): ?>
                                <?php echo preg_replace('/(' . preg_quote($search, '/') . ')/i', '<mark style="background:#fef08a;border-radius:3px;padding:0 2px;">$1</mark>', e($note->title ?: 'Tanpa Judul')); ?>

                            <?php else: ?>
                                <?php echo e($note->title ?: 'Tanpa Judul'); ?>

                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </h3>
                        <div style="display:flex; gap:4px; flex-shrink:0;">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($note->is_pinned): ?>
                            <svg width="11" height="11" fill="#8a8a8a" viewBox="0 0 24 24">
                                <path d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                            </svg>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($note->is_favorite): ?>
                            <svg width="11" height="11" fill="#f59e0b" viewBox="0 0 24 24">
                                <path d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                            </svg>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>

                    
                    <p style="font-size:12px; color:#8a8a8a; margin:0; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; line-height:1.5;">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($search): ?>
                            <?php echo preg_replace('/(' . preg_quote($search, '/') . ')/i', '<mark style="background:#fef08a;border-radius:3px;padding:0 2px;">$1</mark>', e(Str::limit(strip_tags($note->content ?? ''), 100) ?: 'Tidak ada konten')); ?>

                        <?php else: ?>
                            <?php echo e(Str::limit(strip_tags($note->content ?? ''), 100) ?: 'Tidak ada konten'); ?>

                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </p>

                    <div style="display:flex; align-items:center; gap:8px; margin-top:8px;">
                        <span style="font-size:11px; color:#d1d1d1;"><?php echo e($note->updated_at->diffForHumans()); ?></span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($note->folder): ?>
                        <span style="font-size:11px; background:#f0f0f0; color:#8a8a8a; padding:2px 8px; border-radius:99px;"><?php echo e($note->folder->emoji ?? '📁'); ?> <?php echo e($note->folder->name); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </a>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                
                <div style="display:flex; flex-direction:column; align-items:center; justify-content:center; padding:48px 24px; text-align:center;">
                    <div style="width:56px; height:56px; background:#f8f8f8; border-radius:20px; display:flex; align-items:center; justify-content:center; margin-bottom:16px;">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($search): ?>
                        <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="#d1d1d1" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
                        </svg>
                        <?php else: ?>
                        <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="#d1d1d1" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($search): ?>
                        <h3 style="font-size:14px; font-weight:600; color:#444; margin:0 0 4px 0;">Tidak ditemukan</h3>
                        <p style="font-size:12px; color:#b4b4b4; margin:0;">Tidak ada catatan yang cocok dengan "<?php echo e($search); ?>"</p>
                        <button wire:click="$set('search', '')"
                            style="margin-top:12px; background:none; border:1px solid #e4e4e4; border-radius:10px; padding:6px 14px; font-size:12px; color:#636363; cursor:pointer; font-family:'Inter',sans-serif;">
                            Hapus pencarian
                        </button>
                    <?php else: ?>
                        <h3 style="font-size:14px; font-weight:600; color:#444; margin:0 0 4px 0;">Belum ada catatan</h3>
                        <p style="font-size:12px; color:#b4b4b4; margin:0 0 12px 0;">Buat catatan pertamamu sekarang</p>
                        <a href="<?php echo e(route('notes.create')); ?>" class="btn-primary" style="font-size:12px; padding:7px 16px;">+ Catatan baru</a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>

    
    <div style="flex:1; display:flex; flex-direction:column; overflow:hidden;">
        <div class="grid-bg" style="flex:1; display:flex; align-items:center; justify-content:center;">
            <div style="text-align:center; max-width:320px;">
                <div style="width:72px; height:72px; background:white; border-radius:24px; display:flex; align-items:center; justify-content:center; margin:0 auto 20px; box-shadow:0 4px 20px rgba(0,0,0,0.06); border:1px solid #f0f0f0;">
                    <svg width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="#d1d1d1" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($search): ?>
                    <h3 style="font-size:16px; font-weight:700; color:#444; margin:0 0 8px 0;">Pilih catatan</h3>
                    <p style="font-size:13px; color:#b4b4b4; line-height:1.6; margin:0;">Klik salah satu hasil pencarian di kiri untuk membukanya</p>
                <?php else: ?>
                    <h3 style="font-size:16px; font-weight:700; color:#444; margin:0 0 8px 0;">Pilih catatan</h3>
                    <p style="font-size:13px; color:#b4b4b4; line-height:1.6; margin:0 0 20px 0;">Pilih catatan dari daftar atau buat yang baru</p>
                    <a href="<?php echo e(route('notes.create')); ?>" class="btn-primary" style="font-size:13px;">+ Buat catatan baru</a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>

</div>

<style>
@keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
</style>
<?php /**PATH /Users/muhammadsahelfadillah/Downloads/mynotepad 2/resources/views/livewire/note-search.blade.php ENDPATH**/ ?>