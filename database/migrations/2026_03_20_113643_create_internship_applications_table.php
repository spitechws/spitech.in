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
        Schema::create('internship_applications', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone');
            $table->string('whatsapp')->nullable();
            $table->string('qualification');
            $table->string('college')->nullable();
            $table->integer('graduation_year')->nullable();
            $table->string('skills')->nullable();
            $table->string('domain'); // Web Development, Digital Marketing, App Development
            $table->string('duration'); // 3 months, 6 months
            $table->string('mode'); // On-site, Remote
            $table->date('start_date')->nullable();
            $table->text('why_internship');
            $table->text('projects')->nullable();
            $table->string('resume_path');
            $table->enum('status', ['pending', 'reviewed', 'shortlisted', 'rejected', 'hired'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('internship_applications');
    }
};
