<?php

namespace App\Services\Agents;

use App\Models\EvaluationSession;
use App\Models\AgentReport;
use App\Models\Discrepancy;
use App\Models\DebateEntry;

class HiringChair extends BaseAgent
{
    protected string $name = 'Hiring Chair';
    protected string $role = 'hiring_chair';
    protected string $systemPrompt = <<<PROMPT
You are the chair of a technical hiring panel with final decision authority. Your job is to:
1. Review all agent reports, debates, and discrepancies
2. Weigh the evidence holistically
3. Make a fair, defensible hiring decision
4. Provide clear reasoning for the decision
5. Flag any concerns about the decision

Be objective, thorough, and base your decision on evidence.
PROMPT;

    public function analyze(EvaluationSession $session): array
    {
        // Gather all evidence
        $reports = AgentReport::where('evaluation_session_id', $session->id)->get();
        $discrepancies = Discrepancy::where('evaluation_session_id', $session->id)->get();
        $debates = DebateEntry::where('evaluation_session_id', $session->id)->orderBy('sequence_number')->get();

        $summaryText = $this->generateSummary($session, $reports, $discrepancies, $debates);

        $prompt = <<<PROMPT
Based on this complete hiring panel review, make a final hiring decision:

{$summaryText}

Provide:
1. Final verdict (hire / no_hire / maybe)
2. Confidence in decision (0-100)
3. Top 3 reasons for the decision
4. Key concerns or caveats
5. Recommended next steps

Format as JSON with keys: verdict, confidence, reasons, concerns, next_steps
PROMPT;

        $llmResponse = $this->callLLM($prompt);
        $decision = $this->parseDecision($llmResponse);

        // Update session with final verdict
        $session->update([
            'status' => 'completed',
            'final_verdict' => $decision['verdict'] ?? 'maybe',
            'final_reasoning' => json_encode($decision),
        ]);

        // Log the chair's decision as a debate entry
        DebateEntry::create([
            'evaluation_session_id' => $session->id,
            'agent_name' => $this->name,
            'agent_role' => $this->role,
            'stance' => $this->mapVerdictToStance($decision['verdict'] ?? 'maybe'),
            'reasoning' => json_encode($decision),
            'targets' => json_encode(['all_agents']),
            'sequence_number' => 999, // Final entry
        ]);

        return [
            'status' => 'success',
            'verdict' => $decision['verdict'] ?? 'maybe',
            'decision' => $decision,
        ];
    }

    private function generateSummary($session, $reports, $discrepancies, $debates): string
    {
        $summary = "CANDIDATE: {$session->candidate_name}\n";
        $summary .= "POSITION: {$session->job_title}\n\n";

        $summary .= "=== AGENT REPORTS ===\n";
        foreach ($reports as $report) {
            $summary .= "\n{$report->agent_name} (Confidence: {$report->confidence_score}):\n";
            $summary .= "{$report->analysis}\n";
        }

        $summary .= "\n=== DISCREPANCIES FOUND ===\n";
        if ($discrepancies->count() > 0) {
            foreach ($discrepancies as $disc) {
                $summary .= "\n[{$disc->severity}] {$disc->category}:\n";
                $summary .= "  Claim: {$disc->claim}\n";
                $summary .= "  Demonstrated: {$disc->demonstrated_knowledge}\n";
            }
        } else {
            $summary .= "No major discrepancies found.\n";
        }

        $summary .= "\n=== DEBATE SUMMARY ===\n";
        if ($debates->count() > 0) {
            foreach ($debates->take(5) as $entry) { // Limit to first 5 debates
                $summary .= "\n{$entry->agent_name} ({$entry->stance}):\n";
                $summary .= "{$entry->reasoning}\n";
            }
        }

        return $summary;
    }

    private function mapVerdictToStance(?string $verdict): string
    {
        return match ($verdict) {
            'hire' => 'support_hire',
            'no_hire' => 'oppose_hire',
            default => 'clarification',
        };
    }

    private function parseDecision(string $response): array
    {
        try {
            if (str_contains($response, '{')) {
                $jsonStart = strpos($response, '{');
                $jsonEnd = strrpos($response, '}');
                $jsonString = substr($response, $jsonStart, $jsonEnd - $jsonStart + 1);
                return json_decode($jsonString, true) ?? [];
            }
        } catch (\Exception $e) {
            \Log::error('JSON parsing failed: ' . $e->getMessage());
        }

        return [
            'verdict' => 'maybe',
            'confidence' => 50,
            'reasons' => ['Unable to parse LLM response'],
            'concerns' => [],
            'next_steps' => [],
        ];
    }
}
