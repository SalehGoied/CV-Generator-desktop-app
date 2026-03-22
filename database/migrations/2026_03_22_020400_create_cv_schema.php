<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cvs', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('title');
            $table->string('template')->default('classic');
            $table->string('full_name');
            $table->string('email')->nullable();
            $table->string('phone', 80)->nullable();
            $table->text('address')->nullable();
            $table->text('summary')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('github')->nullable();
            $table->string('website')->nullable();
            $table->json('skills')->nullable();
            $table->timestamps();
        });

        Schema::create('cv_experiences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cv_id')->constrained('cvs')->cascadeOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('title')->default('');
            $table->string('company')->default('');
            $table->string('period')->default('');
            $table->text('description')->nullable();
            $table->json('links')->nullable();
            $table->timestamps();
        });

        Schema::create('cv_education', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cv_id')->constrained('cvs')->cascadeOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('degree')->default('');
            $table->string('school')->default('');
            $table->string('year')->default('');
            $table->text('description')->nullable();
            $table->json('links')->nullable();
            $table->timestamps();
        });

        Schema::create('cv_projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cv_id')->constrained('cvs')->cascadeOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('title')->default('');
            $table->text('description')->nullable();
            $table->string('url')->nullable();
            $table->json('links')->nullable();
            $table->timestamps();
        });

        Schema::create('cv_other_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cv_id')->constrained('cvs')->cascadeOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('title')->default('');
            $table->text('body')->nullable();
            $table->json('links')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cv_other_sections');
        Schema::dropIfExists('cv_projects');
        Schema::dropIfExists('cv_education');
        Schema::dropIfExists('cv_experiences');
        Schema::dropIfExists('cvs');
    }
};
