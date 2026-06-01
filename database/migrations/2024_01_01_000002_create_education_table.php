<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('education', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('level', [
                'certificate',
                'diploma',
                'higher_diploma',
                'degree',
                'masters',
                'phd'
            ]);
            $table->string('field_of_study');
            $table->string('institution');
            $table->year('graduation_year');
            $table->timestamps();
            $table->index('user_id');
            $table->index('field_of_study');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('education');
    }
};
