<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('debate_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluation_session_id')->constrained()->cascadeOnDelete();
            $table->string('agent_name');
            $table->string('agent_role'); // analyst, evaluator, moderator, chair
            $table->enum('stance', ['support_hire', 'oppose_hire', 'clarification', 'challenge'])->default('clarification');
            $table->longText('reasoning');
            $table->longText('targets')->nullable(); // JSON of which agents/discrepancies they're addressing
            $table->integer('sequence_number');
            $table->timestamps();
            $table->index('evaluation_session_id');
            $table->index('agent_role');
            $table->index('sequence_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('debate_entries');
    }
};
