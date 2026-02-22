

<?php $__env->startSection('title', 'Welcome - Technical Interview Evaluator'); ?>

<?php $__env->startSection('content'); ?>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark custom-navbar">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">🤖 HiringPanel</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#profile">Profile</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About Us</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- HERO -->
<div class="hero-section text-center text-white py-5">
    <div class="container">
        <h1 class="display-3 fw-bold mb-3 gradient-text">Autonomous Hiring Panel</h1>
        <p class="lead mb-4">
            AI-powered multi-agent system that evaluates technical candidates like a real hiring committee.
        </p>

        <a href="<?php echo e(route('evaluation.create')); ?>" class="btn btn-primary btn-lg me-2">
            Start Evaluation
        </a>
        <a href="<?php echo e(route('evaluation.index')); ?>" class="btn btn-outline-light btn-lg">
            View Results
        </a>
    </div>
</div>

<!-- FEATURES -->
<div class="container my-5">
    <div class="row g-4">

        <div class="col-md-3">
            <div class="feature-card">
                <h5>📊 Multi-Agent Analysis</h5>
                <p>Resume, Interview, Job Fit, Contradiction Agents collaborate.</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="feature-card">
                <h5>🎯 Contradiction Detection</h5>
                <p>Finds mismatches between claims and real knowledge.</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="feature-card">
                <h5>💬 Agent Debate</h5>
                <p>Agents challenge each other before final decision.</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="feature-card">
                <h5>🏆 Consensus Verdict</h5>
                <p>Final hire/no-hire with reasoning and confidence.</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="feature-card">
                <h5>📈 Skill Depth Score</h5>
                <p>Measures real engineering understanding vs memorization.</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="feature-card">
                <h5>⚖️ Bias Monitoring</h5>
                <p>Ensures fair evaluation independent of background.</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="feature-card">
                <h5>🧠 Architecture Insight</h5>
                <p>Tests system design reasoning and trade-off thinking.</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="feature-card">
                <h5>📄 Explainable Reports</h5>
                <p>Clear decision trace recruiters can trust.</p>
            </div>
        </div>

    </div>
</div>

<!-- ABOUT -->
<div id="about" class="section-dark text-center py-5">
    <div class="container">
        <h2 class="mb-3">About HiringPanel</h2>
        <p class="lead">
            HiringPanel simulates a real technical hiring committee using specialized AI agents.
            Instead of keyword grading, it evaluates conceptual depth, architecture thinking,
            and real-world engineering reasoning.
        </p>
    </div>
</div>

<!-- PROFILE -->
<div id="profile" class="container py-5 text-center">
    <h2 class="mb-3">Candidate Profile</h2>
    <p class="lead">Manage candidate evaluations and view AI analysis history.</p>
</div>

<!-- CONTACT -->
<div id="contact" class="section-dark text-center py-5">
    <div class="container">
        <h2 class="mb-3">Contact</h2>
        <p>Email: hiringpanel@ai.com</p>
        <p>Phone: +91 98765 43210</p>
    </div>
</div>

<?php $__env->stopSection(); ?>

<style>
/* NAVBAR */
.custom-navbar {
    background: linear-gradient(90deg, #0f172a, #020617);
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

/* HERO */
.hero-section {
    background: radial-gradient(circle at 20% 20%, #1e293b, #020617 60%),
                radial-gradient(circle at 80% 0%, #312e81, transparent 40%);
}

.gradient-text {
    background: linear-gradient(90deg,#a5b4fc,#67e8f9,#818cf8);
    -webkit-background-clip: text;
    color: transparent;
}

/* FEATURE CARDS */
.feature-card {
    background: rgba(15,23,42,0.7);
    border: 1px solid rgba(255,255,255,0.08);
    padding: 22px;
    border-radius: 12px;
    height: 100%;
    transition: all 0.3s ease;
    color: #e2e8f0;
}

.feature-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.4);
}

/* DARK SECTIONS */
.section-dark {
    background: #020617;
    color: #cbd5e1;
}
</style>
<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Tech_Int_Eva\resources\views/welcome.blade.php ENDPATH**/ ?>