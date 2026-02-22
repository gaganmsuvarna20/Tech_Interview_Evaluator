

<?php $__env->startSection('title', 'Evaluation Results - Technical Interview Evaluator'); ?>

<?php $__env->startSection('content'); ?>
<div class="row mb-4">
    <div class="col-lg-8">
        <h1>📊 Evaluation Results</h1>
        <p class="text-muted">Complete panel assessment for <?php echo e($session->candidate_name); ?></p>
    </div>
    <div class="col-lg-4 text-end">
        <a href="<?php echo e(route('meeting.show', $session->id)); ?>" class="btn btn-primary">
            <i class="fas fa-video"></i> Video Meeting
        </a>
        <a href="<?php echo e(route('evaluation.index')); ?>" class="btn btn-secondary">Back to Evaluations</a>
    </div>
</div>

<!-- Candidate Info -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Candidate Information</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Name:</strong> <?php echo e($session->candidate_name); ?></p>
                <p><strong>Email:</strong> <?php echo e($session->candidate_email); ?></p>
            </div>
            <div class="col-md-6">
                <p><strong>Position:</strong> <?php echo e($session->job_title); ?></p>
                <p><strong>Status:</strong> 
                    <?php if($session->status === 'completed'): ?>
                        <span class="badge bg-success">Completed</span>
                    <?php elseif($session->status === 'evaluating'): ?>
                        <span class="badge bg-warning">Evaluating</span>
                    <?php else: ?>
                        <span class="badge bg-danger"><?php echo e(ucfirst($session->status)); ?></span>
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Final Verdict -->
<div class="card mb-4 border-3 
    <?php if($session->final_verdict === 'hire'): ?> border-success
    <?php elseif($session->final_verdict === 'no_hire'): ?> border-danger
    <?php else: ?> border-warning
    <?php endif; ?>">
    <div class="card-header bg-light">
        <h4 class="mb-0">🏆 Final Verdict</h4>
    </div>
    <div class="card-body">
        <div class="mb-3">
            <strong>Decision:</strong>
            <?php if($session->final_verdict === 'hire'): ?>
                <span class="verdict-hire">HIRE ✓</span>
            <?php elseif($session->final_verdict === 'no_hire'): ?>
                <span class="verdict-no-hire">NO HIRE ✗</span>
            <?php else: ?>
                <span class="verdict-maybe">MAYBE ?</span>
            <?php endif; ?>
        </div>

        <?php if($results['summary']['chair_confidence'] ?? null): ?>
            <p><strong>Confidence Level:</strong> <?php echo e($results['summary']['chair_confidence']); ?>%</p>
        <?php endif; ?>

        <?php if($results['summary']['top_reasons'] ?? null): ?>
            <h6>Top Reasons:</h6>
            <ul>
                <?php $__currentLoopData = $results['summary']['top_reasons']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reason): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($reason); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        <?php endif; ?>

        <?php if($results['summary']['concerns'] ?? null): ?>
        <h6>Concerns:</h6>
        <ul>
            <?php $__currentLoopData = $results['summary']['concerns']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $concern): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($concern); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
        <?php endif; ?>
    </div>
</div>

