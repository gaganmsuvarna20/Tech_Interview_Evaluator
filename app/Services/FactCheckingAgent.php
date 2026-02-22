<?php

namespace App\Services;

use App\Models\EvaluationSession;
use OpenAI\Client;
use Illuminate\Support\Facades\Log;

class FactCheckingAgent extends BaseAgent
{
    /**
     * Check facts stated during interview against resume claims
     */
    public function checkFacts(EvaluationSession $evaluation, string $notes = '', string $transcript = ''): array
    {
        try {
            // Extract resume data
            $resumeData = $this->extractResumeData($evaluation);
            
            // Extract interview claims from transcript and notes
            $interviewClaims = $this->extractInterviewClaims($transcript, $notes);
            
            // Verify each claim against resume
            $factChecks = $this->verifyClaimsAgainstResume($resumeData, $interviewClaims, $evaluation);
            
            Log::info('Fact checks completed', [
                'evaluation_id' => $evaluation->id,
                'claims_verified' => count($factChecks),
                'timestamp' => now()
            ]);
            
            return $factChecks;
        } catch (\Exception $e) {
            Log::error('Fact checking error: ' . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Extract resume data from evaluation
     */
    private function extractResumeData(EvaluationSession $evaluation): array
    {
        return [
            'candidate_name' => $evaluation->candidate_name ?? 'Unknown',
            'skills' => $this->parseSkills($evaluation->resume_text ?? ''),
            'experience' => $this->parseExperience($evaluation->resume_text ?? ''),
            'education' => $this->parseEducation($evaluation->resume_text ?? ''),
            'raw_resume' => $evaluation->resume_text ?? ''
        ];
    }
    
    /**
     * Extract claims made during interview
     */
    private function extractInterviewClaims(string $transcript, string $notes): array
    {
        if (empty($transcript) && empty($notes)) {
            return [];
        }
        
        $combinedText = "Interview Transcript:\n{$transcript}\n\nInterview Notes:\n{$notes}";
        
        // Use GPT to extract key claims
        $prompt = <<<PROMPT
From the following interview transcript and notes, extract all factual claims made by the candidate.
Focus on claims about skills, experience, projects, education, and accomplishments.
Return a JSON array of claims.

Format: [{"claim": "statement", "category": "skill|experience|education|achievement"}]

$combinedText
PROMPT;

        try {
            $response = $this->client->chat()->create([
                'model' => 'gpt-4',
                'messages' => [
                    ['role' => 'system', 'content' => 'You are an expert at extracting factual claims from interview transcripts. Return only valid JSON.'],
                    ['role' => 'user', 'content' => $prompt]
                ],
                'temperature' => 0.3,
                'max_tokens' => 1000
            ]);
            
            $content = $response->choices[0]->message->content;
            $claims = json_decode($content, true);
            
            return is_array($claims) ? $claims : [];
        } catch (\Exception $e) {
            Log::error('Interview claim extraction failed: ' . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Verify interview claims against resume
     */
    private function verifyClaimsAgainstResume(array $resumeData, array $interviewClaims, EvaluationSession $evaluation): array
    {
        if (empty($interviewClaims)) {
            return [];
        }
        
        $factChecks = [];
        
        foreach ($interviewClaims as $claim) {
            $verification = $this->verifySingleClaim(
                $claim,
                $resumeData,
                $evaluation
            );
            
            $factChecks[] = [
                'claim' => $claim['claim'] ?? '',
                'category' => $claim['category'] ?? 'unknown',
                'verified' => $verification['verified'],
                'confidence' => $verification['confidence'],
                'explanation' => $verification['explanation'],
                'source' => 'resume_verification',
                'checked_at' => now()->toIso8601String()
            ];
        }
        
        return $factChecks;
    }
    
    /**
     * Verify a single claim
     */
    private function verifySingleClaim(array $claim, array $resumeData, EvaluationSession $evaluation): array
    {
        $resumeText = $resumeData['raw_resume'];
        $claimText = $claim['claim'] ?? '';
        
        if (empty($claimText)) {
            return [
                'verified' => false,
                'confidence' => 0,
                'explanation' => 'Empty claim'
            ];
        }
        
        $prompt = <<<PROMPT
Resume Content:
$resumeText

Interview Claim: $claimText

Does this claim match or align with the resume? Analyze carefully.

Return a JSON object with:
{
  "verified": boolean (true if claim matches resume, false otherwise),
  "confidence": number (0-1, how confident you are),
  "explanation": "brief explanation",
  "discrepancy": "describe any inconsistency if exists"
}
PROMPT;

        try {
            $response = $this->client->chat()->create([
                'model' => 'gpt-4',
                'messages' => [
                    ['role' => 'system', 'content' => 'You are a fact-checking expert. Compare interview claims with resumes. Return only valid JSON.'],
                    ['role' => 'user', 'content' => $prompt]
                ],
                'temperature' => 0.3,
                'max_tokens' => 500
            ]);
            
            $content = $response->choices[0]->message->content;
            $result = json_decode($content, true);
            
            return [
                'verified' => $result['verified'] ?? false,
                'confidence' => $result['confidence'] ?? 0,
                'explanation' => $result['explanation'] ?? 'Unable to verify',
                'discrepancy' => $result['discrepancy'] ?? ''
            ];
        } catch (\Exception $e) {
            Log::error('Single claim verification failed: ' . $e->getMessage());
            return [
                'verified' => false,
                'confidence' => 0,
                'explanation' => 'Verification error: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Parse skills from resume text
     */
    private function parseSkills(string $text): array
    {
        // Simple extraction - can be enhanced
        $skillKeywords = ['skill', 'proficiency', 'expertise', 'competency'];
        $skills = [];
        
        foreach ($skillKeywords as $keyword) {
            if (stripos($text, $keyword) !== false) {
                preg_match_all('/(?:' . $keyword . '[\s:]*)([^\n]+)/i', $text, $matches);
                $skills = array_merge($skills, $matches[1] ?? []);
            }
        }
        
        return array_unique($skills);
    }
    
    /**
     * Parse experience from resume text
     */
    private function parseExperience(string $text): array
    {
        $experience = [];
        
        // Extract job titles and companies
        preg_match_all('/(?:title|position|role|job)[:\s]+([^\n]+)/i', $text, $matches);
        $experience['positions'] = $matches[1] ?? [];
        
        // Extract years of experience
        preg_match_all('/(\d+)\s*(?:years?|yrs?)\s+(?:of\s+)?(?:experience|exp)/i', $text, $matches);
        $experience['years'] = $matches[1] ?? [];
        
        return $experience;
    }
    
    /**
     * Parse education from resume text
     */
    private function parseEducation(string $text): array
    {
        $education = [];
        
        // Extract degrees
        preg_match_all('/(?:degree|diploma|certificate|certification)[:\s]*([^\n]+)/i', $text, $matches);
        $education['degrees'] = $matches[1] ?? [];
        
        // Extract universities
        preg_match_all('/(?:university|college|school|institute)[:\s]*([^\n]+)/i', $text, $matches);
        $education['institutions'] = $matches[1] ?? [];
        
        return $education;
    }
}
