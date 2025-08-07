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
        Schema::create('affiliate_coupons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('affiliate_id')->constrained('affiliates')->onDelete('cascade');
            $table->string('code')->unique()->comment('Unique coupon code');
            $table->string('name')->comment('Coupon name/description');
            $table->enum('discount_type', ['percentage', 'fixed'])->comment('Discount type');
            $table->decimal('discount_value', 8, 2)->comment('Discount value (percentage or fixed amount)');
            $table->decimal('minimum_order', 10, 2)->default(0)->comment('Minimum order amount to use coupon');
            $table->integer('usage_limit')->nullable()->comment('Maximum number of times coupon can be used');
            $table->integer('used_count')->default(0)->comment('Number of times coupon has been used');
            $table->date('starts_at')->comment('Coupon start date');
            $table->date('expires_at')->comment('Coupon expiration date');
            $table->boolean('is_active')->default(true)->comment('Whether the coupon is active');
            $table->timestamps();

            // Indexes for performance
            $table->index('code');
            $table->index('affiliate_id');
            $table->index('is_active');
            $table->index('expires_at');
            $table->index(['is_active', 'expires_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affiliate_coupons');
    }
};