<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('discrepancies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluation_session_id')->constrained()->cascadeOnDelete();
            $table->string('category'); // skill, experience, project, language, etc.
            $table->text('claim'); // What was claimed in resume
            $table->text('demonstrated_knowledge'); // What was shown in interview
            $table->enum('severity', ['low', 'medium', 'high', 'critical']);
            $table->longText('description');
            $table->string('agent_source'); // Which agent identified this
            $table->timestamps();
            $table->index('evaluation_session_id');
            $table->index('severity');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discrepancies');
    }
};
