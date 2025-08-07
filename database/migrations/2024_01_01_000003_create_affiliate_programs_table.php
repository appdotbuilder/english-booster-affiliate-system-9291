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
        Schema::create('affiliate_programs', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Program name (e.g., Kids Online, TOEFL Offline)');
            $table->string('type')->comment('Program type: online, offline, group, branch');
            $table->string('category')->nullable()->comment('Category like Kids, Teen, TOEFL, etc.');
            $table->string('branch')->nullable()->comment('Branch location for offline/branch programs');
            $table->decimal('base_price', 10, 2)->comment('Base price for the program');
            $table->decimal('commission_rate', 5, 2)->default(10.00)->comment('Commission rate percentage');
            $table->text('description')->nullable()->comment('Program description');
            $table->boolean('is_active')->default(true)->comment('Whether the program is active');
            $table->timestamps();

            // Indexes for performance
            $table->index('type');
            $table->index('branch');
            $table->index('is_active');
            $table->index(['type', 'branch']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affiliate_programs');
    }
};