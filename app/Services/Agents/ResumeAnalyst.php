<?php

namespace App\Services\Agents;

use App\Models\EvaluationSession;

class ResumeAnalyst extends BaseAgent
{
    protected string $name = 'Resume Analyst';
    protected string $role = 'resume_analyst';
    protected string $systemPrompt = <<<PROMPT
You are an expert technical resume analyst. Your job is to:
1. Analyze the candidate's resume for technical skills, experience, and accomplishments
2. Identify specific claims about expertise, technologies, and project involvement
3. Rate the clarity and credibility of resume claims
4. Flag any red flags (gaps, inconsistencies, unexplained transitions)
5. Score the technical depth demonstrated

Return a structured analysis with:
- Key technical skills claimed
- Project highlights
- Experience timeline assessment
- Red flags and concerns
- Overall resume credibility score (0-100)
PROMPT;

    public function analyze(EvaluationSession $session): array
    {
        $prompt = <<<PROMPT
Analyze this resume for a {$session->job_title} position:

{$session->resume}

Please provide:
1. List all claimed technical skills and frameworks
2. Assess the depth of claimed expertise (junior/mid/senior level)
3. Identify major projects and contributions
4. Note any employment gaps or unusual transitions
5. Flag suspicious or vague claims
6. Overall assessment of resume quality and credibility

Format your response as JSON with keys: skills, depth_assessment, projects, gaps, red_flags, credibility_score
PROMPT;

        $llmResponse = $this->callLLM($prompt);
        $analysis = $this->parseJsonResponse($llmResponse);

        $recommendations = [
            'key_skills_to_verify_in_interview' => $analysis['skills'] ?? [],
            'areas_to_probe_deeply' => $analysis['red_flags'] ?? [],
            'credibility_concerns' => $analysis['credibility_score'] < 60 ? 'High' : 'Low',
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
            // Try to extract JSON from the response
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
            'skills' => [],
            'depth_assessment' => 'Unable to parse',
            'projects' => [],
            'gaps' => [],
            'red_flags' => [],
            'credibility_score' => 50,
        ];
    }
}
