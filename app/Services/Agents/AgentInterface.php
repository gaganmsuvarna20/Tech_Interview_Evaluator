<?php

namespace App\Services\Agents;

use App\Models\EvaluationSession;

interface AgentInterface
{
    public function analyze(EvaluationSession $session): array;
    public function getName(): string;
    public function getRole(): string;
    public function getConfidenceScore(): float;
}
