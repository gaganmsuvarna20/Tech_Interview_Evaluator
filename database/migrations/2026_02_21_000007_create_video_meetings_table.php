<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('video_meetings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('evaluation_session_id');
            $table->string('meet_link')->nullable();
            $table->string('meeting_code')->unique();
            $table->enum('status', ['scheduled', 'in_progress', 'completed', 'cancelled'])->default('scheduled');
            $table->dateTime('scheduled_at')->nullable();
            $table->dateTime('started_at')->nullable();
            $table->dateTime('ended_at')->nullable();
            $table->text('notes')->nullable();
            $table->json('fact_checks')->nullable(); // Array of fact checks against resume
            $table->text('transcript')->nullable(); // Meeting transcript
            $table->boolean('recording_available')->default(false);
            $table->string('recording_url')->nullable();
            $table->timestamps();
            
            $table->foreign('evaluation_session_id')->references('id')->on('evaluation_sessions')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('video_meetings');
    }
};
