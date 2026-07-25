<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Global Supply Chain Risk Intelligence'); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/daisy-theme.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/landing-styles.css')); ?>">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body class="public-dashboard h-full font-sans antialiased flex flex-col">

    
    <nav class="dr-public-header sticky top-0 z-50">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">

                
                <a href="<?php echo e(route('public.landing')); ?>"
                   class="flex items-center gap-2 shrink-0">
                    <span class="text-2xl leading-none">🌼</span>
                    <div>
                        <span class="block text-sm font-extrabold text-amber-600 leading-tight">DaisyRisk</span>
                        <span class="block text-xs font-normal text-slate-500">Global Supply Chain</span>
                    </div>
                </a>

                
                <div class="hidden md:flex items-center space-x-8">
                    <a href="<?php echo e(route('welcome')); ?>" 
                       class="text-slate-600 hover:text-amber-600 font-medium text-sm transition-colors">
                        Home
                    </a>
                    <a href="<?php echo e(route('landing.about')); ?>" 
                       class="text-slate-600 hover:text-amber-600 font-medium text-sm transition-colors">
                        About
                    </a>
                    <a href="<?php echo e(route('landing.countries')); ?>" 
                       class="text-slate-600 hover:text-amber-600 font-medium text-sm transition-colors">
                        Countries
                    </a>
                    <a href="<?php echo e(route('landing.ports')); ?>" 
                       class="text-slate-600 hover:text-amber-600 font-medium text-sm transition-colors">
                        Ports
                    </a>
                    <a href="<?php echo e(route('landing.contact')); ?>" 
                       class="text-slate-600 hover:text-amber-600 font-medium text-sm transition-colors">
                        Contact
                    </a>
                    <a href="<?php echo e(route('info.data-sources')); ?>" 
                       class="text-slate-600 hover:text-amber-600 font-medium text-sm transition-colors">
                        Data Sources
                    </a>
                    <a href="<?php echo e(route('info.api-docs')); ?>" 
                       class="text-slate-600 hover:text-amber-600 font-medium text-sm transition-colors">
                        API Docs
                    </a>
                </div>

                
                <div class="flex items-center gap-3">
                    <?php if(auth()->guard()->guest()): ?>
                        <a href="<?php echo e(route('register')); ?>"
                           class="dr-btn dr-btn-secondary dr-btn-sm hidden sm:inline-flex">
                            Daftar
                        </a>
                        <a href="<?php echo e(route('login')); ?>"
                           class="dr-btn dr-btn-primary dr-btn-sm">
                            Masuk
                        </a>
                    <?php else: ?>
                        <a href="<?php echo e(route('user.dashboard')); ?>"
                           class="dr-btn dr-btn-primary dr-btn-sm">
                            Dashboard
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    
    <main class="flex-1 overflow-y-auto" style="background-color: var(--dr-bg);">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 dr-content">

            
            <?php if(session('success')): ?>
                <div class="dr-alert dr-alert-success">✅ <?php echo e(session('success')); ?></div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="dr-alert dr-alert-danger">❌ <?php echo e(session('error')); ?></div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>

    
    <?php if (! empty(trim($__env->yieldContent('footer')))): ?>
        <?php echo $__env->yieldContent('footer'); ?>
    <?php else: ?>
       
    <?php endif; ?>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\global-supply-chain\resources\views/layouts/public.blade.php ENDPATH**/ ?>