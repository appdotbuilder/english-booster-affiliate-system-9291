<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\AffiliateCoupon
 *
 * @property int $id
 * @property int $affiliate_id
 * @property string $code
 * @property string $name
 * @property string $discount_type
 * @property float $discount_value
 * @property float $minimum_order
 * @property int|null $usage_limit
 * @property int $used_count
 * @property \Illuminate\Support\Carbon $starts_at
 * @property \Illuminate\Support\Carbon $expires_at
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @property-read \App\Models\Affiliate $affiliate
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateCoupon newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateCoupon newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateCoupon query()
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateCoupon whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateCoupon whereAffiliateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateCoupon whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateCoupon whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateCoupon whereDiscountType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateCoupon whereDiscountValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateCoupon whereMinimumOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateCoupon whereUsageLimit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateCoupon whereUsedCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateCoupon whereStartsAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateCoupon whereExpiresAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateCoupon whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateCoupon whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateCoupon whereUpdatedAt($value)

 * 
 * @mixin \Eloquent
 */
class AffiliateCoupon extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'affiliate_id',
        'code',
        'name',
        'discount_type',
        'discount_value',
        'minimum_order',
        'usage_limit',
        'used_count',
        'starts_at',
        'expires_at',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'discount_value' => 'decimal:2',
        'minimum_order' => 'decimal:2',
        'starts_at' => 'date',
        'expires_at' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Get the affiliate that owns the coupon.
     */
    public function affiliate(): BelongsTo
    {
        return $this->belongsTo(Affiliate::class);
    }
}