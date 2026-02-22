<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgentReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'evaluation_session_id',
        'agent_type',
        'agent_name',
        'analysis',
        'recommendations',
        'confidence_score',
        'flags',
    ];

    protected $casts = [
        'analysis' => 'array',
        'recommendations' => 'array',
        'flags' => 'array',
        'confidence_score' => 'float',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function evaluationSession(): BelongsTo
    {
        return $this->belongsTo(EvaluationSession::class);
    }
}
