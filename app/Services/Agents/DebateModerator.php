<?php

namespace App\Services\Agents;

use App\Models\EvaluationSession;
use App\Models\DebateEntry;
use App\Models\AgentReport;

class DebateModerator extends BaseAgent
{
    protected string $name = 'Debate Moderator';
    protected string $role = 'debate_moderator';
    protected string $systemPrompt = <<<PROMPT
You are an expert debate moderator orchestrating a hiring panel discussion. Your job is to:
1. Synthesize reports from all agents
2. Identify key points of agreement and disagreement
3. Challenge weak arguments
4. Ask probing questions to clarify positions
5. Facilitate productive debate

You must be fair, logical, and push for consensus while respecting evidence.
PROMPT;

    public function analyze(EvaluationSession $session): array
    {
        // Get all existing reports
        $reports = AgentReport::where('evaluation_session_id', $session->id)->get();

        $reportsText = $this->formatReports($reports);

        $prompt = <<<PROMPT
Review these hiring panel reports and facilitate debate:

{$reportsText}

As the moderator, provide:
1. Key areas of agreement among agents
2. Key areas of disagreement
3. Critical questions that need answering
4. Challenges to any weak arguments
5. Emerging consensus

Format as JSON with keys: agreements, disagreements, critical_questions, argument_challenges, emerging_consensus
PROMPT;

        $llmResponse = $this->callLLM($prompt);
        $analysis = $this->parseJsonResponse($llmResponse);

        // Log debate entry
        DebateEntry::create([
            'evaluation_session_id' => $session->id,
            'agent_name' => $this->name,
            'agent_role' => $this->role,
            'stance' => 'clarification',
            'reasoning' => json_encode($analysis),
            'targets' => json_encode(array_keys($reports->pluck('agent_type')->unique()->toArray())),
            'sequence_number' => 1,
        ]);

        return [
            'status' => 'success',
            'analysis' => $analysis,
        ];
    }

    private function formatReports($reports): string
    {
        $formatted = "";
        foreach ($reports as $report) {
            $formatted .= "\n\n{$report->agent_name} ({$report->agent_type}):\n";
            $formatted .= "Confidence: {$report->confidence_score}\n";
            $formatted .= "Analysis: {$report->analysis}\n";
            $formatted .= "Recommendations: {$report->recommendations}\n";
        }
        return $formatted;
    }

    private function parseJsonResponse(string $response): array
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
            'agreements' => [],
            'disagreements' => [],
            'critical_questions' => [],
            'argument_challenges' => [],
            'emerging_consensus' => '',
        ];
    }
}
