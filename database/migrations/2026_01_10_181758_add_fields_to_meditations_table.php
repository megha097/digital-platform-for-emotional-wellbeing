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
        Schema::table('meditations', function (Blueprint $table) {
            $table->string('type')->after('title');
            $table->text('steps')->after('description');
            $table->string('video_url')->nullable()->after('steps');
            $table->string('image')->nullable()->after('video_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('meditations', function (Blueprint $table) {
            $table->dropColumn(['type','steps','video_url','image']);
        });
    }
};
