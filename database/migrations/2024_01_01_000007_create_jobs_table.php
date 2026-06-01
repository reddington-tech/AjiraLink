<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('organization');
            $table->string('location');
            $table->string('job_category');
            $table->enum('job_type', ['full_time', 'part_time', 'contract', 'temporary', 'internship']);
            $table->text('description');
            $table->enum('minimum_education_level', [
                'certificate',
                'diploma',
                'higher_diploma',
                'degree',
                'masters',
                'phd'
            ]);
            $table->string('required_field_of_study')->nullable();
            $table->integer('years_of_experience_required')->default(0);
            $table->date('application_deadline');
            $table->string('application_link')->nullable();
            $table->enum('status', ['draft', 'published', 'closed'])->default('draft');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->index('status');
            $table->index('slug');
            $table->index('created_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
