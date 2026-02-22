

<?php $__env->startSection('title', 'All Evaluations - Technical Interview Evaluator'); ?>

<?php $__env->startSection('content'); ?>
<div class="row mb-4">
    <div class="col-lg-8">
        <a href="<?php echo e(route('home')); ?>" class="btn btn-sm btn-outline-secondary mb-2">
            <i class="fas fa-arrow-left"></i> Back to Home
        </a>
        <h1>📋 All Evaluations</h1>
        <p class="text-muted">Review all candidate assessments</p>
    </div>
    <div class="col-lg-4 text-end">
        <a href="<?php echo e(route('evaluation.create')); ?>" class="btn btn-primary">
            + New Evaluation
        </a>
    </div>
</div>

<?php if($sessions->count() > 0): ?>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Candidate</th>
                    <th>Position</th>
                    <th>Status</th>
                    <th>Verdict</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $sessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $session): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>
                            <strong><?php echo e($session->candidate_name); ?></strong><br>
                            <small class="text-muted"><?php echo e($session->candidate_email); ?></small>
                        </td>
                        <td><?php echo e($session->job_title); ?></td>
                        <td>
                            <?php if($session->status === 'completed'): ?>
                                <span class="badge bg-success">Completed</span>
                            <?php elseif($session->status === 'evaluating'): ?>
                                <span class="badge bg-warning">Evaluating</span>
                            <?php elseif($session->status === 'pending'): ?>
                                <span class="badge bg-info">Pending</span>
                            <?php else: ?>
                                <span class="badge bg-danger"><?php echo e(ucfirst($session->status)); ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($session->final_verdict === 'hire'): ?>
                                <span class="verdict-hire">HIRE ✓</span>
                            <?php elseif($session->final_verdict === 'no_hire'): ?>
                                <span class="verdict-no-hire">NO HIRE ✗</span>
                            <?php elseif($session->final_verdict === 'maybe'): ?>
                                <span class="verdict-maybe">MAYBE ?</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <small class="text-muted"><?php echo e($session->created_at->format('M d, Y H:i')); ?></small>
                        </td>
                        <td>
                            <a href="<?php echo e(route('evaluation.results', $session->id)); ?>" class="btn btn-sm btn-primary">
                                View Results
                            </a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        <?php echo e($sessions->links('pagination::bootstrap-5')); ?>

    </div>
<?php else: ?>
    <div class="card">
        <div class="card-body text-center py-5">
            <h5>No evaluations yet</h5>
            <p class="text-muted mb-3">Start by creating your first candidate evaluation</p>
            <a href="<?php echo e(route('evaluation.create')); ?>" class="btn btn-primary">
                Create Evaluation
            </a>
        </div>
    </div>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Tech_Int_Eva\resources\views/evaluation/index.blade.php ENDPATH**/ ?>