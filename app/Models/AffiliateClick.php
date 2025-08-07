<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\AffiliateClick
 *
 * @property int $id
 * @property int $affiliate_id
 * @property int|null $link_id
 * @property int|null $program_id
 * @property string $ip_address
 * @property string|null $user_agent
 * @property string|null $referrer
 * @property string|null $utm_source
 * @property string|null $utm_medium
 * @property string|null $utm_campaign
 * @property string|null $device_type
 * @property string|null $browser
 * @property string|null $os
 * @property string|null $country
 * @property string|null $city
 * @property bool $is_unique
 * @property \Illuminate\Support\Carbon $clicked_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @property-read \App\Models\Affiliate $affiliate
 * @property-read \App\Models\AffiliateLink|null $link
 * @property-read \App\Models\AffiliateProgram|null $program
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateClick newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateClick newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateClick query()
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateClick whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateClick whereAffiliateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateClick whereLinkId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateClick whereProgramId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateClick whereIpAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateClick whereUserAgent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateClick whereReferrer($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateClick whereUtmSource($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateClick whereUtmMedium($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateClick whereUtmCampaign($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateClick whereDeviceType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateClick whereBrowser($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateClick whereOs($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateClick whereCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateClick whereCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateClick whereIsUnique($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateClick whereClickedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateClick whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateClick whereUpdatedAt($value)

 * 
 * @mixin \Eloquent
 */
class AffiliateClick extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'affiliate_id',
        'link_id',
        'program_id',
        'ip_address',
        'user_agent',
        'referrer',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'device_type',
        'browser',
        'os',
        'country',
        'city',
        'is_unique',
        'clicked_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_unique' => 'boolean',
        'clicked_at' => 'datetime',
    ];

    /**
     * Get the affiliate that owns the click.
     */
    public function affiliate(): BelongsTo
    {
        return $this->belongsTo(Affiliate::class);
    }

    /**
     * Get the link associated with the click.
     */
    public function link(): BelongsTo
    {
        return $this->belongsTo(AffiliateLink::class, 'link_id');
    }

    /**
     * Get the program associated with the click.
     */
    public function program(): BelongsTo
    {
        return $this->belongsTo(AffiliateProgram::class, 'program_id');
    }
}