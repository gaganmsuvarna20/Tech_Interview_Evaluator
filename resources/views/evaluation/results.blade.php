@extends('layout')

@section('title', 'Evaluation Results - Technical Interview Evaluator')

@section('content')
<div class="row mb-4">
    <div class="col-lg-8">
        <h1>📊 Evaluation Results</h1>
        <p class="text-muted">Complete panel assessment for {{ $session->candidate_name }}</p>
    </div>
    <div class="col-lg-4 text-end">
        <a href="{{ route('meeting.show', $session->id) }}" class="btn btn-primary">
            <i class="fas fa-video"></i> Video Meeting
        </a>
        <a href="{{ route('evaluation.index') }}" class="btn btn-secondary">Back to Evaluations</a>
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
                <p><strong>Name:</strong> {{ $session->candidate_name }}</p>
                <p><strong>Email:</strong> {{ $session->candidate_email }}</p>
            </div>
            <div class="col-md-6">
                <p><strong>Position:</strong> {{ $session->job_title }}</p>
                <p><strong>Status:</strong> 
                    @if($session->status === 'completed')
                        <span class="badge bg-success">Completed</span>
                    @elseif($session->status === 'evaluating')
                        <span class="badge bg-warning">Evaluating</span>
                    @else
                        <span class="badge bg-danger">{{ ucfirst($session->status) }}</span>
                    @endif
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Final Verdict -->
<div class="card mb-4 border-3 
    @if($session->final_verdict === 'hire') border-success
    @elseif($session->final_verdict === 'no_hire') border-danger
    @else border-warning
    @endif">
    <div class="card-header bg-light">
        <h4 class="mb-0">🏆 Final Verdict</h4>
    </div>
    <div class="card-body">
        <div class="mb-3">
            <strong>Decision:</strong>
            @if($session->final_verdict === 'hire')
                <span class="verdict-hire">HIRE ✓</span>
            @elseif($session->final_verdict === 'no_hire')
                <span class="verdict-no-hire">NO HIRE ✗</span>
            @else
                <span class="verdict-maybe">MAYBE ?</span>
            @endif
        </div>

        @if($results['summary']['chair_confidence'] ?? null)
            <p><strong>Confidence Level:</strong> {{ $results['summary']['chair_confidence'] }}%</p>
        @endif

        @if($results['summary']['top_reasons'] ?? null)
            <h6>Top Reasons:</h6>
            <ul>
                @foreach($results['summary']['top_reasons'] as $reason)
                    <li>{{ $reason }}</li>
                @endforeach
            </ul>
        @endif

        @if($results['summary']['concerns'] ?? null)
        <h6>Concerns:</h6>
        <ul>
            @foreach($results['summary']['concerns'] as $concern)
                <li>{{ $concern }}</li>
            @endforeach
        </ul>
        @endif
    </div>
</div>

<div class="row">
    <!-- Agent Reports -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">👥 Agent Reports ({{ $reports->count() }})</h5>
            </div>
            <div class="card-body">
                @foreach($reports as $report)
                    <div class="mb-3 pb-3 border-bottom" style="display: none;">
                        <h6>{{ $report->agent_name }}</h6>
                        <p class="mb-1"><small><strong>Type:</strong> {{ $report->agent_type }}</small></p>
                        <p class="mb-1"><small><strong>Confidence:</strong> {{ $report->confidence_score }}%</small></p>
                    </div>
                @endforeach
                <p class="text-muted small">All {{ $reports->count() }} agents completed their analysis.</p>
                <button class="btn btn-sm btn-info" data-bs-toggle="collapse" data-bs-target="#detailsReports">
                    View Details
                </button>
                <div class="collapse mt-3" id="detailsReports">
                    @foreach($reports as $report)
                        <div class="card mb-2">
                            <div class="card-header">
                                <strong>{{ $report->agent_name }}</strong>
                                <span class="badge bg-primary float-end">{{ round($report->confidence_score) }}%</span>
                            </div>
                            <div class="card-body">
                                <pre style="max-height: 200px; overflow-y: auto; font-size: 0.85rem;">{{ $report->analysis }}</pre>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Discrepancies -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">⚠️ Discrepancies Found ({{ $discrepancies->count() }})</h5>
            </div>
            <div class="card-body">
                @if($discrepancies->count() > 0)
                    <div class="mb-2">
                        <span class="badge badge-critical">Critical: {{ $discrepancies->where('severity', 'critical')->count() }}</span>
                        <span class="badge badge-high">High: {{ $discrepancies->where('severity', 'high')->count() }}</span>
                        <span class="badge badge-medium">Medium: {{ $discrepancies->where('severity', 'medium')->count() }}</span>
                        <span class="badge badge-low">Low: {{ $discrepancies->where('severity', 'low')->count() }}</span>
                    </div>

                    <button class="btn btn-sm btn-warning mt-2" data-bs-toggle="collapse" data-bs-target="#discrepancyList">
                        View All Discrepancies
                    </button>

                    <div class="collapse mt-3" id="discrepancyList">
                        @foreach($discrepancies as $disc)
                            <div class="card mb-2 border-@if($disc->severity === 'critical')danger
                                 @elseif($disc->severity === 'high')warning
                                 @else secondary
                                 @endif">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        {{ $disc->category }}
                                        <span class="badge badge-{{ $disc->severity }} float-end">{{ strtoupper($disc->severity) }}</span>
                                    </h6>
                                    <p class="mb-1"><small><strong>Claimed:</strong> {{ $disc->claim }}</small></p>
                                    <p class="mb-1"><small><strong>Demonstrated:</strong> {{ $disc->demonstrated_knowledge }}</small></p>
                                    <p class="mb-0"><small class="text-muted">{{ $disc->description }}</small></p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-success">✓ No major discrepancies detected</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Debate Log -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">💬 Agent Debate Trace ({{ $debates->count() }} entries)</h5>
    </div>
    <div class="card-body">
        @if($debates->count() > 0)
            <div class="timeline">
                @foreach($debates as $entry)
                    <div class="timeline-item mb-4 pb-4 border-bottom">
                        <div class="d-flex">
                            <div class="flex-grow-1">
                                <h6 class="mb-1">
                                    {{ $entry->agent_name }}
                                    <span class="badge 
                                        @if($entry->stance === 'support_hire') bg-success
                                        @elseif($entry->stance === 'oppose_hire') bg-danger
                                        @else bg-info
                                        @endif
                                    ">{{ str_replace('_', ' ', strtoupper($entry->stance)) }}</span>
                                </h6>
                                <small class="text-muted">{{ $entry->agent_role }}</small>
                                <p class="mt-2 mb-0">
                                    {{ substr($entry->reasoning, 0, 200) }}...
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-muted">No debate entries recorded</p>
        @endif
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
                <h4>{{ $results['summary']['total_agents'] }}</h4>
                <p class="text-muted">Agents Evaluated</p>
            </div>
            <div class="col-md-3 mb-3">
                <h4>{{ round($results['summary']['average_confidence'], 1) }}%</h4>
                <p class="text-muted">Avg Confidence</p>
            </div>
            <div class="col-md-3 mb-3">
                <h4>{{ $results['summary']['critical_discrepancies'] }}</h4>
                <p class="text-muted">Critical Issues</p>
            </div>
            <div class="col-md-3 mb-3">
                <h4>{{ $results['summary']['high_discrepancies'] }}</h4>
                <p class="text-muted">High Concerns</p>
            </div>
        </div>
    </div>
</div>

@endsection

@section('additional-styles')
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
@endsection
