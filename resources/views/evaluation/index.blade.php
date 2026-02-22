@extends('layout')

@section('title', 'All Evaluations - Technical Interview Evaluator')

@section('content')
<div class="row mb-4">
    <div class="col-lg-8">
        <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary mb-2">
            <i class="fas fa-arrow-left"></i> Back to Home
        </a>
        <h1>📋 All Evaluations</h1>
        <p class="text-muted">Review all candidate assessments</p>
    </div>
    <div class="col-lg-4 text-end">
        <a href="{{ route('evaluation.create') }}" class="btn btn-primary">
            + New Evaluation
        </a>
    </div>
</div>

@if($sessions->count() > 0)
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
                @foreach($sessions as $session)
                    <tr>
                        <td>
                            <strong>{{ $session->candidate_name }}</strong><br>
                            <small class="text-muted">{{ $session->candidate_email }}</small>
                        </td>
                        <td>{{ $session->job_title }}</td>
                        <td>
                            @if($session->status === 'completed')
                                <span class="badge bg-success">Completed</span>
                            @elseif($session->status === 'evaluating')
                                <span class="badge bg-warning">Evaluating</span>
                            @elseif($session->status === 'pending')
                                <span class="badge bg-info">Pending</span>
                            @else
                                <span class="badge bg-danger">{{ ucfirst($session->status) }}</span>
                            @endif
                        </td>
                        <td>
                            @if($session->final_verdict === 'hire')
                                <span class="verdict-hire">HIRE ✓</span>
                            @elseif($session->final_verdict === 'no_hire')
                                <span class="verdict-no-hire">NO HIRE ✗</span>
                            @elseif($session->final_verdict === 'maybe')
                                <span class="verdict-maybe">MAYBE ?</span>
                            @else
                                <span class="badge bg-secondary">—</span>
                            @endif
                        </td>
                        <td>
                            <small class="text-muted">{{ $session->created_at->format('M d, Y H:i') }}</small>
                        </td>
                        <td>
                            <a href="{{ route('evaluation.results', $session->id) }}" class="btn btn-sm btn-primary">
                                View Results
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $sessions->links('pagination::bootstrap-5') }}
    </div>
@else
    <div class="card">
        <div class="card-body text-center py-5">
            <h5>No evaluations yet</h5>
            <p class="text-muted mb-3">Start by creating your first candidate evaluation</p>
            <a href="{{ route('evaluation.create') }}" class="btn btn-primary">
                Create Evaluation
            </a>
        </div>
    </div>
@endif

@endsection
