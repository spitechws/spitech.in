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
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['video', 'text'])->default('text'); // testimonial type
            
            // For both video and text testimonials
            $table->string('name'); // customer name
            $table->string('designation')->nullable(); // designation
            $table->text('description'); // testimonial text or video description
            
            // For video testimonials only
            $table->string('video_url')->nullable(); // YouTube URL (full or short)
            $table->string('video_id')->nullable(); // extracted YouTube video ID
            $table->string('thumbnail')->nullable(); // custom thumbnail path
            $table->boolean('use_default_thumbnail')->default(true); // use auto-generated or custom
            
            // For text testimonials only
            $table->string('image')->nullable(); // customer photo for text testimonials
            $table->integer('rating')->default(5); // rating (1-5 stars)
            
            // Common fields
            $table->boolean('is_active')->default(true);
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
