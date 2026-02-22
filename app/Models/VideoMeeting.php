<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoMeeting extends Model
{
    protected $fillable = [
        'evaluation_session_id',
        'meet_link',
        'meeting_code',
        'status',
        'scheduled_at',
        'started_at',
        'ended_at',
        'notes',
        'fact_checks',
        'transcript',
        'recording_available',
        'recording_url',
    ];

    protected $casts = [
        'fact_checks' => 'array',
        'scheduled_at' => 'datetime',
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    /**
     * Get the evaluation session
     */
    public function evaluationSession()
    {
        return $this->belongsTo(EvaluationSession::class);
    }
}
