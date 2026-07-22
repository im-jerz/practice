

<?php $__env->startSection('title', $task->title); ?>

<?php $__env->startSection('content'); ?>
<div class="fade-in max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="<?php echo e(route('tasks.index')); ?>" class="inline-flex items-center gap-1 text-terracotta hover:text-terracotta-dark text-sm font-bold transition hover:-translate-y-0.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Back to Tasks
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-warm-border p-8 hover:shadow-lg transition-shadow duration-300 slide-in" id="task-detail-card">
        <div class="flex items-start justify-between mb-6">
            <div>
                <h1 class="text-2xl font-black text-charcoal"><?php echo e($task->title); ?></h1>
                <div class="flex items-center gap-3 mt-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold <?php echo e($task->status_badge_class); ?>" id="detail-status-badge">
                        <?php echo e(ucfirst(str_replace('_', ' ', $task->status))); ?>

                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold <?php echo e($task->priority_badge_class); ?>">
                        <?php echo e(ucfirst($task->priority)); ?> Priority
                    </span>
                </div>
            </div>
            <div class="flex items-center gap-1">
                <a href="<?php echo e(route('tasks.edit', $task)); ?>" class="p-2 text-warm-gray hover:text-terracotta hover:bg-[#FDF2EC] rounded-lg transition-all duration-200 hover:scale-110" title="Edit">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </a>
                <button type="button" onclick="confirmDeleteDetail()" class="p-2 text-warm-gray hover:text-red-500 hover:bg-red-50 rounded-lg transition-all duration-200 hover:scale-110" title="Delete">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
                <form action="<?php echo e(route('tasks.destroy', $task)); ?>" method="POST" id="delete-detail-form" class="hidden">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                </form>
            </div>
        </div>

        <hr class="my-6 border-warm-border">

        <div class="space-y-5">
            <div>
                <h3 class="text-xs font-black text-warm-gray uppercase tracking-wider mb-2">Description</h3>
                <p class="text-charcoal leading-relaxed font-semibold"><?php echo e($task->description ?? 'No description provided.'); ?></p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="bg-warm-white rounded-xl p-4 border border-warm-border hover:shadow-sm transition-shadow duration-200">
                    <h3 class="text-xs font-black text-warm-gray uppercase tracking-wider mb-1">Created</h3>
                    <p class="text-charcoal font-bold"><?php echo e($task->created_at->format('M d, Y \a\t g:i A')); ?></p>
                </div>
                <div class="bg-warm-white rounded-xl p-4 border border-warm-border hover:shadow-sm transition-shadow duration-200">
                    <h3 class="text-xs font-black text-warm-gray uppercase tracking-wider mb-1">Last Updated</h3>
                    <p class="text-charcoal font-bold"><?php echo e($task->updated_at->format('M d, Y \a\t g:i A')); ?></p>
                </div>
            </div>

            <?php if($task->due_date): ?>
                <div class="bg-warm-white rounded-xl p-4 border border-warm-border hover:shadow-sm transition-shadow duration-200">
                    <h3 class="text-xs font-black text-warm-gray uppercase tracking-wider mb-1">Due Date</h3>
                    <p class="text-charcoal font-bold <?php echo e($task->isOverdue() ? 'text-red-600' : ''); ?>">
                        <?php echo e($task->due_date->format('M d, Y')); ?>

                        <?php if($task->isOverdue()): ?>
                            <span class="text-red-600">(Overdue)</span>
                        <?php endif; ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-8 flex gap-3">
            <form action="<?php echo e(route('tasks.toggleStatus', $task)); ?>" method="POST" id="toggle-detail-form">
                <?php echo csrf_field(); ?>
                <button type="button" onclick="confirmToggleStatusDetail()" class="inline-flex items-center gap-2 px-5 py-3 text-sm font-bold text-white bg-terracotta hover:bg-terracotta-dark rounded-xl transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.98]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Change Status
                </button>
            </form>
            <a href="<?php echo e(route('tasks.edit', $task)); ?>" class="inline-flex items-center gap-2 px-5 py-3 text-sm font-bold text-warm-gray bg-light-gray hover:bg-[#ebe5de] rounded-xl transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit Task
            </a>
        </div>
    </div>
