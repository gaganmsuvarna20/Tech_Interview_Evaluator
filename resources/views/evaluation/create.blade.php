@extends('layout')

@section('title', 'New Evaluation - Technical Interview Evaluator')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <a href="{{ route('evaluation.index') }}" class="btn btn-sm btn-outline-secondary mb-3">
            <i class="fas fa-arrow-left"></i> Back to Evaluations
        </a>
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">📋 Candidate Evaluation Form</h4>
                <small>Submit candidate resume, interview transcript, and job description for autonomous panel review</small>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('evaluation.store') }}" method="POST">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="candidate_name" class="form-label">Candidate Name *</label>
                            <input type="text" class="form-control @error('candidate_name') is-invalid @enderror"
                                   id="candidate_name" name="candidate_name" value="{{ old('candidate_name') }}" required>
                            @error('candidate_name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="candidate_email" class="form-label">Email Address *</label>
                            <input type="email" class="form-control @error('candidate_email') is-invalid @enderror"
                                   id="candidate_email" name="candidate_email" value="{{ old('candidate_email') }}" required>
                            @error('candidate_email')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="job_title" class="form-label">Position Title *</label>
                        <input type="text" class="form-control @error('job_title') is-invalid @enderror"
                               id="job_title" name="job_title" value="{{ old('job_title') }}" required
                               placeholder="e.g., Senior Backend Engineer">
                        @error('job_title')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="resume" class="form-label">Resume/CV *</label>
                        <textarea class="form-control @error('resume') is-invalid @enderror"
                                  id="resume" name="resume" rows="6" required
                                  placeholder="Paste the candidate's resume or CV here...">{{ old('resume') }}</textarea>
                        @error('resume')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="interview_transcript" class="form-label">Interview Transcript *</label>
                        <textarea class="form-control @error('interview_transcript') is-invalid @enderror"
                                  id="interview_transcript" name="interview_transcript" rows="8" required
                                  placeholder="Paste the interview Q&A here...">{{ old('interview_transcript') }}</textarea>
                        @error('interview_transcript')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="job_description" class="form-label">Job Description *</label>
                        <textarea class="form-control @error('job_description') is-invalid @enderror"
                                  id="job_description" name="job_description" rows="6" required
                                  placeholder="Paste the job description here...">{{ old('job_description') }}</textarea>
                        @error('job_description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('home') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary btn-lg">
                            🚀 Start Evaluation
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="alert alert-info mt-4">
            <h5>💡 How it works:</h5>
            <ul class="mb-0">
                <li>Submit the candidate's resume, interview transcript, and job description</li>
                <li>Our 6-agent panel analyzes the information from different perspectives</li>
                <li>Agents identify contradictions and gaps in knowledge</li>
                <li>Agents debate findings to reach consensus</li>
                <li>Hiring Chair makes final verdict with full reasoning</li>
            </ul>
        </div>
    </div>
</div>
@endsection
