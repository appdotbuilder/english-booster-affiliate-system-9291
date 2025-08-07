<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\AffiliateLink
 *
 * @property int $id
 * @property int $affiliate_id
 * @property int|null $program_id
 * @property string $link_code
 * @property string $original_url
 * @property string $tracking_url
 * @property string|null $utm_source
 * @property string|null $utm_medium
 * @property string|null $utm_campaign
 * @property string|null $qr_code_path
 * @property int $click_count
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @property-read \App\Models\Affiliate $affiliate
 * @property-read \App\Models\AffiliateProgram|null $program
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AffiliateClick> $clicks
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateLink newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateLink newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateLink query()
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateLink whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateLink whereAffiliateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateLink whereProgramId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateLink whereLinkCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateLink whereOriginalUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateLink whereTrackingUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateLink whereUtmSource($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateLink whereUtmMedium($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateLink whereUtmCampaign($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateLink whereQrCodePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateLink whereClickCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateLink whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateLink whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateLink whereUpdatedAt($value)

 * 
 * @mixin \Eloquent
 */
class AffiliateLink extends Model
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
        'link_code',
        'original_url',
        'tracking_url',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'qr_code_path',
        'click_count',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the affiliate that owns the link.
     */
    public function affiliate(): BelongsTo
    {
        return $this->belongsTo(Affiliate::class);
    }

    /**
     * Get the program associated with the link.
     */
    public function program(): BelongsTo
    {
        return $this->belongsTo(AffiliateProgram::class, 'program_id');
    }

    /**
     * Get the clicks for this link.
     */
    public function clicks(): HasMany
    {
        return $this->hasMany(AffiliateClick::class, 'link_id');
    }
}