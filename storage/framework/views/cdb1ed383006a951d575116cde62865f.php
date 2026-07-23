

<?php $__env->startSection('title', 'Create Task'); ?>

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

    <div class="bg-white rounded-2xl shadow-sm border border-warm-border p-8 hover:shadow-lg transition-shadow duration-300 slide-in">
        <div class="flex items-center gap-3 mb-6">
            <div class="p-2 bg-[#FDF2EC] rounded-xl float-animation">
                <svg class="w-6 h-6 text-terracotta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
            </div>
            <h1 class="text-2xl font-black text-charcoal">Create New Task</h1>
        </div>

        <form action="<?php echo e(route('tasks.store')); ?>" method="POST" id="createTaskForm">
            <?php echo csrf_field(); ?>
            <div class="space-y-5">
                <div>
                    <label for="title" class="block text-xs font-black text-charcoal uppercase tracking-wider mb-2">Title *</label>
                    <input type="text" name="title" id="title" value="<?php echo e(old('title')); ?>" required
                        class="w-full rounded-xl border-warm-border shadow-sm focus:border-terracotta focus:ring-terracotta px-4 py-3 border bg-warm-white placeholder-warm-gray/50 font-semibold transition-all duration-200 hover:border-peach-dark <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        placeholder="What needs to get done?">
                    <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-sm text-red-600 font-bold shake"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label for="description" class="block text-xs font-black text-charcoal uppercase tracking-wider mb-2">Description</label>
                    <textarea name="description" id="description" rows="4"
                        class="w-full rounded-xl border-warm-border shadow-sm focus:border-terracotta focus:ring-terracotta px-4 py-3 border bg-warm-white placeholder-warm-gray/50 font-semibold transition-all duration-200 hover:border-peach-dark <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        placeholder="Add some details to help you stay on track..."><?php echo e(old('description')); ?></textarea>
                    <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-sm text-red-600 font-bold shake"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="priority" class="block text-xs font-black text-charcoal uppercase tracking-wider mb-2">Priority *</label>
                        <select name="priority" id="priority"
                            class="w-full rounded-xl border-warm-border shadow-sm focus:border-terracotta focus:ring-terracotta px-4 py-3 border bg-warm-white font-semibold transition-all duration-200 hover:border-peach-dark <?php $__errorArgs = ['priority'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <option value="low" <?php echo e(old('priority') === 'low' ? 'selected' : ''); ?>>Low</option>
                            <option value="medium" <?php echo e(old('priority', 'medium') === 'medium' ? 'selected' : ''); ?>>Medium</option>
                            <option value="high" <?php echo e(old('priority') === 'high' ? 'selected' : ''); ?>>High</option>
                        </select>
                        <?php $__errorArgs = ['priority'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-1 text-sm text-red-600 font-bold shake"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="due_date" class="block text-xs font-black text-charcoal uppercase tracking-wider mb-2">Due Date</label>
                        <input type="date" name="due_date" id="due_date" value="<?php echo e(old('due_date')); ?>"
                            class="w-full rounded-xl border-warm-border shadow-sm focus:border-terracotta focus:ring-terracotta px-4 py-3 border bg-warm-white font-semibold transition-all duration-200 hover:border-peach-dark <?php $__errorArgs = ['due_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['due_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-1 text-sm text-red-600 font-bold shake"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4">
                    <a href="<?php echo e(route('tasks.index')); ?>" class="px-5 py-3 text-sm font-bold text-warm-gray bg-light-gray hover:bg-[#ebe5de] rounded-xl transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0">
                        Cancel
                    </a>
                    <button type="button" onclick="confirmCreateTask()" class="inline-flex items-center gap-2 px-6 py-3 text-sm font-bold text-white bg-terracotta hover:bg-terracotta-dark rounded-xl transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.98]">
                        Create Task
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Create Confirmation Modal -->
<div class="modal-overlay fixed inset-0 bg-black/40 backdrop-blur-sm z-[100] flex items-center justify-center" id="createConfirmModal">
    <div class="modal-content bg-white rounded-2xl shadow-xl border border-warm-border p-6 max-w-sm w-full mx-4">
        <div class="text-center">
            <div class="w-14 h-14 rounded-full bg-[#FDF2EC] flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-terracotta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
            </div>
            <h3 class="text-lg font-black text-charcoal mb-2">Create Task?</h3>
            <p class="text-warm-gray text-sm font-semibold mb-6">Are you sure you want to create this new task?</p>
            <div class="flex gap-3 justify-center">
                <button onclick="hideCreateConfirm()" class="px-5 py-2.5 text-sm font-bold text-warm-gray bg-light-gray hover:bg-[#ebe5de] rounded-xl transition">
                    Cancel
                </button>
                <button onclick="submitCreateForm()" class="px-5 py-2.5 text-sm font-bold text-white bg-terracotta hover:bg-terracotta-dark rounded-xl transition shadow-sm hover:shadow-md">
                    Yes, Create It
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmCreateTask() {
        document.getElementById('createConfirmModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function hideCreateConfirm() {
        document.getElementById('createConfirmModal').classList.remove('active');
        document.body.style.overflow = '';
    }

    function submitCreateForm() {
        document.getElementById('createTaskForm').submit();
    }

    document.getElementById('createConfirmModal').addEventListener('click', function(e) {
        if (e.target === this) hideCreateConfirm();
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/tasks/create.blade.php ENDPATH**/ ?>