

<?php $__env->startSection('title'); ?>
    <?php echo $__env->yieldContent('title'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('additional-styles'); ?>
    <?php echo $__env->yieldContent('additional-styles'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php echo $__env->yieldContent('content'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
    <?php echo $__env->yieldContent('scripts'); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Tech_Int_Eva\resources\views/layouts/app.blade.php ENDPATH**/ ?>