</div>

<!-- Toggle Status Confirmation Modal -->
<div class="modal-overlay fixed inset-0 bg-black/40 backdrop-blur-sm z-[100] flex items-center justify-center" id="toggleStatusDetailModal">
    <div class="modal-content bg-white rounded-2xl shadow-xl border border-warm-border p-6 max-w-sm w-full mx-4">
        <div class="text-center">
            <div class="w-14 h-14 rounded-full bg-[#FFF0EB] flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-coral" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
            </div>
            <h3 class="text-lg font-black text-charcoal mb-2">Change Status?</h3>
            <p class="text-warm-gray text-sm font-semibold mb-2">Are you sure you want to change the status of this task?</p>
            <div class="bg-warm-white rounded-xl p-3 border border-warm-border mb-6">
                <p class="text-xs text-warm-gray font-semibold">Current Status</p>
                <p class="text-sm font-bold text-charcoal" id="detailCurrentStatus"><?php echo e(ucfirst(str_replace('_', ' ', $task->status))); ?></p>
            </div>
            <div class="flex gap-3 justify-center">
                <button onclick="hideToggleStatusDetailConfirm()" class="px-5 py-2.5 text-sm font-bold text-warm-gray bg-light-gray hover:bg-[#ebe5de] rounded-xl transition">
                    Cancel
                </button>
                <button onclick="submitToggleStatusDetail()" class="px-5 py-2.5 text-sm font-bold text-white bg-coral hover:bg-[#d96b54] rounded-xl transition shadow-sm hover:shadow-md">
                    Yes, Change It
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal-overlay fixed inset-0 bg-black/40 backdrop-blur-sm z-[100] flex items-center justify-center" id="deleteDetailModal">
    <div class="modal-content bg-white rounded-2xl shadow-xl border border-warm-border p-6 max-w-sm w-full mx-4">
        <div class="text-center">
            <div class="w-14 h-14 rounded-full bg-red-50 flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>
            <h3 class="text-lg font-black text-charcoal mb-2">Delete Task?</h3>
            <p class="text-warm-gray text-sm font-semibold mb-2">This action cannot be undone.</p>
            <div class="bg-red-50 rounded-xl p-3 border border-red-100 mb-6">
                <p class="text-xs text-red-600 font-semibold">Task to delete:</p>
                <p class="text-sm font-bold text-red-700 truncate"><?php echo e($task->title); ?></p>
            </div>
            <div class="flex gap-3 justify-center">
                <button onclick="hideDeleteDetailConfirm()" class="px-5 py-2.5 text-sm font-bold text-warm-gray bg-light-gray hover:bg-[#ebe5de] rounded-xl transition">
                    Cancel
                </button>
                <button onclick="submitDeleteDetailForm()" class="px-5 py-2.5 text-sm font-bold text-white bg-red-500 hover:bg-red-600 rounded-xl transition shadow-sm hover:shadow-md">
                    Yes, Delete It
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Toggle Status Detail
    function confirmToggleStatusDetail() {
        document.getElementById('toggleStatusDetailModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function hideToggleStatusDetailConfirm() {
        document.getElementById('toggleStatusDetailModal').classList.remove('active');
        document.body.style.overflow = '';
    }

    function submitToggleStatusDetail() {
        document.getElementById('toggle-detail-form').submit();
    }

    document.getElementById('toggleStatusDetailModal').addEventListener('click', function(e) {
        if (e.target === this) hideToggleStatusDetailConfirm();
    });

    // Delete Detail
    function confirmDeleteDetail() {
        document.getElementById('deleteDetailModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function hideDeleteDetailConfirm() {
        document.getElementById('deleteDetailModal').classList.remove('active');
        document.body.style.overflow = '';
    }

    function submitDeleteDetailForm() {
        document.getElementById('delete-detail-form').submit();
    }

    document.getElementById('deleteDetailModal').addEventListener('click', function(e) {
        if (e.target === this) hideDeleteDetailConfirm();
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/tasks/show.blade.php ENDPATH**/ ?>