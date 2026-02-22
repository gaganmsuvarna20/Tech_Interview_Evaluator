<?php

namespace App\Services;

use App\Models\EvaluationSession;
use App\Services\Agents\ResumeAnalyst;
use App\Services\Agents\InterviewEvaluator;
use App\Services\Agents\JobFitAnalyst;
use App\Services\Agents\ContradictionDetector;
use App\Services\Agents\DebateModerator;
use App\Services\Agents\HiringChair;

class EvaluationPanelOrchestrator
{
    protected array $agents = [];
    protected EvaluationSession $session;

    public function __construct()
    {
        // Initialize all agents
        $this->agents = [
            new ResumeAnalyst(),
            new InterviewEvaluator(),
            new JobFitAnalyst(),
            new ContradictionDetector(),
        ];
    }

    /**
     * Run the complete evaluation pipeline
     */
    public function evaluate(EvaluationSession $session): array
    {
        $this->session = $session;
        $session->update(['status' => 'evaluating']);

        try {
            // Phase 1: Individual Agent Analysis
            \Log::info("Starting evaluation for candidate: {$session->candidate_name}");
            
            foreach ($this->agents as $agent) {
                \Log::info("Agent {$agent->getName()} starting analysis");
                $agent->analyze($session);
            }

            // Phase 2: Debate and Consensus
            \Log::info("Starting debate phase");
            $moderator = new DebateModerator();
            $moderator->analyze($session);

            // Phase 3: Final Decision
            \Log::info("Getting final decision from Hiring Chair");
            $chair = new HiringChair();
            $result = $chair->analyze($session);

            \Log::info("Evaluation complete for candidate: {$session->candidate_name}");

            return [
                'status' => 'success',
                'verdict' => $result['verdict'] ?? 'maybe',
                'session_id' => $session->id,
                'details' => $result,
            ];

        } catch (\Exception $e) {
            \Log::error("Evaluation failed: " . $e->getMessage());
            $session->update(['status' => 'failed']);

            return [
                'status' => 'error',
                'message' => 'Evaluation failed: ' . $e->getMessage(),
                'session_id' => $session->id,
            ];
        }
    }

    /**
     * Get evaluation results summary
     */
    public function getResults(EvaluationSession $session): array
    {
        $reports = $session->agentReports;
        $discrepancies = $session->discrepancies;
        $debates = $session->debateLog;

        return [
            'session_id' => $session->id,
            'candidate' => $session->candidate_name,
            'position' => $session->job_title,
            'status' => $session->status,
            'verdict' => $session->final_verdict,
            'reasoning' => json_decode($session->final_reasoning, true),
            'agent_count' => $reports->count(),
            'discrepancies_found' => $discrepancies->count(),
            'debate_entries' => $debates->count(),
            'summary' => $this->generateSummary($session, $reports, $discrepancies),
        ];
    }

    private function generateSummary($session, $reports, $discrepancies): array
    {
        $summary = [
            'total_agents' => $reports->count(),
            'average_confidence' => $reports->avg('confidence_score'),
            'critical_discrepancies' => $discrepancies->where('severity', 'critical')->count(),
            'high_discrepancies' => $discrepancies->where('severity', 'high')->count(),
            'final_verdict' => $session->final_verdict,
        ];

        if ($session->final_reasoning) {
            $reasoning = json_decode($session->final_reasoning, true);
            $summary['chair_confidence'] = $reasoning['confidence'] ?? 'unknown';
            $summary['top_reasons'] = $reasoning['reasons'] ?? [];
            $summary['concerns'] = $reasoning['concerns'] ?? [];
        }

        return $summary;
    }
}
