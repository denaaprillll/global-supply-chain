<!DOCTYPE html>
<html lang="en" id="htmlRoot">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'DaisyRisk - Global Supply Chain Risk Intelligence'); ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3 -->
    <link href="<?php echo e(asset('landing-page/css/bootstrap.min.css')); ?>" rel="stylesheet"/>
    <!-- AOS Animate on Scroll -->
    <link href="<?php echo e(asset('landing-page/css/aos.css')); ?>" rel="stylesheet"/>
    <!-- Swiper -->
    <link href="<?php echo e(asset('landing-page/css/swiper-bundle.min.css')); ?>" rel="stylesheet"/>
    <!-- All min css -->
    <link rel="stylesheet" href="<?php echo e(asset('landing-page/css/all.min.css')); ?>"/>
    <!-- Magnific CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('landing-page/css/magnific-popup.css')); ?>"/>
    <!-- Main Style CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('landing-page/css/style.css')); ?>" />
    
    <!-- Custom DaisyRisk Styles -->
    <link rel="stylesheet" href="<?php echo e(asset('css/daisyrisk-landing.css')); ?>" />
    
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <?php echo $__env->yieldContent('content'); ?>
    
    <!-- Scripts -->
    <!-- jQuery -->
    <script src="<?php echo e(asset('landing-page/js/jquery-3.7.1.min.js')); ?>"></script>
    <!-- Bootstrap 5 -->
    <script src="<?php echo e(asset('landing-page/js/bootstrap.bundle.min.js')); ?>"></script>
    <!-- AOS -->
    <script src="<?php echo e(asset('landing-page/js/aos.js')); ?>"></script>
    <!-- Chart.js -->
    <script src="<?php echo e(asset('landing-page/js/chart.umd.min.js')); ?>"></script>
    <!-- Magnific Popup -->
    <script src="<?php echo e(asset('landing-page/js/jquery.magnific-popup.min.js')); ?>"></script>
    <!-- Main js -->
    <script src="<?php echo e(asset('landing-page/js/main.js')); ?>"></script>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\xampp\htdocs\global-supply-chain\resources\views/layouts/landing.blade.php ENDPATH**/ ?>