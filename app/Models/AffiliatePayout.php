<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\AffiliatePayout
 *
 * @property int $id
 * @property int $affiliate_id
 * @property string $payout_code
 * @property float $amount
 * @property string $method
 * @property string $status
 * @property array|null $payment_details
 * @property string|null $transaction_id
 * @property string|null $notes
 * @property string|null $failure_reason
 * @property \Illuminate\Support\Carbon $requested_at
 * @property \Illuminate\Support\Carbon|null $processed_at
 * @property \Illuminate\Support\Carbon|null $completed_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @property-read \App\Models\Affiliate $affiliate
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliatePayout newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliatePayout newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliatePayout query()
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliatePayout whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliatePayout whereAffiliateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliatePayout wherePayoutCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliatePayout whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliatePayout whereMethod($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliatePayout whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliatePayout wherePaymentDetails($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliatePayout whereTransactionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliatePayout whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliatePayout whereFailureReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliatePayout whereRequestedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliatePayout whereProcessedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliatePayout whereCompletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliatePayout whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliatePayout whereUpdatedAt($value)

 * 
 * @mixin \Eloquent
 */
class AffiliatePayout extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'affiliate_id',
        'payout_code',
        'amount',
        'method',
        'status',
        'payment_details',
        'transaction_id',
        'notes',
        'failure_reason',
        'requested_at',
        'processed_at',
        'completed_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'amount' => 'decimal:2',
        'payment_details' => 'array',
        'requested_at' => 'datetime',
        'processed_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * Get the affiliate that owns the payout.
     */
    public function affiliate(): BelongsTo
    {
        return $this->belongsTo(Affiliate::class);
    }
}