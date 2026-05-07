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
        Schema::create('expert_courses', function (Blueprint $table) {
            $table->id();
            // Expert relation
            $table->unsignedBigInteger('expert_id');

            // Course details
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('cover_image')->nullable();
            $table->enum('status', ['draft', 'published'])->default('draft');

            // Foreign Key
            $table->foreign('expert_id')
                  ->references('id')
                  ->on('experts')
                  ->onDelete('cascade');
            $table->timestamps();
        });

        // Pivot Table
        Schema::create('course_session', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('course_id');
            $table->unsignedBigInteger('session_id');

            $table->foreign('course_id')->references('id')->on('expert_courses')->onDelete('cascade');
            $table->foreign('session_id')->references('id')->on('expert_sessions')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_session');
        Schema::dropIfExists('expert_courses');
    }
};
