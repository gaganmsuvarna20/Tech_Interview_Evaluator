<?php

namespace App\Services\Agents;

use App\Models\EvaluationSession;
use App\Models\Discrepancy;

class ContradictionDetector extends BaseAgent
{
    protected string $name = 'Contradiction Detector';
    protected string $role = 'contradiction_detector';
    protected string $systemPrompt = <<<PROMPT
You are an expert at detecting inconsistencies and contradictions. Your job is to:
1. Find contradictions between resume claims and interview responses
2. Identify skills claimed but not demonstrated
3. Spot overstatements or exaggerations
4. Flag behavioral inconsistencies
5. Highlight missing verification for critical skills

Be thorough and specific about each discrepancy.
PROMPT;

    public function analyze(EvaluationSession $session): array
    {
        $prompt = <<<PROMPT
Find contradictions and discrepancies between this resume and interview:

RESUME:
{$session->resume}

INTERVIEW TRANSCRIPT:
{$session->interview_transcript}

Identify:
1. Skills claimed in resume but not demonstrated in interview
2. Projects mentioned in resume but not discussed or vaguely discussed
3. Experience level inconsistencies
4. Technical claims not supported by interview responses
5. Unexplained knowledge gaps
6. Confidence level mismatches (confident claims vs hesitant responses)

For each discrepancy, provide:
- What was claimed
- What was demonstrated
- Severity (low/medium/high/critical)
- Brief explanation

Format as JSON array of objects with keys: category, claim, demonstrated, severity, explanation
PROMPT;

        $llmResponse = $this->callLLM($prompt);
        $discrepancies = $this->parseDiscrepancies($llmResponse);

        // Save discrepancies to database
        foreach ($discrepancies as $disc) {
            Discrepancy::create([
                'evaluation_session_id' => $session->id,
                'category' => $disc['category'] ?? 'unknown',
                'claim' => $disc['claim'] ?? '',
                'demonstrated_knowledge' => $disc['demonstrated'] ?? '',
                'severity' => $disc['severity'] ?? 'low',
                'description' => $disc['explanation'] ?? '',
                'agent_source' => $this->name,
            ]);
        }

        $recommendations = [
            'total_discrepancies_found' => count($discrepancies),
            'critical_issues' => count(array_filter($discrepancies, fn($d) => $d['severity'] === 'critical')),
            'verification_needed' => true,
        ];

        $this->saveReport($session, ['discrepancies' => $discrepancies], $recommendations);

        return [
            'status' => 'success',
            'discrepancies_found' => count($discrepancies),
            'discrepancies' => $discrepancies,
            'recommendations' => $recommendations,
        ];
    }

    private function parseDiscrepancies(string $response): array
    {
        try {
            if (str_contains($response, '[')) {
                $jsonStart = strpos($response, '[');
                $jsonEnd = strrpos($response, ']');
                $jsonString = substr($response, $jsonStart, $jsonEnd - $jsonStart + 1);
                $data = json_decode($jsonString, true);
                return is_array($data) ? $data : [];
            }
        } catch (\Exception $e) {
            \Log::error('JSON parsing failed: ' . $e->getMessage());
        }

        return [];
    }
}
