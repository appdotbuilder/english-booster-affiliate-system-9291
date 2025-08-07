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
        Schema::create('affiliates', function (Blueprint $table) {
            $table->id();
            $table->string('affiliate_code')->unique()->comment('Unique affiliate identifier');
            $table->string('name')->comment('Affiliate full name');
            $table->string('email')->unique()->comment('Affiliate email address');
            $table->string('phone')->nullable()->comment('Affiliate phone number');
            $table->string('whatsapp')->nullable()->comment('WhatsApp number');
            $table->string('instagram')->nullable()->comment('Instagram handle');
            $table->string('city')->nullable()->comment('Affiliate city location');
            $table->text('address')->nullable()->comment('Affiliate address');
            $table->enum('status', ['pending', 'approved', 'rejected', 'suspended'])->default('pending')->comment('Affiliate status');
            $table->enum('approval_type', ['manual', 'automatic'])->default('manual')->comment('Approval method');
            $table->string('performance_tier')->default('bronze')->comment('Performance tier: bronze, silver, gold, platinum');
            $table->decimal('total_earnings', 12, 2)->default(0)->comment('Total earnings accumulated');
            $table->decimal('pending_earnings', 12, 2)->default(0)->comment('Pending earnings not yet paid');
            $table->decimal('paid_earnings', 12, 2)->default(0)->comment('Total paid earnings');
            $table->integer('total_clicks')->default(0)->comment('Total tracked clicks');
            $table->integer('total_conversions')->default(0)->comment('Total successful conversions');
            $table->decimal('conversion_rate', 5, 2)->default(0)->comment('Conversion rate percentage');
            $table->string('bank_name')->nullable()->comment('Bank name for payouts');
            $table->string('bank_account_number')->nullable()->comment('Bank account number');
            $table->string('bank_account_name')->nullable()->comment('Bank account holder name');
            $table->string('ewallet_type')->nullable()->comment('E-wallet type (gopay, ovo, dana, etc.)');
            $table->string('ewallet_number')->nullable()->comment('E-wallet phone number');
            $table->text('notes')->nullable()->comment('Admin notes about the affiliate');
            $table->timestamp('approved_at')->nullable()->comment('When the affiliate was approved');
            $table->timestamps();

            // Indexes for performance
            $table->index('affiliate_code');
            $table->index('email');
            $table->index('status');
            $table->index('performance_tier');
            $table->index('city');
            $table->index(['status', 'performance_tier']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affiliates');
    }
};