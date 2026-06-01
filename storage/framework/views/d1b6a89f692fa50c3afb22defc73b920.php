
<div class="flex flex-col h-full overflow-hidden bg-white">

    
    <div class="flex items-center justify-between px-6 py-3 border-b border-ink-100 flex-shrink-0">
        <div class="flex items-center gap-2">
            
            <form method="POST" action="<?php echo e(route('notes.toggle-pin', $note)); ?>">
                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                <button type="submit" title="<?php echo e($note->is_pinned ? 'Unpin' : 'Pin'); ?>"
                    class="p-1.5 rounded-lg transition-all <?php echo e($note->is_pinned ? 'text-ink-900 bg-ink-100' : 'text-ink-400 hover:text-ink-700 hover:bg-ink-50'); ?>">
                    <svg class="w-4 h-4" fill="<?php echo e($note->is_pinned ? 'currentColor' : 'none'); ?>" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                    </svg>
                </button>
            </form>

            
            <form method="POST" action="<?php echo e(route('notes.toggle-favorite', $note)); ?>">
                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                <button type="submit" title="<?php echo e($note->is_favorite ? 'Unfavorite' : 'Favorite'); ?>"
                    class="p-1.5 rounded-lg transition-all <?php echo e($note->is_favorite ? 'text-amber-500 bg-amber-50' : 'text-ink-400 hover:text-amber-500 hover:bg-amber-50'); ?>">
                    <svg class="w-4 h-4" fill="<?php echo e($note->is_favorite ? 'currentColor' : 'none'); ?>" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                    </svg>
                </button>
            </form>

            
            <form method="POST" action="<?php echo e(route('notes.toggle-archive', $note)); ?>">
                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                <button type="submit" title="<?php echo e($note->is_archived ? 'Unarchive' : 'Archive'); ?>"
                    class="p-1.5 rounded-lg transition-all <?php echo e($note->is_archived ? 'text-blue-600 bg-blue-50' : 'text-ink-400 hover:text-blue-600 hover:bg-blue-50'); ?>">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                    </svg>
                </button>
            </form>
        </div>

        <div class="flex items-center gap-3">
            
            <span id="auto-save-indicator" class="text-xs text-ink-300 flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-green-400 auto-save-dot inline-block"></span>
                Auto-save on
            </span>

            
            <form method="POST" action="<?php echo e(route('notes.destroy', $note)); ?>" id="trash-note-<?php echo e($note->id); ?>">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button type="button" onclick="confirmDelete('trash-note-<?php echo e($note->id); ?>', '<?php echo e(addslashes($note->title ?: 'Untitled')); ?>')"
                    class="text-ink-400 hover:text-red-500 p-1.5 rounded-lg hover:bg-red-50 transition-all" title="Move to trash">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>

    
    <form method="POST" action="<?php echo e(route('notes.update', $note)); ?>" id="note-edit-form" class="flex-1 flex flex-col overflow-hidden">
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

        <div class="flex-1 overflow-y-auto px-8 py-6">

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($note->folder): ?>
            <div class="mb-3">
                <span class="text-xs bg-ink-100 text-ink-500 px-2.5 py-1 rounded-full font-medium">
                    <?php echo e($note->folder->emoji ?? '📁'); ?> <?php echo e($note->folder->name); ?>

                </span>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <input type="text" name="title" id="note-title" value="<?php echo e($note->title); ?>"
                placeholder="Untitled"
                oninput="triggerAutoSave(<?php echo e($note->id); ?>)"
                class="w-full text-3xl font-bold text-ink-900 bg-transparent border-none outline-none placeholder-ink-200 mb-4 resize-none leading-tight">

            
            <div class="flex items-center gap-4 mb-6 text-xs text-ink-400">
                <span>Edited <?php echo e($note->updated_at->format('M j, Y · g:ia')); ?></span>
                <span><?php echo e(str_word_count(strip_tags($note->content ?? ''))); ?> words</span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($note->folder): ?>
                <span>In <strong class="text-ink-600"><?php echo e($note->folder->name); ?></strong></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            
            <textarea name="content" id="note-content"
                placeholder="Start writing…"
                oninput="triggerAutoSave(<?php echo e($note->id); ?>)"
                class="w-full flex-1 bg-transparent border-none outline-none text-ink-700 text-base leading-relaxed placeholder-ink-200 resize-none min-h-[400px]"><?php echo e($note->content); ?></textarea>

            
            <input type="hidden" name="folder_id" value="<?php echo e($note->folder_id); ?>">
            <input type="hidden" name="is_pinned" value="<?php echo e($note->is_pinned); ?>">
            <input type="hidden" name="is_favorite" value="<?php echo e($note->is_favorite); ?>">
            <input type="hidden" name="is_archived" value="<?php echo e($note->is_archived); ?>">
        </div>

        
        <div class="border-t border-ink-100 px-8 py-3 flex items-center justify-between bg-white flex-shrink-0">
            <div class="flex items-center gap-3">
                <select name="folder_id" class="text-xs bg-ink-50 border border-ink-200 rounded-lg px-2 py-1.5 text-ink-600 focus:outline-none focus:ring-1 focus:ring-ink-900">
                    <option value="">No folder</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = auth()->user()->folders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $folder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <option value="<?php echo e($folder->id); ?>" <?php echo e($note->folder_id == $folder->id ? 'selected' : ''); ?>>
                        <?php echo e($folder->emoji ?? '📁'); ?> <?php echo e($folder->name); ?>

                    </option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>
            </div>
            <button type="submit" class="btn-primary text-xs py-2 px-4">
                Save changes
            </button>
        </div>
    </form>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
// Auto-submit form on content/title change (debounced)
let formTimer;
document.querySelectorAll('#note-edit-form input, #note-edit-form textarea').forEach(el => {
    el.addEventListener('input', function() {
        clearTimeout(formTimer);
        formTimer = setTimeout(() => {
            document.getElementById('note-edit-form').submit();
        }, 3000);
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH /Users/muhammadsahelfadillah/Downloads/mynotepad 2/resources/views/notes/_editor.blade.php ENDPATH**/ ?>