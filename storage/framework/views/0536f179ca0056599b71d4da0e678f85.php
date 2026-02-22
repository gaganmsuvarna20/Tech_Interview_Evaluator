

<?php $__env->startSection('title', 'Welcome - Technical Interview Evaluator'); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center mt-5">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body text-center p-5">
                <h1 class="card-title display-4 mb-4">🤖 Autonomous Hiring Panel</h1>
                <p class="card-text lead mb-4">
                    The future of technical hiring is here. Our AI-powered panel of specialized agents
                    evaluates candidates comprehensively, identifying gaps, contradictions, and reaching
                    hiring consensus the way a real committee would.
                </p>

                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <div class="feature-box">
                            <h5>📊 Multi-Agent Analysis</h5>
                            <p>Resume, Interview, Job Fit, and Contradiction Analysis</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="feature-box">
                            <h5>🎯 Contradiction Detection</h5>
                            <p>Identifies inconsistencies between claims and demonstrated knowledge</p>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <div class="feature-box">
                            <h5>💬 Agent Debate</h5>
                            <p>Watch as agents challenge each other for accuracy</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="feature-box">
                            <h5>🏆 Consensus Verdict</h5>
                            <p>Final hiring decision with full reasoning and confidence</p>
                        </div>
                    </div>
                </div>

                <a href="<?php echo e(route('evaluation.create')); ?>" class="btn btn-primary btn-lg">
                    Start Evaluation
                </a>
                <a href="<?php echo e(route('evaluation.index')); ?>" class="btn btn-secondary btn-lg ms-2">
                    View Results
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .feature-box {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        transition: transform 0.3s ease;
    }
    .feature-box:hover {
        transform: translateY(-5px);
    }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Tech_Int_Eva\resources\views\welcome.blade.php ENDPATH**/ ?>