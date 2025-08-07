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
        Schema::create('affiliate_payouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('affiliate_id')->constrained('affiliates')->onDelete('cascade');
            $table->string('payout_code')->unique()->comment('Unique payout identifier');
            $table->decimal('amount', 10, 2)->comment('Payout amount');
            $table->enum('method', ['bank_transfer', 'gopay', 'ovo', 'dana', 'shopeepay', 'manual'])->comment('Payout method');
            $table->enum('status', ['pending', 'processing', 'completed', 'failed', 'cancelled'])->default('pending')->comment('Payout status');
            $table->json('payment_details')->nullable()->comment('Payment method details');
            $table->string('transaction_id')->nullable()->comment('External transaction ID');
            $table->text('notes')->nullable()->comment('Payout notes');
            $table->text('failure_reason')->nullable()->comment('Reason for failed payout');
            $table->timestamp('requested_at')->useCurrent()->comment('When payout was requested');
            $table->timestamp('processed_at')->nullable()->comment('When payout was processed');
            $table->timestamp('completed_at')->nullable()->comment('When payout was completed');
            $table->timestamps();

            // Indexes for performance
            $table->index('affiliate_id');
            $table->index('payout_code');
            $table->index('status');
            $table->index('requested_at');
            $table->index(['affiliate_id', 'status']);
            $table->index(['status', 'requested_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affiliate_payouts');
    }
};