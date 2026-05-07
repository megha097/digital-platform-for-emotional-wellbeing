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
        Schema::create('expert_sessions', function (Blueprint $table) {
            $table->id();
            // Expert Relation
            $table->unsignedBigInteger('expert_id');

            // Session Details
            $table->string('title');
            $table->text('description')->nullable();

            // Session Type
            $table->enum('session_type', ['youtube', 'audio']);

            // Media
            $table->string('youtube_link')->nullable();
            $table->string('audio_file')->nullable();

            // Foreign Key
            $table->foreign('expert_id')
                ->references('id')
                ->on('experts');
                
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expert_sessions');
    }
};
