<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\MarketingMaterial
 *
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property string $type
 * @property string|null $file_path
 * @property string|null $content
 * @property string|null $dimensions
 * @property array|null $tags
 * @property bool $is_featured
 * @property bool $is_active
 * @property int $download_count
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|MarketingMaterial newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MarketingMaterial newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MarketingMaterial query()
 * @method static \Illuminate\Database\Eloquent\Builder|MarketingMaterial whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MarketingMaterial whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MarketingMaterial whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MarketingMaterial whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MarketingMaterial whereFilePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MarketingMaterial whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MarketingMaterial whereDimensions($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MarketingMaterial whereTags($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MarketingMaterial whereIsFeatured($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MarketingMaterial whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MarketingMaterial whereDownloadCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MarketingMaterial whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MarketingMaterial whereUpdatedAt($value)
 * @method static \Database\Factories\MarketingMaterialFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class MarketingMaterial extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'description',
        'type',
        'file_path',
        'content',
        'dimensions',
        'tags',
        'is_featured',
        'is_active',
        'download_count',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'tags' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];
}