<div class="row">
    <!-- Agent Reports -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">👥 Agent Reports (<?php echo e($reports->count()); ?>)</h5>
            </div>
            <div class="card-body">
                <?php $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="mb-3 pb-3 border-bottom" style="display: none;">
                        <h6><?php echo e($report->agent_name); ?></h6>
                        <p class="mb-1"><small><strong>Type:</strong> <?php echo e($report->agent_type); ?></small></p>
                        <p class="mb-1"><small><strong>Confidence:</strong> <?php echo e($report->confidence_score); ?>%</small></p>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <p class="text-muted small">All <?php echo e($reports->count()); ?> agents completed their analysis.</p>
                <button class="btn btn-sm btn-info" data-bs-toggle="collapse" data-bs-target="#detailsReports">
                    View Details
                </button>
                <div class="collapse mt-3" id="detailsReports">
                    <?php $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="card mb-2">
                            <div class="card-header">
                                <strong><?php echo e($report->agent_name); ?></strong>
                                <span class="badge bg-primary float-end"><?php echo e(round($report->confidence_score)); ?>%</span>
                            </div>
                            <div class="card-body">
                                <pre style="max-height: 200px; overflow-y: auto; font-size: 0.85rem;"><?php echo e($report->analysis); ?></pre>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Discrepancies -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">⚠️ Discrepancies Found (<?php echo e($discrepancies->count()); ?>)</h5>
            </div>
            <div class="card-body">
                <?php if($discrepancies->count() > 0): ?>
                    <div class="mb-2">
                        <span class="badge badge-critical">Critical: <?php echo e($discrepancies->where('severity', 'critical')->count()); ?></span>
                        <span class="badge badge-high">High: <?php echo e($discrepancies->where('severity', 'high')->count()); ?></span>
                        <span class="badge badge-medium">Medium: <?php echo e($discrepancies->where('severity', 'medium')->count()); ?></span>
                        <span class="badge badge-low">Low: <?php echo e($discrepancies->where('severity', 'low')->count()); ?></span>
                    </div>

                    <button class="btn btn-sm btn-warning mt-2" data-bs-toggle="collapse" data-bs-target="#discrepancyList">
                        View All Discrepancies
                    </button>

                    <div class="collapse mt-3" id="discrepancyList">
                        <?php $__currentLoopData = $discrepancies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $disc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="card mb-2 border-<?php if($disc->severity === 'critical'): ?>danger
                                 <?php elseif($disc->severity === 'high'): ?>warning
                                 <?php else: ?> secondary
                                 <?php endif; ?>">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <?php echo e($disc->category); ?>

                                        <span class="badge badge-<?php echo e($disc->severity); ?> float-end"><?php echo e(strtoupper($disc->severity)); ?></span>
                                    </h6>
                                    <p class="mb-1"><small><strong>Claimed:</strong> <?php echo e($disc->claim); ?></small></p>
                                    <p class="mb-1"><small><strong>Demonstrated:</strong> <?php echo e($disc->demonstrated_knowledge); ?></small></p>
                                    <p class="mb-0"><small class="text-muted"><?php echo e($disc->description); ?></small></p>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php else: ?>
                    <p class="text-success">✓ No major discrepancies detected</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Debate Log -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">💬 Agent Debate Trace (<?php echo e($debates->count()); ?> entries)</h5>
    </div>
    <div class="card-body">
        <?php if($debates->count() > 0): ?>
            <div class="timeline">
                <?php $__currentLoopData = $debates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="timeline-item mb-4 pb-4 border-bottom">
                        <div class="d-flex">
                            <div class="flex-grow-1">
                                <h6 class="mb-1">
                                    <?php echo e($entry->agent_name); ?>

                                    <span class="badge 
                                        <?php if($entry->stance === 'support_hire'): ?> bg-success
                                        <?php elseif($entry->stance === 'oppose_hire'): ?> bg-danger
                                        <?php else: ?> bg-info
                                        <?php endif; ?>
                                    "><?php echo e(str_replace('_', ' ', strtoupper($entry->stance))); ?></span>
                                </h6>
                                <small class="text-muted"><?php echo e($entry->agent_role); ?></small>
                                <p class="mt-2 mb-0">
                                    <?php echo e(substr($entry->reasoning, 0, 200)); ?>...
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php else: ?>
            <p class="text-muted">No debate entries recorded</p>
        <?php endif; ?>
    </div>
</div>

<!-- Summary Statistics -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">📈 Evaluation Summary</h5>
    </div>
    <div class="card-body">
        <div class="row text-center">
            <div class="col-md-3 mb-3">
                <h4><?php echo e($results['summary']['total_agents']); ?></h4>
                <p class="text-muted">Agents Evaluated</p>
            </div>
            <div class="col-md-3 mb-3">
                <h4><?php echo e(round($results['summary']['average_confidence'], 1)); ?>%</h4>
                <p class="text-muted">Avg Confidence</p>
            </div>
            <div class="col-md-3 mb-3">
                <h4><?php echo e($results['summary']['critical_discrepancies']); ?></h4>
                <p class="text-muted">Critical Issues</p>
            </div>
            <div class="col-md-3 mb-3">
                <h4><?php echo e($results['summary']['high_discrepancies']); ?></h4>
                <p class="text-muted">High Concerns</p>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('additional-styles'); ?>
<style>
    .badge-critical { background-color: #dc3545; }
    .badge-high { background-color: #fd7e14; }
    .badge-medium { background-color: #ffc107; color: #000; }
    .badge-low { background-color: #28a745; }
    .timeline-item {
        padding-left: 20px;
    }
    .verdict-hire, .verdict-no-hire, .verdict-maybe {
        font-weight: bold;
        font-size: 1.1rem;
    }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Tech_Int_Eva\resources\views/evaluation/results.blade.php ENDPATH**/ ?>