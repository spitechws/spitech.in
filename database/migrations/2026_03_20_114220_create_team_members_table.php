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
        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('designation');
            $table->text('message')->nullable(); // Quote/message from team member
            $table->string('photo')->nullable(); // Photo path
            $table->string('department')->default('team'); // leadership, development, design, marketing, support
            $table->integer('order')->default(0);
            $table->boolean('is_featured')->default(false); // Show in leadership section
            $table->json('social_links')->nullable(); // LinkedIn, GitHub, etc.
            $table->integer('experience_years')->nullable();
            $table->integer('projects_count')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('team_members');
    }
};
