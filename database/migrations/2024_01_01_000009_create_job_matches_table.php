<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('job_id')->constrained('jobs')->onDelete('cascade');
            $table->decimal('match_score', 5, 2);
            $table->decimal('field_score', 5, 2)->default(0);
            $table->decimal('education_score', 5, 2)->default(0);
            $table->decimal('skills_score', 5, 2)->default(0);
            $table->boolean('email_sent')->default(false);
            $table->timestamp('email_sent_at')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'job_id']);
            $table->index('user_id');
            $table->index('job_id');
            $table->index('match_score');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_matches');
    }
};
