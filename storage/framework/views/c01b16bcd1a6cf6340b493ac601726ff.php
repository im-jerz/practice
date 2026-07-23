
<div class="bg-white rounded-2xl shadow-sm border border-warm-border p-5 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 fade-in group" id="task-card-<?php echo e($task->id); ?>">
    <div class="flex items-start justify-between">
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2 mb-1">
                <h3 class="text-lg font-bold text-charcoal truncate group-hover:text-terracotta transition-colors"><?php echo e($task->title); ?></h3>
                <?php if($task->isOverdue()): ?>
                    <span class="px-2 py-0.5 bg-red-100 text-red-700 text-xs font-bold rounded-full">Overdue</span>
                <?php endif; ?>
            </div>
            <?php if($task->description): ?>
                <p class="text-warm-gray text-sm mt-1 line-clamp-2"><?php echo e($task->description); ?></p>
            <?php endif; ?>
            <div class="flex items-center gap-3 mt-3">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold <?php echo e($task->status_badge_class); ?>" id="status-badge-<?php echo e($task->id); ?>">
                    <?php echo e(ucfirst(str_replace('_', ' ', $task->status))); ?>

                </span>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold <?php echo e($task->priority_badge_class); ?>">
                    <?php echo e(ucfirst($task->priority)); ?>

                </span>
                <?php if($task->due_date): ?>
                    <span class="text-xs text-warm-gray font-semibold">Due: <?php echo e($task->due_date->format('M d, Y')); ?></span>
                <?php endif; ?>
            </div>
        </div>
        <div class="flex items-center gap-1 ml-4">
            <form action="<?php echo e(route('tasks.toggleStatus', $task)); ?>" method="POST" id="toggle-form-<?php echo e($task->id); ?>">
                <?php echo csrf_field(); ?>
                <button type="button" onclick="confirmToggleStatus(<?php echo e($task->id); ?>, '<?php echo e($task->status); ?>', '<?php echo e(addslashes($task->title)); ?>')" class="p-2 text-warm-gray hover:text-terracotta hover:bg-[#FDF2EC] rounded-lg transition-all duration-200 hover:scale-110" title="Toggle Status">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </button>
            </form>
            <a href="<?php echo e(route('tasks.show', $task)); ?>" class="p-2 text-warm-gray hover:text-terracotta hover:bg-[#FDF2EC] rounded-lg transition-all duration-200 hover:scale-110" title="View">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
            </a>
            <a href="<?php echo e(route('tasks.edit', $task)); ?>" class="p-2 text-warm-gray hover:text-terracotta hover:bg-[#FDF2EC] rounded-lg transition-all duration-200 hover:scale-110" title="Edit">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </a>
            <button type="button" onclick="confirmDeleteTask(<?php echo e($task->id); ?>, '<?php echo e(addslashes($task->title)); ?>')" class="p-2 text-warm-gray hover:text-red-500 hover:bg-red-50 rounded-lg transition-all duration-200 hover:scale-110" title="Delete">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button>
            <form action="<?php echo e(route('tasks.destroy', $task)); ?>" method="POST" id="delete-form-<?php echo e($task->id); ?>" class="hidden">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
            </form>
        </div>
    </div>
</div><?php /**PATH /var/www/resources/views/tasks/_task_card.blade.php ENDPATH**/ ?>