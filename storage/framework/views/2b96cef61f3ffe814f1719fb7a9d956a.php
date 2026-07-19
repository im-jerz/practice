<?php $__env->startSection('title', $task->title); ?>

<?php $__env->startSection('content'); ?>
<div class="fade-in max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="<?php echo e(route('tasks.index')); ?>" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">&larr; Back to Tasks</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border p-8">
        <div class="flex items-start justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900"><?php echo e($task->title); ?></h1>
                <div class="flex items-center gap-3 mt-2">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium <?php echo e($task->status_badge_class); ?>">
                        <?php echo e(ucfirst(str_replace('_', ' ', $task->status))); ?>

                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium <?php echo e($task->priority_badge_class); ?>">
                        <?php echo e(ucfirst($task->priority)); ?> Priority
                    </span>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="<?php echo e(route('tasks.edit', $task)); ?>" class="p-2 text-gray-400 hover:text-yellow-600 transition" title="Edit">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </a>
                <form action="<?php echo e(route('tasks.destroy', $task)); ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this task?')">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="p-2 text-gray-400 hover:text-red-600 transition" title="Delete">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>

        <hr class="my-6">

        <div class="space-y-4">
            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-1">Description</h3>
                <p class="text-gray-900"><?php echo e($task->description ?? 'No description provided.'); ?></p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Created</h3>
                    <p class="text-gray-900"><?php echo e($task->created_at->format('M d, Y \a\t g:i A')); ?></p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Last Updated</h3>
                    <p class="text-gray-900"><?php echo e($task->updated_at->format('M d, Y \a\t g:i A')); ?></p>
                </div>
            </div>

            <?php if($task->due_date): ?>
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Due Date</h3>
                    <p class="text-gray-900 <?php echo e($task->isOverdue() ? 'text-red-600 font-medium' : ''); ?>">
                        <?php echo e($task->due_date->format('M d, Y')); ?>

                        <?php if($task->isOverdue()): ?>
                            (Overdue)
                        <?php endif; ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-8 flex gap-3">
            <form action="<?php echo e(route('tasks.toggleStatus', $task)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="px-4 py-2.5 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg transition">
                    Change Status
                </button>
            </form>
            <a href="<?php echo e(route('tasks.edit', $task)); ?>" class="px-4 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                Edit Task
            </a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/tasks/show.blade.php ENDPATH**/ ?>