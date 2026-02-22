<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agent_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluation_session_id')->constrained()->cascadeOnDelete();
            $table->string('agent_type'); // resume_analyst, interview_evaluator, job_fit_analyst, etc.
            $table->string('agent_name');
            $table->longText('analysis');
            $table->longText('recommendations');
            $table->float('confidence_score');
            $table->longText('flags')->nullable();
            $table->timestamps();
            $table->index('evaluation_session_id');
            $table->index('agent_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agent_reports');
    }
};
