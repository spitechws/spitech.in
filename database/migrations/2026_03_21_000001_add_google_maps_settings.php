<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Setting;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add Google Maps Location Settings
        Setting::firstOrCreate(
            ['key' => 'google_maps_embed_url'],
            [
                'value' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3724.6789!2d82.1593!3d22.0904!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjLCsDA1JzI1LjQiTiA4MsKwMDknMzMuNSJF!5e0!3m2!1sen!2sin!4v1234567890',
                'created_at' => now(),
                'updated_at' => now()
            ]
        );

        Setting::firstOrCreate(
            ['key' => 'google_maps_link'],
            [
                'value' => 'https://maps.google.com/?q=14/178+Samanvaya+Bhawan+Vidya+Nagar+Bilaspur',
                'created_at' => now(),
                'updated_at' => now()
            ]
        );

        Setting::firstOrCreate(
            ['key' => 'office_latitude'],
            [
                'value' => '22.0904',
                'created_at' => now(),
                'updated_at' => now()
            ]
        );

        Setting::firstOrCreate(
            ['key' => 'office_longitude'],
            [
                'value' => '82.1593',
                'created_at' => now(),
                'updated_at' => now()
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Setting::where('key', 'google_maps_embed_url')->delete();
        Setting::where('key', 'google_maps_link')->delete();
        Setting::where('key', 'office_latitude')->delete();
        Setting::where('key', 'office_longitude')->delete();
    }
};
