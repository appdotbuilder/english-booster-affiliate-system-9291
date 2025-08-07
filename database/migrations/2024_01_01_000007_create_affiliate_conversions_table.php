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
        Schema::create('affiliate_conversions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('affiliate_id')->constrained('affiliates')->onDelete('cascade');
            $table->foreignId('program_id')->constrained('affiliate_programs')->onDelete('cascade');
            $table->foreignId('click_id')->nullable()->constrained('affiliate_clicks')->onDelete('set null');
            $table->string('conversion_code')->unique()->comment('Unique conversion identifier');
            $table->string('customer_name')->comment('Customer name');
            $table->string('customer_email')->comment('Customer email');
            $table->string('customer_phone')->nullable()->comment('Customer phone');
            $table->decimal('order_value', 10, 2)->comment('Total order value');
            $table->decimal('commission_rate', 5, 2)->comment('Commission rate applied');
            $table->decimal('commission_amount', 10, 2)->comment('Commission amount earned');
            $table->enum('attribution_model', ['first_click', 'last_click'])->default('last_click')->comment('Attribution model used');
            $table->enum('status', ['pending', 'approved', 'rejected', 'paid'])->default('pending')->comment('Conversion status');
            $table->string('coupon_code')->nullable()->comment('Coupon code used if any');
            $table->text('order_details')->nullable()->comment('JSON order details');
            $table->string('payment_method')->nullable()->comment('Payment method used');
            $table->boolean('is_self_referral')->default(false)->comment('Flag for potential self-referral');
            $table->text('admin_notes')->nullable()->comment('Admin review notes');
            $table->timestamp('converted_at')->useCurrent()->comment('When the conversion occurred');
            $table->timestamp('approved_at')->nullable()->comment('When the conversion was approved');
            $table->timestamps();

            // Indexes for performance
            $table->index('affiliate_id');
            $table->index('conversion_code');
            $table->index('status');
            $table->index('converted_at');
            $table->index('customer_email');
            $table->index(['affiliate_id', 'status']);
            $table->index(['status', 'converted_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affiliate_conversions');
    }
};