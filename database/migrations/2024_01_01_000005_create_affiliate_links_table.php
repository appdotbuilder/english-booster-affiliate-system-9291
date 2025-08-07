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
        Schema::create('affiliate_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('affiliate_id')->constrained('affiliates')->onDelete('cascade');
            $table->foreignId('program_id')->nullable()->constrained('affiliate_programs')->onDelete('set null');
            $table->string('link_code')->unique()->comment('Unique link identifier');
            $table->string('original_url')->comment('Original destination URL');
            $table->string('tracking_url')->comment('Full tracking URL with parameters');
            $table->string('utm_source')->nullable()->comment('UTM source parameter');
            $table->string('utm_medium')->nullable()->comment('UTM medium parameter');
            $table->string('utm_campaign')->nullable()->comment('UTM campaign parameter');
            $table->string('qr_code_path')->nullable()->comment('Path to generated QR code image');
            $table->integer('click_count')->default(0)->comment('Number of times link was clicked');
            $table->boolean('is_active')->default(true)->comment('Whether the link is active');
            $table->timestamps();

            // Indexes for performance
            $table->index('link_code');
            $table->index('affiliate_id');
            $table->index('program_id');
            $table->index('is_active');
            $table->index(['affiliate_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affiliate_links');
    }
};