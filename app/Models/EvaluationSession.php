<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class EvaluationSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'candidate_name',
        'candidate_email',
        'job_title',
        'resume',
        'interview_transcript',
        'job_description',
        'status',
        'final_verdict',
        'final_reasoning',
        'created_by',
    ];

    protected $casts = [
        'resume' => 'array',
        'interview_transcript' => 'array',
        'job_description' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function agentReports(): HasMany
    {
        return $this->hasMany(AgentReport::class);
    }

    public function discrepancies(): HasMany
    {
        return $this->hasMany(Discrepancy::class);
    }

    public function debateLog(): HasMany
    {
        return $this->hasMany(DebateEntry::class);
    }

    public function videoMeeting(): HasOne
    {
        return $this->hasOne(VideoMeeting::class, 'evaluation_session_id');
    }
}
