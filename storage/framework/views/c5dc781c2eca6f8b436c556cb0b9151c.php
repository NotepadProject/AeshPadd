<div style="position:relative;">

    
    <div style="position:relative;">
        <svg style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:#b4b4b4;pointer-events:none;"
            width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
        </svg>

        <input
            type="text"
            wire:model.live.debounce.250ms="search"
            placeholder="Search notes…"
            style="width:100%;padding:8px 30px 8px 30px;background:white;border:1px solid #e4e4e4;border-radius:12px;font-size:13px;color:#1a1a1a;outline:none;box-sizing:border-box;font-family:'Inter',sans-serif;transition:all 0.15s;"
            onfocus="this.style.borderColor='#1a1a1a';this.style.boxShadow='0 0 0 2px rgba(26,26,26,0.08)';"
            onblur="this.style.borderColor='#e4e4e4';this.style.boxShadow='none';"
        >

        
        <div wire:loading style="position:absolute;right:8px;top:50%;transform:translateY(-50%);">
            <svg style="animation:spin 0.8s linear infinite;color:#b4b4b4;" width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
        </div>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($search): ?>
        <button wire:click="clear"
            style="position:absolute;right:8px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#b4b4b4;padding:2px;display:flex;align-items:center;"
            wire:loading.remove>
            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOpen): ?>
    <div style="position:absolute;top:calc(100% + 6px);left:0;right:0;background:white;border:1px solid #e4e4e4;border-radius:16px;box-shadow:0 8px 30px rgba(0,0,0,0.10);z-index:999;overflow:hidden;max-height:380px;overflow-y:auto;">

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($results->count() > 0): ?>

        <div style="padding:6px;">
            <p style="font-size:10px;font-weight:600;color:#b4b4b4;text-transform:uppercase;letter-spacing:0.06em;padding:8px 10px 4px;margin:0;">
                <?php echo e($results->count()); ?> hasil ditemukan
            </p>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $note): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <a href="<?php echo e(route('notes.show', $note)); ?>"
                wire:click="clear"
                style="display:flex;align-items:flex-start;gap:10px;padding:10px;border-radius:12px;text-decoration:none;transition:background 0.15s;"
                onmouseover="this.style.background='#f8f8f8';"
                onmouseout="this.style.background='transparent';">

                
                <div style="width:32px;height:32px;background:#f0f0f0;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px;">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($note->is_pinned): ?>
                        <svg width="14" height="14" fill="#8a8a8a" viewBox="0 0 24 24"><path d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                    <?php elseif($note->is_favorite): ?>
                        <svg width="14" height="14" fill="#f59e0b" viewBox="0 0 24 24"><path d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                    <?php else: ?>
                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="#8a8a8a" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                
                <div style="flex:1;min-width:0;">
                    <p style="font-size:13px;font-weight:600;color:#1a1a1a;margin:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                        <?php echo preg_replace('/(' . preg_quote($search, '/') . ')/i',
                            '<mark style="background:#fef08a;border-radius:3px;padding:0 2px;font-weight:600;">$1</mark>',
                            e($note->title ?: 'Tanpa Judul')); ?>

                    </p>
                    <p style="font-size:11px;color:#8a8a8a;margin:2px 0 0 0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                        <?php echo preg_replace('/(' . preg_quote($search, '/') . ')/i',
                            '<mark style="background:#fef08a;border-radius:3px;padding:0 2px;">$1</mark>',
                            e(Str::limit(strip_tags($note->content ?? ''), 60) ?: 'Tidak ada konten')); ?>

                    </p>
                    <div style="display:flex;align-items:center;gap:6px;margin-top:4px;">
                        <span style="font-size:10px;color:#d1d1d1;"><?php echo e($note->updated_at->diffForHumans()); ?></span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($note->folder): ?>
                        <span style="font-size:10px;background:#f0f0f0;color:#8a8a8a;padding:1px 6px;border-radius:99px;"><?php echo e($note->folder->emoji ?? '📁'); ?> <?php echo e($note->folder->name); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </a>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>

        <?php else: ?>

        
        <div style="padding:24px;text-align:center;">
            <div style="font-size:28px;margin-bottom:8px;">🔍</div>
            <p style="font-size:13px;font-weight:600;color:#444;margin:0 0 4px 0;">Tidak ditemukan</p>
            <p style="font-size:12px;color:#b4b4b4;margin:0;">Tidak ada catatan untuk "<?php echo e($search); ?>"</p>
        </div>

        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

</div>

<style>
@keyframes spin { from{transform:rotate(0deg);}to{transform:rotate(360deg);} }
</style>
<?php /**PATH /Users/muhammadsahelfadillah/Downloads/mynotepad 2/resources/views/livewire/sidebar-search.blade.php ENDPATH**/ ?>