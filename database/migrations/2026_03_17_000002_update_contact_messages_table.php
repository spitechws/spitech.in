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
        Schema::table('contact_messages', function (Blueprint $table) {
            // Add service field
            $table->string('service')->nullable()->after('phone');
            
            // Add is_read boolean (replace status)
            $table->boolean('is_read')->default(false)->after('message');
            
            // Add IP address
            $table->string('ip_address')->nullable()->after('is_read');
            
            // Drop old columns if they exist
            if (Schema::hasColumn('contact_messages', 'subject')) {
                $table->dropColumn('subject');
            }
            if (Schema::hasColumn('contact_messages', 'status')) {
                $table->dropColumn('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropColumn(['service', 'is_read', 'ip_address']);
            
            // Restore old columns
            $table->string('subject')->nullable()->after('phone');
            $table->enum('status', ['unread', 'read', 'replied'])->default('unread')->after('message');
        });
    }
};
