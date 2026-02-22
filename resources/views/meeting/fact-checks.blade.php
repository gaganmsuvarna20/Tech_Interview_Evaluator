@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <!-- Back Button -->
            <a href="{{ route('meeting.show', $evaluation->id) }}" class="btn btn-secondary btn-sm mb-3">
                ← Back to Meeting
            </a>

            <h2 class="mb-4">
                <i class="fas fa-check-circle"></i> Fact-Check Results
            </h2>

            @if(!$factChecks || count($factChecks) === 0)
                <div class="alert alert-warning" role="alert">
                    <i class="fas fa-info-circle"></i> No fact-checks available yet. Complete the meeting first.
                </div>
            @else
                <!-- Summary Statistics -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card text-center shadow-sm">
                            <div class="card-body">
                                <h3 class="text-success">{{ count(array_filter($factChecks, fn($f) => $f['verified'] === true || $f['verified'] === 'true')) }}</h3>
                                <p class="text-muted">Verified Claims</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center shadow-sm">
                            <div class="card-body">
                                <h3 class="text-danger">{{ count(array_filter($factChecks, fn($f) => $f['verified'] === false || $f['verified'] === 'false')) }}</h3>
                                <p class="text-muted">Unverified Claims</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center shadow-sm">
                            <div class="card-body">
                                <h3 class="text-info">
                                    {{ count($factChecks) }}
                                </h3>
                                <p class="text-muted">Total Claims</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center shadow-sm">
                            <div class="card-body">
                                <h3 class="text-primary">
                                    {{ round(array_sum(array_column($factChecks, 'confidence')) / max(count($factChecks), 1) * 100) }}%
                                </h3>
                                <p class="text-muted">Avg Confidence</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Fact Checks Detail -->
                <div class="row">
                    <div class="col-md-12">
                        @foreach($factChecks as $index => $check)
                            @php
                                $isVerified = $check['verified'] === true || $check['verified'] === 'true' || $check['verified'] === 1;
                                $confidence = isset($check['confidence']) ? (is_numeric($check['confidence']) ? $check['confidence'] : 0.5) : 0.5;
                                $confidencePercent = round($confidence * 100);
                                $confidenceColor = $confidencePercent >= 75 ? 'success' : ($confidencePercent >= 50 ? 'warning' : 'danger');
                            @endphp
                            
                            <div class="card shadow-sm mb-3 border-{{ $isVerified ? 'success' : 'danger' }}">
                                <div class="card-header bg-light">
                                    <div class="row align-items-center">
                                        <div class="col-md-8">
                                            <h5 class="mb-0">
                                                @if($isVerified)
                                                    <span class="badge badge-success">
                                                        <i class="fas fa-check"></i> Verified
                                                    </span>
                                                @else
                                                    <span class="badge badge-danger">
                                                        <i class="fas fa-times"></i> Unverified
                                                    </span>
                                                @endif
                                                
                                                <small class="text-muted">{{ $check['category'] ?? 'claim' }}</small>
                                            </h5>
                                        </div>
                                        <div class="col-md-4 text-right">
                                            <span class="badge badge-{{ $confidenceColor }}">
                                                Confidence: {{ $confidencePercent }}%
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <p class="mb-2">
                                        <strong>Claim:</strong> 
                                        <em>{{ $check['claim'] ?? 'N/A' }}</em>
                                    </p>

                                    @if(isset($check['explanation']))
                                        <p class="mb-2">
                                            <strong>Analysis:</strong> 
                                            <span class="text-muted">{{ $check['explanation'] }}</span>
                                        </p>
                                    @endif

                                    @if(isset($check['discrepancy']) && !empty($check['discrepancy']))
                                        <div class="alert alert-warning" role="alert">
                                            <strong>Discrepancy Found:</strong> {{ $check['discrepancy'] }}
                                        </div>
                                    @endif

                                    <!-- Confidence Progress Bar -->
                                    <div class="mt-3 pt-2 border-top">
                                        <small class="text-muted">Verification Confidence</small>
                                        <div class="progress mt-1">
                                            <div 
                                                class="progress-bar bg-{{ $confidenceColor }}" 
                                                role="progressbar" 
                                                style="width: {{ $confidencePercent }}%"
                                                aria-valuenow="{{ $confidencePercent }}" 
                                                aria-valuemin="0" 
                                                aria-valuemax="100">
                                                {{ $confidencePercent }}%
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Summary Section -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card shadow-sm bg-light">
                            <div class="card-body">
                                <h5 class="mb-3">
                                    <i class="fas fa-chart-bar"></i> Verification Summary
                                </h5>
                                <p>
                                    Out of <strong>{{ count($factChecks) }}</strong> claims analyzed:
                                </p>
                                <ul class="list-unstyled">
                                    <li>
                                        <span class="badge badge-success">{{ count(array_filter($factChecks, fn($f) => $f['verified'] === true || $f['verified'] === 'true')) }}</span>
                                        were successfully verified against the resume
                                    </li>
                                    <li>
                                        <span class="badge badge-danger">{{ count(array_filter($factChecks, fn($f) => $f['verified'] === false || $f['verified'] === 'false')) }}</span>
                                        could not be verified or showed discrepancies
                                    </li>
                                    <li>
                                        Average confidence level: <strong>{{ round(array_sum(array_column($factChecks, 'confidence')) / max(count($factChecks), 1) * 100) }}%</strong>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Navigation -->
            <div class="row mt-5 mb-4">
                <div class="col-md-12">
                    <a href="{{ route('evaluation.results', $evaluation->id) }}" class="btn btn-primary">
                        <i class="fas fa-arrow-left"></i> Back to Evaluation Results
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .border-success {
        border-left: 4px solid #28a745 !important;
    }
    .border-danger {
        border-left: 4px solid #dc3545 !important;
    }
    .progress {
        height: 1.5rem;
    }
</style>
@endsection
