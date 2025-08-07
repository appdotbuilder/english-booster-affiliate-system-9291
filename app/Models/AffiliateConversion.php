<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\AffiliateConversion
 *
 * @property int $id
 * @property int $affiliate_id
 * @property int $program_id
 * @property int|null $click_id
 * @property string $conversion_code
 * @property string $customer_name
 * @property string $customer_email
 * @property string|null $customer_phone
 * @property float $order_value
 * @property float $commission_rate
 * @property float $commission_amount
 * @property string $attribution_model
 * @property string $status
 * @property string|null $coupon_code
 * @property string|null $order_details
 * @property string|null $payment_method
 * @property bool $is_self_referral
 * @property string|null $admin_notes
 * @property \Illuminate\Support\Carbon $converted_at
 * @property \Illuminate\Support\Carbon|null $approved_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @property-read \App\Models\Affiliate $affiliate
 * @property-read \App\Models\AffiliateProgram $program
 * @property-read \App\Models\AffiliateClick|null $click
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateConversion newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateConversion newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateConversion query()
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateConversion whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateConversion whereAffiliateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateConversion whereProgramId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateConversion whereClickId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateConversion whereConversionCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateConversion whereCustomerName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateConversion whereCustomerEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateConversion whereCustomerPhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateConversion whereOrderValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateConversion whereCommissionRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateConversion whereCommissionAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateConversion whereAttributionModel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateConversion whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateConversion whereCouponCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateConversion whereOrderDetails($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateConversion wherePaymentMethod($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateConversion whereIsSelfReferral($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateConversion whereAdminNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateConversion whereConvertedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateConversion whereApprovedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateConversion whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateConversion whereUpdatedAt($value)

 * 
 * @mixin \Eloquent
 */
class AffiliateConversion extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'affiliate_id',
        'program_id',
        'click_id',
        'conversion_code',
        'customer_name',
        'customer_email',
        'customer_phone',
        'order_value',
        'commission_rate',
        'commission_amount',
        'attribution_model',
        'status',
        'coupon_code',
        'order_details',
        'payment_method',
        'is_self_referral',
        'admin_notes',
        'converted_at',
        'approved_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'order_value' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'is_self_referral' => 'boolean',
        'converted_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    /**
     * Get the affiliate that owns the conversion.
     */
    public function affiliate(): BelongsTo
    {
        return $this->belongsTo(Affiliate::class);
    }

    /**
     * Get the program associated with the conversion.
     */
    public function program(): BelongsTo
    {
        return $this->belongsTo(AffiliateProgram::class, 'program_id');
    }

    /**
     * Get the click associated with the conversion.
     */
    public function click(): BelongsTo
    {
        return $this->belongsTo(AffiliateClick::class, 'click_id');
    }
}