<?php

namespace App\Http\Controllers;

use App\Models\EvaluationSession;
use App\Services\EvaluationPanelOrchestrator;
use Illuminate\Http\Request;

class EvaluationController extends Controller
{
    protected EvaluationPanelOrchestrator $orchestrator;

    public function __construct(EvaluationPanelOrchestrator $orchestrator)
    {
        $this->orchestrator = $orchestrator;
    }

    /**
     * Show evaluation form
     */
    public function create()
    {
        return view('evaluation.create');
    }

    /**
     * Submit candidate for evaluation
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'candidate_name' => 'required|string|max:255',
            'candidate_email' => 'required|email|unique:evaluation_sessions',
            'job_title' => 'required|string|max:255',
            'resume' => 'required|string|min:100',
            'interview_transcript' => 'required|string|min:100',
            'job_description' => 'required|string|min:100',
        ]);

        // Create evaluation session
        $session = EvaluationSession::create($validated);

        // Start evaluation (in a real app, this would be queued)
        $result = $this->orchestrator->evaluate($session);

        return redirect()->route('evaluation.results', $session->id)
            ->with('success', 'Evaluation completed successfully!');
    }

    /**
     * Show evaluation results
     */
    public function results(EvaluationSession $session)
    {
        $results = $this->orchestrator->getResults($session);
        $reports = $session->agentReports()->get();
        $discrepancies = $session->discrepancies()->get();
        $debates = $session->debateLog()->orderBy('sequence_number')->get();

        return view('evaluation.results', compact('session', 'results', 'reports', 'discrepancies', 'debates'));
    }

    /**
     * API endpoint for starting evaluation
     */
    public function startEvaluation(Request $request)
    {
        $validated = $request->validate([
            'candidate_name' => 'required|string',
            'candidate_email' => 'required|email',
            'job_title' => 'required|string',
            'resume' => 'required|string',
            'interview_transcript' => 'required|string',
            'job_description' => 'required|string',
        ]);

        $session = EvaluationSession::create($validated);
        $result = $this->orchestrator->evaluate($session);

        return response()->json($result);
    }

    /**
     * API endpoint to get results
     */
    public function getResults(EvaluationSession $session)
    {
        $results = $this->orchestrator->getResults($session);
        return response()->json($results);
    }

    /**
     * List all evaluations
     */
    public function index()
    {
        $sessions = EvaluationSession::latest()->paginate(15);
        return view('evaluation.index', compact('sessions'));
    }
}
