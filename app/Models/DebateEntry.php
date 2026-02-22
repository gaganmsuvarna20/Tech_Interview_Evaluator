<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DebateEntry extends Model
{
	use HasFactory;

	protected $fillable = [
		'evaluation_session_id',
		'agent_name',
		'agent_role',
		'stance',
		'reasoning',
		'targets',
		'sequence_number',
	];

	protected $casts = [
		'targets' => 'array',
		'sequence_number' => 'integer',
		'created_at' => 'datetime',
		'updated_at' => 'datetime',
	];

	public function evaluationSession(): BelongsTo
	{
		return $this->belongsTo(EvaluationSession::class);
	}
}
