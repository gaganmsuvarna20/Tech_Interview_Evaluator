<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Discrepancy extends Model
{
    use HasFactory;

    protected $fillable = [
        'evaluation_session_id',
        'category',
        'claim',
        'demonstrated_knowledge',
        'severity',
        'description',
        'agent_source',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function evaluationSession(): BelongsTo
    {
        return $this->belongsTo(EvaluationSession::class);
    }
}
