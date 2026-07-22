

<?php $__env->startSection('title', 'Dashboard - TaskKo'); ?>

<?php $__env->startSection('content'); ?>
<div class="fade-in">
    
    <div class="mb-8">
        <h1 class="text-3xl font-black text-charcoal">
            Dashboard <span class="text-terracotta">.</span>
        </h1>
        <p class="text-warm-gray mt-1 font-semibold">Your tasks, your way — let's make it fun!</p>
    </div>

    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-warm-border hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex items-center">
                <div class="p-3 bg-[#FDF2EC] rounded-xl group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-6 h-6 text-terracotta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-warm-gray font-semibold">Total Tasks</p>
                    <p class="text-2xl font-black text-charcoal"><?php echo e($stats['total']); ?></p>
                </div>
            </div>
        </div>

        
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-warm-border hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex items-center">
                <div class="p-3 bg-[#FEF6E9] rounded-xl group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-6 h-6 text-terracotta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-warm-gray font-semibold">Pending</p>
                    <p class="text-2xl font-black text-charcoal"><?php echo e($stats['pending']); ?></p>
                </div>
            </div>
        </div>

        
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-warm-border hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex items-center">
                <div class="p-3 bg-[#FFF0EB] rounded-xl group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-6 h-6 text-coral" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-warm-gray font-semibold">In Progress</p>
                    <p class="text-2xl font-black text-charcoal"><?php echo e($stats['in_progress']); ?></p>
                </div>
            </div>
        </div>

        
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-warm-border hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex items-center">
                <div class="p-3 bg-[#EDF7ED] rounded-xl group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-6 h-6 text-sage-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-warm-gray font-semibold">Completed</p>
                    <p class="text-2xl font-black text-charcoal"><?php echo e($stats['completed']); ?></p>
                </div>
            </div>
        </div>
    </div>

    
    <?php if($tasks->count() > 0): ?>
    <div class="mb-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-charcoal">All Tasks</h2>
            <a href="<?php echo e(route('tasks.create')); ?>" class="inline-flex items-center gap-1 text-terracotta hover:text-terracotta-dark text-sm font-bold transition hover:-translate-y-0.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Task
            </a>
        </div>

        
        <div class="flex gap-2 mb-6 bg-white rounded-xl p-1.5 border border-warm-border shadow-sm w-fit">
            <button type="button" onclick="setGroupMode('status')" id="btn-group-status" class="group-tab px-4 py-2 rounded-lg text-sm font-bold transition-all duration-200 bg-terracotta text-white shadow-sm">
                By Status
            </button>
            <button type="button" onclick="setGroupMode('priority')" id="btn-group-priority" class="group-tab px-4 py-2 rounded-lg text-sm font-bold transition-all duration-200 text-warm-gray hover:bg-light-gray">
                By Priority
            </button>
            <button type="button" onclick="setGroupMode('none')" id="btn-group-none" class="group-tab px-4 py-2 rounded-lg text-sm font-bold transition-all duration-200 text-warm-gray hover:bg-light-gray">
                All
            </button>
        </div>
    </div>
    <?php endif; ?>

    <?php if($tasks->count() > 0): ?>
        
        <div id="group-status" class="group-section space-y-8">
            <?php
                $statusOrder = ['pending' => 'Pending', 'in_progress' => 'In Progress', 'completed' => 'Completed'];
                $statusColors = ['pending' => 'text-terracotta', 'in_progress' => 'text-coral', 'completed' => 'text-sage-dark'];
                $statusBg = ['pending' => 'bg-[#FDF2EC]', 'in_progress' => 'bg-[#FFF0EB]', 'completed' => 'bg-[#EDF7ED]'];
            ?>
            <?php $__currentLoopData = $statusOrder; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $statusKey => $statusLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $groupedTasks = $tasks->where('status', $statusKey);
                ?>
                <?php if($groupedTasks->count() > 0): ?>
                    <div class="group-block">
                        <div class="flex items-center gap-3 mb-3 task-group-header task-group-<?php echo e($statusKey); ?>">
                            <h3 class="text-lg font-black <?php echo e($statusColors[$statusKey]); ?>"><?php echo e($statusLabel); ?></h3>
                            <span class="px-2.5 py-0.5 <?php echo e($statusBg[$statusKey]); ?> <?php echo e($statusColors[$statusKey]); ?> text-xs font-bold rounded-full"><?php echo e($groupedTasks->count()); ?></span>
                        </div>
                        <div class="space-y-3">
                            <?php $__currentLoopData = $groupedTasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php echo $__env->make('tasks._task_card', ['task' => $task], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <div id="group-priority" class="group-section hidden space-y-8">
            <?php
                $priorityOrder = ['high' => 'High Priority', 'medium' => 'Medium Priority', 'low' => 'Low Priority'];
                $priorityColors = ['high' => 'text-red-600', 'medium' => 'text-terracotta', 'low' => 'text-sage-dark'];
                $priorityBg = ['high' => 'bg-red-50', 'medium' => 'bg-[#FDF2EC]', 'low' => 'bg-[#EDF7ED]'];
            ?>
            <?php $__currentLoopData = $priorityOrder; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $priorityKey => $priorityLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $groupedTasks = $tasks->where('priority', $priorityKey);
                ?>
                <?php if($groupedTasks->count() > 0): ?>
                    <div class="group-block">
                        <div class="flex items-center gap-3 mb-3 task-group-header task-group-<?php echo e($priorityKey); ?>">
                            <h3 class="text-lg font-black <?php echo e($priorityColors[$priorityKey]); ?>"><?php echo e($priorityLabel); ?></h3>
                            <span class="px-2.5 py-0.5 <?php echo e($priorityBg[$priorityKey]); ?> <?php echo e($priorityColors[$priorityKey]); ?> text-xs font-bold rounded-full"><?php echo e($groupedTasks->count()); ?></span>
                        </div>
                        <div class="space-y-3">
                            <?php $__currentLoopData = $groupedTasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php echo $__env->make('tasks._task_card', ['task' => $task], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <div id="group-none" class="group-section hidden space-y-3">
            <?php $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo $__env->make('tasks._task_card', ['task' => $task], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="mt-6">
            <?php echo e($tasks->links()); ?>

        </div>
    <?php else: ?>
        
        <div class="bg-white rounded-2xl shadow-sm border border-warm-border p-12 text-center hover:shadow-lg transition-shadow duration-300">
            <div class="mb-4 float-animation">
                <svg class="w-20 h-20 text-warm-border mx-auto" viewBox="0 0 100 100" fill="none">
                    <rect x="20" y="15" width="60" height="70" rx="8" stroke="currentColor" stroke-width="3" fill="none"/>
                    <path d="M35 15V10C35 7.23858 37.2386 5 40 5H60C62.7614 5 65 7.23858 65 10V15" stroke="currentColor" stroke-width="3"/>
                    <circle cx="40" cy="35" r="4" fill="currentColor"/>
                    <circle cx="40" cy="50" r="4" fill="currentColor"/>
                    <circle cx="40" cy="65" r="4" fill="currentColor"/>
                    <path d="M52 33L58 39L68 29" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M52 48L58 54L68 44" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M52 63L58 69L68 59" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-charcoal mb-1">No tasks yet!</h3>
            <p class="text-warm-gray mb-6 font-semibold">Let's organize, prioritize, and crush them with a smile.</p>
            <a href="<?php echo e(route('tasks.create')); ?>" class="inline-flex items-center gap-2 px-6 py-3 bg-terracotta text-white rounded-xl hover:bg-terracotta-dark transition-all duration-300 shadow-sm hover:shadow-md hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.98]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Create your first task
            </a>
        </div>
    <?php endif; ?>
</div>

<!-- Toggle Status Confirmation Modal -->
<div class="modal-overlay fixed inset-0 bg-black/40 backdrop-blur-sm z-[100] flex items-center justify-center" id="toggleStatusModal">
    <div class="modal-content bg-white rounded-2xl shadow-xl border border-warm-border p-6 max-w-sm w-full mx-4">
        <div class="text-center">
            <div class="w-14 h-14 rounded-full bg-[#FFF0EB] flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-coral" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
            </div>
            <h3 class="text-lg font-black text-charcoal mb-2">Change Status?</h3>
            <p class="text-warm-gray text-sm font-semibold mb-2" id="toggleStatusMessage">Are you sure you want to change the status?</p>
            <div class="bg-warm-white rounded-xl p-3 border border-warm-border mb-6">
                <p class="text-xs text-warm-gray font-semibold">Current Status</p>
                <p class="text-sm font-bold text-charcoal" id="currentStatusDisplay">—</p>
            </div>
            <div class="flex gap-3 justify-center">
                <button onclick="hideToggleStatusConfirm()" class="px-5 py-2.5 text-sm font-bold text-warm-gray bg-light-gray hover:bg-[#ebe5de] rounded-xl transition">
                    Cancel
                </button>
                <button onclick="submitToggleStatus()" class="px-5 py-2.5 text-sm font-bold text-white bg-coral hover:bg-[#d96b54] rounded-xl transition shadow-sm hover:shadow-md">
                    Yes, Change It
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal-overlay fixed inset-0 bg-black/40 backdrop-blur-sm z-[100] flex items-center justify-center" id="deleteModal">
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
                <p class="text-sm font-bold text-red-700 truncate" id="deleteTaskTitle">—</p>
            </div>
            <div class="flex gap-3 justify-center">
                <button onclick="hideDeleteConfirm()" class="px-5 py-2.5 text-sm font-bold text-warm-gray bg-light-gray hover:bg-[#ebe5de] rounded-xl transition">
                    Cancel
                </button>
                <button onclick="submitDeleteForm()" class="px-5 py-2.5 text-sm font-bold text-white bg-red-500 hover:bg-red-600 rounded-xl transition shadow-sm hover:shadow-md">
                    Yes, Delete It
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let currentToggleFormId = null;
    let currentDeleteFormId = null;

    // Grouping toggle
    function setGroupMode(mode) {
        // Hide all sections
        document.querySelectorAll('.group-section').forEach(el => el.classList.add('hidden'));
        // Show selected
        document.getElementById('group-' + mode).classList.remove('hidden');

        // Update button styles
        document.querySelectorAll('.group-tab').forEach(btn => {
            btn.classList.remove('bg-terracotta', 'text-white', 'shadow-sm');
            btn.classList.add('text-warm-gray', 'hover:bg-light-gray');
        });
        const activeBtn = document.getElementById('btn-group-' + mode);
        activeBtn.classList.remove('text-warm-gray', 'hover:bg-light-gray');
        activeBtn.classList.add('bg-terracotta', 'text-white', 'shadow-sm');

        // Save preference
        localStorage.setItem('taskko_group_mode', mode);
    }

    // Restore saved grouping preference
    document.addEventListener('DOMContentLoaded', function() {
        const savedMode = localStorage.getItem('taskko_group_mode') || 'status';
        setGroupMode(savedMode);
    });

    // Toggle Status
    function confirmToggleStatus(taskId, currentStatus, taskTitle) {
        currentToggleFormId = 'toggle-form-' + taskId;
        document.getElementById('currentStatusDisplay').textContent = currentStatus.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
        document.getElementById('toggleStatusMessage').textContent = 'Change status for "' + taskTitle + '"?';
        document.getElementById('toggleStatusModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function hideToggleStatusConfirm() {
        document.getElementById('toggleStatusModal').classList.remove('active');
        document.body.style.overflow = '';
        currentToggleFormId = null;
    }

    function submitToggleStatus() {
        if (currentToggleFormId) {
            document.getElementById(currentToggleFormId).submit();
        }
    }

    document.getElementById('toggleStatusModal').addEventListener('click', function(e) {
        if (e.target === this) hideToggleStatusConfirm();
    });

    // Delete
    function confirmDeleteTask(taskId, taskTitle) {
        currentDeleteFormId = 'delete-form-' + taskId;
        document.getElementById('deleteTaskTitle').textContent = taskTitle;
        document.getElementById('deleteModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function hideDeleteConfirm() {
        document.getElementById('deleteModal').classList.remove('active');
        document.body.style.overflow = '';
        currentDeleteFormId = null;
    }

    function submitDeleteForm() {
        if (currentDeleteFormId) {
            document.getElementById(currentDeleteFormId).submit();
        }
    }

    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) hideDeleteConfirm();
    });
</script>
<?php $__env->stopSection(); ?>


<?php
    $hasTasks = $tasks->count() > 0;
?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/tasks/index.blade.php ENDPATH**/ ?>