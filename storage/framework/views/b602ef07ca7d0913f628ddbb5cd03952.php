<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?php echo $__env->yieldContent('title', 'Staff sign in'); ?> &middot; <?php echo e($schoolConfig['name']); ?></title>
    <link rel="icon" href="<?php echo e(asset($schoolConfig['images']['logo'])); ?>" type="image/png">
    <link rel="apple-touch-icon" href="<?php echo e(asset($schoolConfig['images']['logo'])); ?>">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body>
    <?php echo $__env->yieldContent('body'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\2026 New Project\Eminent Overseas Certificate\resources\views/layouts/guest.blade.php ENDPATH**/ ?>