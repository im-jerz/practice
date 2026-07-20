<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'TaskKo'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Caveat:wght@500;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --cream: #fef6ee;
            --peach: #fddcb5;
            --peach-dark: #f5c08a;
            --terracotta: #d9735a;
            --terracotta-dark: #c45a3f;
            --coral: #e8836a;
            --sage: #8fb996;
            --sage-dark: #6da376;
            --sage-light: #d4edda;
            --charcoal: #2d2a26;
            --warm-gray: #6b6560;
            --light-gray: #f5f0eb;
            --blush: #fce4e0;
            --white: #ffffff;
            --red: #d94f4f;
            --red-light: #fef0f0;
        }

        body {
            font-family: 'Nunito', -apple-system, sans-serif;
            min-height: 100vh;
            background: var(--cream);
            color: var(--charcoal);
            overflow-x: hidden;
        }

        .auth-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 100vh;
        }

        .brand-panel {
            background: linear-gradient(160deg, #d9735a 0%, #e8836a 40%, #f5c08a 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px;
            position: relative;
            overflow: hidden;
        }

        .brand-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.06'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .brand-content {
            position: relative;
            z-index: 1;
            text-align: center;
            max-width: 380px;
        }

        .brand-illustration {
            margin-bottom: 40px;
            animation: floatIllust 4s ease-in-out infinite;
        }

        @keyframes floatIllust {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }

        .brand-title {
            font-size: 42px;
            font-weight: 900;
            color: var(--white);
            line-height: 1.1;
            margin-bottom: 12px;
            letter-spacing: -1px;
        }

        .brand-title .handwritten {
            font-family: 'Caveat', cursive;
            font-size: 52px;
            font-weight: 700;
            display: block;
            color: var(--cream);
            transform: rotate(-2deg);
            margin-top: 4px;
        }

        .brand-subtitle {
            font-size: 16px;
            color: rgba(255, 255, 255, 0.85);
            font-weight: 600;
            line-height: 1.6;
        }

        .doodle-dots {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 8px;
            z-index: 1;
        }

        .doodle-dots span {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.4);
        }

        .doodle-dots span:nth-child(2) {
            background: rgba(255, 255, 255, 0.7);
            width: 10px;
            height: 10px;
        }

        .form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            position: relative;
        }

        .form-panel::before {
            content: '';
            position: absolute;
            top: 30px;
            right: 30px;
            width: 80px;
            height: 80px;
            border: 3px solid var(--peach);
            border-radius: 50%;
            opacity: 0.5;
        }

        .form-panel::after {
            content: '';
            position: absolute;
            bottom: 40px;
            left: 40px;
            width: 12px;
            height: 12px;
            background: var(--sage);
            border-radius: 3px;
            transform: rotate(45deg);
            opacity: 0.4;
        }

        .form-container {
            width: 100%;
            max-width: 400px;
            animation: slideIn 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .form-header {
            margin-bottom: 36px;
        }

        .form-header .logo-mini {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 28px;
        }

        .logo-mini img {
            transform: rotate(-3deg);
        }

        .logo-mini-text {
            font-size: 20px;
            font-weight: 900;
            color: var(--charcoal);
            letter-spacing: -0.5px;
        }

        .form-header h1 {
            font-size: 30px;
            font-weight: 900;
            color: var(--charcoal);
            margin-bottom: 6px;
            letter-spacing: -0.5px;
        }

        .form-header h1 .accent {
            color: var(--terracotta);
            position: relative;
        }

        .form-header h1 .accent::after {
            content: '';
            position: absolute;
            bottom: 2px;
            left: 0;
            right: 0;
            height: 8px;
            background: var(--peach);
            border-radius: 4px;
            z-index: -1;
        }

        .form-header p {
            font-size: 15px;
            color: var(--warm-gray);
            font-weight: 600;
        }

        .auth-form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 800;
            color: var(--charcoal);
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--warm-gray);
            transition: color 0.2s;
            pointer-events: none;
            opacity: 0.6;
        }

        .form-input {
            width: 100%;
            padding: 13px 14px 13px 42px;
            font-size: 14px;
            font-family: inherit;
            font-weight: 600;
            color: var(--charcoal);
            background: var(--white);
            border: 2.5px solid var(--light-gray);
            border-radius: 12px;
            outline: none;
            transition: all 0.2s ease;
        }

        .form-input::placeholder {
            color: #b8b0a8;
            font-weight: 500;
        }

        .form-input:hover {
            border-color: var(--peach-dark);
        }

        .form-input:focus {
            border-color: var(--terracotta);
            box-shadow: 0 0 0 3px rgba(217, 115, 90, 0.12);
        }

        .input-wrapper:focus-within .input-icon {
            color: var(--terracotta);
            opacity: 1;
        }

        .input-error {
            border-color: var(--red) !important;
            background: var(--red-light) !important;
        }

        .input-error:focus {
            box-shadow: 0 0 0 3px rgba(217, 79, 79, 0.12) !important;
        }

        .form-error {
            font-size: 12px;
            color: var(--red);
            font-weight: 700;
            padding-left: 2px;
            animation: shake 0.3s ease;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-3px); }
            75% { transform: translateX(3px); }
        }

        .form-section-label {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 6px 0 2px;
        }

        .form-section-label::before,
        .form-section-label::after {
            content: '';
            flex: 1;
            height: 2px;
            background: var(--light-gray);
            border-radius: 1px;
        }

        .form-section-label span {
            font-size: 11px;
            font-weight: 800;
            color: var(--sage-dark);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            white-space: nowrap;
        }

        .btn-primary {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 14px 24px;
            font-size: 15px;
            font-weight: 800;
            font-family: inherit;
            color: var(--white);
            background: var(--terracotta);
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            letter-spacing: 0.02em;
            margin-top: 4px;
        }

        .btn-primary:hover {
            background: var(--terracotta-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px -4px rgba(217, 115, 90, 0.4);
        }

        .btn-primary:active {
            transform: translateY(0) scale(0.98);
        }

        .auth-footer {
            text-align: center;
            margin-top: 28px;
        }

        .auth-footer p {
            font-size: 14px;
            color: var(--warm-gray);
            font-weight: 600;
        }

        .auth-link {
            color: var(--terracotta);
            font-weight: 800;
            text-decoration: none;
            transition: color 0.2s;
        }

        .auth-link:hover {
            color: var(--terracotta-dark);
        }

        .corner-star {
            position: absolute;
            opacity: 0.3;
        }

        .corner-star.top-right {
            top: 80px;
            right: 60px;
            animation: spin 12s linear infinite;
        }

        .corner-star.bottom-left {
            bottom: 80px;
            left: 60px;
            animation: spin 15s linear infinite reverse;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: none;
            background: var(--light-gray);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--warm-gray);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            z-index: 2;
        }

        .password-toggle:hover {
            background: var(--peach);
            color: var(--terracotta);
            transform: translateY(-50%) scale(1.1) rotate(-8deg);
        }

        .password-toggle:active {
            transform: translateY(-50%) scale(0.95);
        }

        .password-toggle .eye-open,
        .password-toggle .eye-closed {
            position: absolute;
            transition: opacity 0.2s, transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .password-toggle .eye-closed {
            opacity: 0;
            transform: scale(0.5) rotate(-20deg);
        }

        .password-toggle.is-visible .eye-open {
            opacity: 0;
            transform: scale(0.5) rotate(20deg);
        }

        .password-toggle.is-visible .eye-closed {
            opacity: 1;
            transform: scale(1) rotate(0deg);
        }

        .form-input.has-toggle {
            padding-right: 52px;
        }

        @keyframes eyePop {
            0% { transform: translateY(-50%) scale(1); }
            50% { transform: translateY(-50%) scale(1.25) rotate(-10deg); }
            100% { transform: translateY(-50%) scale(1); }
        }

        .password-toggle.pop {
            animation: eyePop 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        @media (max-width: 900px) {
            .auth-layout {
                grid-template-columns: 1fr;
            }
            .brand-panel {
                padding: 40px 24px;
                min-height: auto;
            }
            .brand-title { font-size: 32px; }
            .brand-title .handwritten { font-size: 40px; }
            .form-panel {
                padding: 32px 24px 48px;
            }
            .form-row { grid-template-columns: 1fr; }
            .corner-star { display: none; }
        }
    </style>
</head>
<body>
    <?php echo $__env->yieldContent('content'); ?>

    <script>
    document.querySelectorAll('.password-toggle').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var input = this.closest('.input-wrapper').querySelector('.form-input');
            var isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            this.classList.toggle('is-visible', isPassword);

            this.classList.remove('pop');
            void this.offsetWidth;
            this.classList.add('pop');
        });
    });
    </script>
</body>
</html>
<?php /**PATH /var/www/resources/views/layouts/auth.blade.php ENDPATH**/ ?>