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
        Schema::table('products', function (Blueprint $table) {
            // Extended product information
            $table->string('subtitle')->nullable()->after('name');
            $table->string('type')->nullable()->after('subtitle');
            $table->string('volume')->nullable()->after('type');
            $table->string('usage')->nullable()->after('volume');
            $table->string('artikel_nr')->nullable()->after('usage');
            
            // Multiple images stored as JSON array
            $table->json('gallery_images')->nullable()->after('image');
            
            // Certifications and badges as JSON arrays
            $table->json('certifications')->nullable()->after('description');
            $table->json('badges')->nullable()->after('certifications');
            
            // Technical specifications as JSON array
            $table->json('technical_specs')->nullable()->after('badges');
            
            // Datasheet/PDF download link
            $table->string('datasheet_url')->nullable()->after('technical_specs');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'subtitle',
                'type',
                'volume',
                'usage',
                'artikel_nr',
                'gallery_images',
                'certifications',
                'badges',
                'technical_specs',
                'datasheet_url'
            ]);
        });
    }
};
