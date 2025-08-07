<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\Affiliate
 *
 * @property int $id
 * @property string $affiliate_code
 * @property string $name
 * @property string $email
 * @property string|null $phone
 * @property string|null $whatsapp
 * @property string|null $instagram
 * @property string|null $city
 * @property string|null $address
 * @property string $status
 * @property string $approval_type
 * @property string $performance_tier
 * @property float $total_earnings
 * @property float $pending_earnings
 * @property float $paid_earnings
 * @property int $total_clicks
 * @property int $total_conversions
 * @property float $conversion_rate
 * @property string|null $bank_name
 * @property string|null $bank_account_number
 * @property string|null $bank_account_name
 * @property string|null $ewallet_type
 * @property string|null $ewallet_number
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $approved_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AffiliateLink> $links
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AffiliateClick> $clicks
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AffiliateConversion> $conversions
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AffiliateCoupon> $coupons
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AffiliatePayout> $payouts
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate query()
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate whereAffiliateCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate whereWhatsapp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate whereInstagram($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate whereCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate whereApprovalType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate wherePerformanceTier($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate whereTotalEarnings($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate wherePendingEarnings($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate wherePaidEarnings($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate whereTotalClicks($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate whereTotalConversions($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate whereConversionRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate whereBankName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate whereBankAccountNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate whereBankAccountName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate whereEwalletType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate whereEwalletNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate whereApprovedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Affiliate approved()
 * @method static \Database\Factories\AffiliateFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class Affiliate extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'affiliate_code',
        'name',
        'email',
        'phone',
        'whatsapp',
        'instagram',
        'city',
        'address',
        'status',
        'approval_type',
        'performance_tier',
        'total_earnings',
        'pending_earnings',
        'paid_earnings',
        'total_clicks',
        'total_conversions',
        'conversion_rate',
        'bank_name',
        'bank_account_number',
        'bank_account_name',
        'ewallet_type',
        'ewallet_number',
        'notes',
        'approved_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'total_earnings' => 'decimal:2',
        'pending_earnings' => 'decimal:2',
        'paid_earnings' => 'decimal:2',
        'conversion_rate' => 'decimal:2',
        'approved_at' => 'datetime',
    ];

    /**
     * Get the affiliate links.
     */
    public function links(): HasMany
    {
        return $this->hasMany(AffiliateLink::class);
    }

    /**
     * Get the affiliate clicks.
     */
    public function clicks(): HasMany
    {
        return $this->hasMany(AffiliateClick::class);
    }

    /**
     * Get the affiliate conversions.
     */
    public function conversions(): HasMany
    {
        return $this->hasMany(AffiliateConversion::class);
    }

    /**
     * Get the affiliate coupons.
     */
    public function coupons(): HasMany
    {
        return $this->hasMany(AffiliateCoupon::class);
    }

    /**
     * Get the affiliate payouts.
     */
    public function payouts(): HasMany
    {
        return $this->hasMany(AffiliatePayout::class);
    }

    /**
     * Scope a query to only include approved affiliates.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }
}