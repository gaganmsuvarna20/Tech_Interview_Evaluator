

<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <a href="<?php echo e(route('home')); ?>" class="btn btn-sm btn-outline-secondary mb-3">
                <i class="fas fa-arrow-left"></i> Back
            </a>
            <!-- Profile Card -->
            <div class="card shadow-lg mb-4">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">My Profile</h3>
                </div>
                <div class="card-body">
                    <?php if(session('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo e(session('success')); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Full Name</p>
                            <h5><?php echo e($user->name); ?></h5>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Email Address</p>
                            <h5><?php echo e($user->email); ?></h5>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Member Since</p>
                            <h5><?php echo e($user->created_at->format('F d, Y')); ?></h5>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Last Updated</p>
                            <h5><?php echo e($user->updated_at->format('F d, Y H:i A')); ?></h5>
                        </div>
                    </div>

                    <hr>

                    <div class="d-grid gap-2 d-sm-flex">
                        <a href="<?php echo e(route('profile.edit')); ?>" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Edit Profile
                        </a>
                        <a href="<?php echo e(route('profile.change-password')); ?>" class="btn btn-warning">
                            <i class="fas fa-lock"></i> Change Password
                        </a>
                    </div>
                </div>
            </div>

            <!-- Account Statistics -->
            <div class="card shadow-lg">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">Account Activity</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <h3 class="text-primary">0</h3>
                            <p class="text-muted">Evaluations Created</p>
                        </div>
                        <div class="col-md-4">
                            <h3 class="text-success"><?php echo e($user->email_verified_at ? 'Verified' : 'Unverified'); ?></h3>
                            <p class="text-muted">Email Status</p>
                        </div>
                        <div class="col-md-4">
                            <h3 class="text-info"><?php echo e($user->updated_at->diffForHumans()); ?></h3>
                            <p class="text-muted">Last Active</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Tech_Int_Eva\resources\views/profile/show.blade.php ENDPATH**/ ?>