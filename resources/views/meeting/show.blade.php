@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <!-- Back Button -->
            <a href="{{ route('evaluation.results', $evaluation->id) }}" class="btn btn-secondary btn-sm mb-3">
                ← Back to Results
            </a>

            <h2 class="mb-4">
                <i class="fas fa-video"></i> Video Interview Meeting
                <span class="badge badge-{{ $meeting->status === 'completed' ? 'success' : 'warning' }}">
                    {{ ucfirst($meeting->status) }}
                </span>
            </h2>

            <div class="row">
                <!-- Google Meet Section -->
                <div class="col-lg-8">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fab fa-google"></i> Google Meet
                            </h5>
                        </div>
                        <div class="card-body">
                            @if($meeting->meet_link)
                                <div class="alert alert-info" role="alert">
                                    <strong>Meeting Code:</strong> <code>{{ $meeting->meeting_code }}</code>
                                    <br>
                                    <strong>Link:</strong> <a href="{{ $meeting->meet_link }}" target="_blank" class="alert-link">
                                        Open Google Meet
                                    </a>
                                </div>

                                <!-- Google Meet Embed (Preview) -->
                                <div class="meet-embed bg-light p-5 text-center rounded" style="min-height: 400px; display: flex; align-items: center; justify-content: center;">
                                    <div>
                                        <i class="fas fa-video fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">
                                            Video meeting interface will appear when you join the meeting.
                                        </p>
                                        <a href="{{ $meeting->meet_link }}" target="_blank" class="btn btn-primary btn-lg">
                                            <i class="fas fa-external-link-alt"></i> Join Meeting
                                        </a>
                                    </div>
                                </div>
                            @else
                                <div class="alert alert-danger" role="alert">
                                    No meeting link generated. 
                                    <form action="{{ route('meeting.create', $evaluation->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-primary">
                                            Create Meeting
                                        </button>
                                    </form>
                                </div>
                            @endif

                            <!-- Meeting Controls -->
                            @if($meeting->status !== 'completed' && $meeting->status !== 'cancelled')
                                <div class="mt-4 pt-3 border-top">
                                    <div class="btn-group" role="group">
                                        @if($meeting->status === 'scheduled')
                                            <form action="{{ route('meeting.start', $evaluation->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-success">
                                                    <i class="fas fa-play"></i> Start Meeting
                                                </button>
                                            </form>
                                        @elseif($meeting->status === 'in_progress')
                                            <span class="badge badge-success">Meeting in Progress...</span>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Interview Notes Section -->
                <div class="col-lg-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-clipboard"></i> Interview Notes
                            </h5>
                        </div>
                        <div class="card-body">
                            @if($meeting->status !== 'completed' && $meeting->status !== 'cancelled')
                                <form action="{{ route('meeting.end', $evaluation->id) }}" method="POST">
                                    @csrf
                                    
                                    <div class="form-group">
                                        <label for="notes">Interview Observations:</label>
                                        <textarea 
                                            class="form-control @error('notes') is-invalid @enderror"
                                            id="notes" 
                                            name="notes" 
                                            rows="6"
                                            placeholder="Record observations, questions asked, and candidate responses...">{{ old('notes', $meeting->notes ?? '') }}</textarea>
                                        @error('notes')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="transcript">Meeting Transcript (Optional):</label>
                                        <textarea 
                                            class="form-control @error('transcript') is-invalid @enderror"
                                            id="transcript" 
                                            name="transcript" 
                                            rows="4"
                                            placeholder="Paste meeting transcript if available...">{{ old('transcript', $meeting->transcript ?? '') }}</textarea>
                                        @error('transcript')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <button type="submit" class="btn btn-warning btn-block">
                                        <i class="fas fa-stop"></i> End Meeting & Analyze
                                    </button>
                                </form>
                            @else
                                <div class="alert alert-success" role="alert">
                                    <strong>Meeting Completed</strong>
                                    <p class="mb-0 mt-2">Interview analysis and fact-checking are complete.</p>
                                </div>

                                @if($meeting->notes)
                                    <div class="mt-3">
                                        <h6>Interview Notes:</h6>
                                        <p class="text-muted small">{{ $meeting->notes }}</p>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Candidate & Resume Info -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card shadow-sm">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-file-pdf"></i> Candidate Resume Information
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Candidate Name:</strong> {{ $evaluation->candidate_name ?? 'Not specified' }}</p>
                                    <p><strong>Job Position:</strong> {{ $evaluation->job_position ?? 'Not specified' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Meeting Code:</strong> <code>{{ $meeting->meeting_code }}</code></p>
                                    <p><strong>Meeting Status:</strong> <span class="badge badge-{{ $meeting->status === 'completed' ? 'success' : 'warning' }}">{{ ucfirst($meeting->status) }}</span></p>
                                </div>
                            </div>

                            @if($evaluation->resume_text)
                                <div class="mt-3 pt-3 border-top">
                                    <h6>Resume Summary:</h6>
                                    <p class="text-muted small">{{ substr($evaluation->resume_text, 0, 300) }}...</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fact Checks Section -->
            @if($meeting->fact_checks && count($meeting->fact_checks) > 0)
                <div class="row mt-4">
                    <div class="col-md-12">
                        <a href="{{ route('meeting.fact-checks', $evaluation->id) }}" class="btn btn-info">
                            <i class="fas fa-check-circle"></i> View Fact-Check Results ({{ count($meeting->fact_checks) }} items)
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .meet-embed {
        border: 1px solid #dee2e6;
    }
    .badge {
        font-size: 0.9rem;
        padding: 0.5rem 0.75rem;
    }
</style>
@endsection
