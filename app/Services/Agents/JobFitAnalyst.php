<?php

namespace App\Services\Agents;

use App\Models\EvaluationSession;

class JobFitAnalyst extends BaseAgent
{
    protected string $name = 'Job Fit Analyst';
    protected string $role = 'job_fit_analyst';
    protected string $systemPrompt = <<<PROMPT
You are an expert job fit analyst. Your job is to:
1. Analyze the job description requirements
2. Match candidate's skills, experience, and demonstrated knowledge to the role
3. Identify skill gaps and must-haves vs nice-to-haves
4. Assess long-term growth potential for this role
5. Evaluate cultural and team fit indicators

Return detailed fit analysis.
PROMPT;

    public function analyze(EvaluationSession $session): array
    {
        $prompt = <<<PROMPT
Analyze job fit for a candidate applying to: {$session->job_title}

Job Description:
{$session->job_description}

Candidate's Demonstrated Capabilities (from interview):
{$session->interview_transcript}

Provide:
1. Required skills from job description
2. Candidate's match on each requirement (match percentage)
3. Critical gaps (must-haves)
4. Nice-to-have skills candidate has
5. Growth trajectory assessment
6. Team collaboration indicators
7. Overall fit score (0-100)

Format as JSON with keys: required_skills, skill_matches, critical_gaps, bonuses, growth_potential, team_fit, fit_score
PROMPT;

        $llmResponse = $this->callLLM($prompt);
        $analysis = $this->parseJsonResponse($llmResponse);

        $recommendations = [
            'hire_recommendation' => $analysis['fit_score'] >= 75 ? 'Strong fit' : ($analysis['fit_score'] >= 50 ? 'Moderate fit' : 'Poor fit'),
            'critical_training_needs' => $analysis['critical_gaps'] ?? [],
            'strengths_vs_role' => $analysis['bonuses'] ?? [],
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
            'required_skills' => [],
            'skill_matches' => [],
            'critical_gaps' => [],
            'bonuses' => [],
            'growth_potential' => 'unknown',
            'team_fit' => 'unknown',
            'fit_score' => 50,
        ];
    }
}
