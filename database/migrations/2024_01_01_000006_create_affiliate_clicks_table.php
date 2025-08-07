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
        Schema::create('affiliate_clicks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('affiliate_id')->constrained('affiliates')->onDelete('cascade');
            $table->foreignId('link_id')->nullable()->constrained('affiliate_links')->onDelete('set null');
            $table->foreignId('program_id')->nullable()->constrained('affiliate_programs')->onDelete('set null');
            $table->string('ip_address')->comment('Visitor IP address');
            $table->text('user_agent')->nullable()->comment('Browser user agent');
            $table->string('referrer')->nullable()->comment('Referrer URL');
            $table->string('utm_source')->nullable()->comment('UTM source');
            $table->string('utm_medium')->nullable()->comment('UTM medium');
            $table->string('utm_campaign')->nullable()->comment('UTM campaign');
            $table->string('device_type')->nullable()->comment('Device type: desktop, mobile, tablet');
            $table->string('browser')->nullable()->comment('Browser name');
            $table->string('os')->nullable()->comment('Operating system');
            $table->string('country')->nullable()->comment('Visitor country');
            $table->string('city')->nullable()->comment('Visitor city');
            $table->boolean('is_unique')->default(true)->comment('Whether this is a unique click from this IP');
            $table->timestamp('clicked_at')->useCurrent()->comment('When the click occurred');
            $table->timestamps();

            // Indexes for performance
            $table->index('affiliate_id');
            $table->index('ip_address');
            $table->index('clicked_at');
            $table->index('is_unique');
            $table->index(['affiliate_id', 'clicked_at']);
            $table->index(['ip_address', 'affiliate_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affiliate_clicks');
    }
};