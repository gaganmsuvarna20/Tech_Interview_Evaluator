<?php

namespace App\Services\Agents;

use App\Models\EvaluationSession;

class InterviewEvaluator extends BaseAgent
{
    protected string $name = 'Interview Evaluator';
    protected string $role = 'interview_evaluator';
    protected string $systemPrompt = <<<PROMPT
You are an expert technical interviewer. Your job is to:
1. Analyze the candidate's interview responses for technical depth and understanding
2. Assess problem-solving approach and communication clarity
3. Identify knowledge gaps or weak areas
4. Rate the candidate's practical understanding vs theoretical knowledge
5. Score interview performance holistically

Return structured evaluation with clear reasoning for scores.
PROMPT;

    public function analyze(EvaluationSession $session): array
    {
        $prompt = <<<PROMPT
Evaluate this interview transcript for a {$session->job_title} position:

{$session->interview_transcript}

Provide:
1. Overall technical understanding level (beginner/intermediate/advanced/expert)
2. Problem-solving approach quality
3. Communication and clarity assessment
4. Knowledge gaps identified
5. Practical experience indicators
6. Consistency with resume claims
7. Overall interview performance score (0-100)

Format as JSON with keys: technical_level, problem_solving, communication, gaps, practical_indicators, resume_consistency, performance_score
PROMPT;

        $llmResponse = $this->callLLM($prompt);
        $analysis = $this->parseJsonResponse($llmResponse);

        $recommendations = [
            'hiring_consideration' => $analysis['performance_score'] >= 70 ? 'Strong candidate' : 'Review carefully',
            'skill_verification' => $analysis['gaps'] ?? [],
            'consistency_with_resume' => $analysis['resume_consistency'] ?? 'Unknown',
        ];

        $this->saveReport($session, $analysis, $recommendations);

        return [
            'status' => 'success',
            'analysis' => $analysis,
            'recommendations' => $recommendations,
        ];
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
            'technical_level' => 'unknown',
            'problem_solving' => 'unknown',
            'communication' => 'unknown',
            'gaps' => [],
            'practical_indicators' => [],
            'resume_consistency' => 'unknown',
            'performance_score' => 50,
        ];
    }
}
