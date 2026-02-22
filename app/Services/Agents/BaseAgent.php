<?php

namespace App\Services\Agents;

use App\Models\EvaluationSession;
use App\Models\AgentReport;
use OpenAI\Laravel\Facades\OpenAI;

abstract class BaseAgent implements AgentInterface
{
    protected string $name = '';
    protected string $role = '';
    protected float $confidenceScore = 0.85;
    protected string $systemPrompt = '';

    public function getName(): string
    {
        return $this->name;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function getConfidenceScore(): float
    {
        return $this->confidenceScore;
    }

    protected function callLLM(string $prompt, string $model = 'gpt-4'): string
    {
        try {
            $response = OpenAI::chat()->create([
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => $this->systemPrompt,
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'temperature' => 0.7,
                'max_tokens' => 2000,
            ]);

            return $response->choices[0]->message->content;
        } catch (\Exception $e) {
            \Log::error('LLM call failed: ' . $e->getMessage());
            return 'Error communicating with LLM service.';
        }
    }

    protected function saveReport(EvaluationSession $session, array $analysis, array $recommendations, ?array $flags = null): void
    {
        AgentReport::create([
            'evaluation_session_id' => $session->id,
            'agent_type' => $this->role,
            'agent_name' => $this->name,
            'analysis' => json_encode($analysis),
            'recommendations' => json_encode($recommendations),
            'confidence_score' => $this->confidenceScore,
            'flags' => $flags ? json_encode($flags) : null,
        ]);
    }

    abstract public function analyze(EvaluationSession $session): array;
}
