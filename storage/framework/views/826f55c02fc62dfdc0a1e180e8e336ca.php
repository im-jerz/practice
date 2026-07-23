

<?php $__env->startSection('title', 'Verify Email - TaskKo'); ?>

<?php $__env->startSection('content'); ?>
<div class="auth-layout">
    <div class="brand-panel">
        <div class="brand-content">
            <div class="brand-illustration">
                <img src="<?php echo e(asset('images/logo.png')); ?>" alt="TaskKo" width="180" height="180" style="border-radius: 32px; filter: drop-shadow(0 8px 24px rgba(0,0,0,0.15));">
            </div>
            <h2 class="brand-title">
                One more step
                <span class="handwritten">almost there!</span>
            </h2>
            <p class="brand-subtitle">Check your inbox for the magic code</p>
        </div>
        <div class="doodle-dots">
            <span></span><span></span><span></span>
        </div>
    </div>

    <div class="form-panel">
        <svg class="corner-star top-right" width="24" height="24" viewBox="0 0 24 24" fill="none">
            <path d="M12 2l2.4 7.2H22l-6 4.8 2.4 7.2L12 16.4 5.6 21.2 8 14 2 9.2h7.6z" fill="#d9735a"/>
        </svg>
        <svg class="corner-star bottom-left" width="20" height="20" viewBox="0 0 24 24" fill="none">
            <path d="M12 2l2.4 7.2H22l-6 4.8 2.4 7.2L12 16.4 5.6 21.2 8 14 2 9.2h7.6z" fill="#8fb996"/>
        </svg>

        <div class="form-container">
            <div class="form-header">
                <div class="logo-mini">
                    <img src="<?php echo e(asset('images/logo.png')); ?>" alt="TaskKo" width="38" height="38" style="border-radius: 10px;">
                    <span class="logo-mini-text">TaskKo</span>
                </div>
                <h1>Verify your <span class="accent">email</span></h1>
                <p>We sent a 6-digit code to your email. Paste it below!</p>
            </div>

            <?php if(session('success')): ?>
                <div class="flash-alert flash-success">
                    <div class="flash-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </div>
                    <div class="flash-body">
                        <span class="flash-title">You're all set!</span>
                        <span class="flash-desc"><?php echo e(session('success')); ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <?php if(session('warning')): ?>
                <div class="flash-alert flash-warning">
                    <div class="flash-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    </div>
                    <div class="flash-body">
                        <span class="flash-title">Hold on!</span>
                        <span class="flash-desc"><?php echo e(session('warning')); ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('verify')); ?>" class="auth-form">
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label for="code" class="form-label">Verification Code</label>
                    <div class="input-wrapper">
                        <svg class="input-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                        <input type="text" name="code" id="code" maxlength="6" pattern="[0-9]{6}"
                            class="form-input code-input <?php $__errorArgs = ['code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            placeholder="0 0 0 0 0 0"
                            required autofocus autocomplete="one-time-code" inputmode="numeric">
                    </div>
                    <?php $__errorArgs = ['code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="form-error"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <button type="submit" class="btn-primary">
                    <span>Verify Code</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                </button>
            </form>

            <div class="auth-footer" style="display: flex; flex-direction: column; gap: 12px;">
                <form method="POST" action="<?php echo e(route('verify.resend')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="resend-btn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="23 4 23 10 17 10"/>
                            <path d="M20.49 15a9 9 0 11-2.12-9.36L23 10"/>
                        </svg>
                        Resend Code
                    </button>
                </form>
                <a href="<?php echo e(route('login')); ?>" class="auth-link" style="font-size: 13px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: -2px;">
                        <line x1="19" y1="12" x2="5" y2="12"/>
                        <polyline points="12 19 5 12 12 5"/>
                    </svg>
                    Back to login
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .code-input {
        text-align: center;
        font-size: 28px;
        font-weight: 900;
        letter-spacing: 0.35em;
        font-family: 'Nunito', monospace;
        padding-left: 14px;
        padding-right: 14px;
    }

    .code-input::placeholder {
        letter-spacing: 0.3em;
        font-weight: 700;
        opacity: 0.4;
    }

    .resend-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 20px;
        font-size: 13px;
        font-weight: 700;
        font-family: inherit;
        color: var(--terracotta);
        background: var(--blush);
        border: 2px solid transparent;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s ease;
        width: 100%;
        justify-content: center;
    }

    .resend-btn:hover {
        background: var(--peach);
        border-color: var(--terracotta);
        transform: translateY(-1px);
    }

    .resend-btn:active {
        transform: scale(0.98);
    }

    .flash-alert {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 16px;
        border-radius: 14px;
        margin-bottom: 20px;
        animation: flashSlideIn 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @keyframes flashSlideIn {
        from { opacity: 0; transform: translateY(-8px) scale(0.97); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .flash-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .flash-body {
        display: flex;
        flex-direction: column;
        gap: 2px;
        min-width: 0;
    }

    .flash-title {
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 0.01em;
    }

    .flash-desc {
        font-size: 12px;
        font-weight: 600;
        line-height: 1.4;
    }

    .flash-success {
        background: var(--sage-light);
        border: 2px solid var(--sage);
    }

    .flash-success .flash-icon {
        background: var(--sage);
        color: white;
    }

    .flash-success .flash-title {
        color: var(--sage-dark);
    }

    .flash-success .flash-desc {
        color: var(--sage-dark);
        opacity: 0.8;
    }

    .flash-warning {
        background: #fef3cd;
        border: 2px solid #f59e0b;
    }

    .flash-warning .flash-icon {
        background: #f59e0b;
        color: white;
    }

    .flash-warning .flash-title {
        color: #92400e;
    }

    .flash-warning .flash-desc {
        color: #92400e;
        opacity: 0.8;
    }
</style>

<script>
document.getElementById('code').addEventListener('input', function(e) {
    this.value = this.value.replace(/[^0-9]/g, '');
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/auth/verify.blade.php ENDPATH**/ ?>