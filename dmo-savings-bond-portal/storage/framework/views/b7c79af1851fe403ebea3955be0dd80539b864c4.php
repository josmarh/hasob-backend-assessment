<?php $__env->startSection('app_css'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('title_postfix'); ?>
Offer Details
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page_title'); ?>
Offer Details
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page_title_subtext'); ?>
<a class="ms-1" href="<?php echo e(route('sb.offers.index')); ?>">
    <i class="bx bx-chevron-left"></i> Back to Offer Dashboard
</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page_title_buttons'); ?>

    <a data-toggle="tooltip" 
        title="New" 
        data-val='<?php echo e($offer->id); ?>' 
        class="btn btn-primary btn-new-mdl-offer-modal" href="#">
        <i class="fa fa-eye text-primary" style="opacity:80%"></i>
    </a>

    <a data-toggle="tooltip" 
        title="Edit" 
        data-val='<?php echo e($offer->id); ?>' 
        class="btn btn-primary btn-edit-mdl-offer-modal" href="#">
        <i class="fa fa-pencil-square-o text-primary" style="opacity:80%"></i>
    </a>

    <?php if(Auth()->user()->hasAnyRole(['','admin'])): ?>
        <?php echo $__env->make('dmo-savings-bond-module::pages.offers.bulk-upload-modal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('page_title_subtext'); ?>
    <a class="ml-10 mb-10" href="<?php echo e(route('sb.offers.index')); ?>" style="font-size:11px;color:blue;">
        <i class="fa fa-angle-double-left"></i> Back to Offer List
    </a>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('content'); ?>
    <div class="card border-top border-0 border-4 border-primary">
        <div class="card-body">
            
            <?php echo $__env->make('dmo-savings-bond-module::pages.offers.show_fields', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('side-panel'); ?>
<div class="card radius-5 border-top border-0 border-4 border-primary">
    <div class="card-body">
        <div><h5 class="card-title">More Information</h5></div>
        <p class="small">
            This is the help message.
            This is the help message.
            This is the help message.
        </p>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('page_scripts'); ?>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/josmar/Documents/hasob-job-assessment/Backend-assessment-test-main/php-laravel resources/dmo-savings-bond-module/src/../resources/views/pages/offers/show.blade.php ENDPATH**/ ?>