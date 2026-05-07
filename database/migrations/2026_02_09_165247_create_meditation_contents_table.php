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
        Schema::create('meditation_contents', function (Blueprint $table) {
            $table->id();
            
            // Admin / Specialist who created content
            $table->foreignId('created_by')
                  ->constrained('users')
                  ->onDelete('cascade');

            $table->string('title');

            $table->text('description');
            $table->longText('steps');

            // YouTube link only
            $table->string('video_url');

            // Image thumbnail
            $table->string('image')->nullable();

            $table->string('duration');

            // Future moderation control
            $table->enum('status',['active','inactive'])
                  ->default('active');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meditation_contents');
    }
};
