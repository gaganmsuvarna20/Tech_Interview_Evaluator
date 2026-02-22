<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluation_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('candidate_name');
            $table->string('candidate_email')->unique();
            $table->string('job_title');
            $table->longText('resume');
            $table->longText('interview_transcript');
            $table->longText('job_description');
            $table->enum('status', ['pending', 'evaluating', 'completed', 'failed'])->default('pending');
            $table->enum('final_verdict', ['hire', 'no_hire', 'maybe'])->nullable();
            $table->longText('final_reasoning')->nullable();
            $table->string('created_by')->default('system');
            $table->timestamps();
            $table->index('status');
            $table->index('final_verdict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluation_sessions');
    }
};
