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
        Schema::create('marketing_materials', function (Blueprint $table) {
            $table->id();
            $table->string('title')->comment('Material title');
            $table->text('description')->nullable()->comment('Material description');
            $table->enum('type', ['banner', 'video', 'caption', 'poster', 'brochure', 'social_media'])->comment('Material type');
            $table->string('file_path')->nullable()->comment('File path for downloadable materials');
            $table->text('content')->nullable()->comment('Text content for captions/social media');
            $table->string('dimensions')->nullable()->comment('Dimensions for images/videos');
            $table->json('tags')->nullable()->comment('Tags for categorization');
            $table->boolean('is_featured')->default(false)->comment('Whether material is featured');
            $table->boolean('is_active')->default(true)->comment('Whether material is active');
            $table->integer('download_count')->default(0)->comment('Number of downloads');
            $table->timestamps();

            // Indexes for performance
            $table->index('type');
            $table->index('is_featured');
            $table->index('is_active');
            $table->index(['type', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketing_materials');
    }
};