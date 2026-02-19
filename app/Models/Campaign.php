<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * App\Campaign
 *
 * @property int         $id
 * @property int|null    $binom_id
 * @property string      $name
 * @property string|null $description
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int|null    $rotation_id
 * @property string|null $keyword
 * @property string|null $click_key
 * @property string|null $domain
 * @property int|null    $status
 * @property int|null    $red_type
 * @property int|null    $red_domain
 * @property int|null    $group_id
 * @property int|null    $sources_id
 * @property int|null    $start_camp
 * @property string|null $url
 * @property string|null $base_url
 * @property string|null $currency
 * @property string|null $offer_nums
 * @property string|null $domain_name
 * @method static \Illuminate\Database\Eloquent\Builder|Campaign newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Campaign newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Campaign query()
 * @method static \Illuminate\Database\Eloquent\Builder|Campaign whereBaseUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campaign whereBinomId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campaign whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campaign whereCurrency($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campaign whereDomainName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campaign whereGroupId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campaign whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campaign whereKeyword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campaign whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campaign whereOfferNums($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campaign whereRedDomain($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campaign whereRedType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campaign whereRotationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campaign whereSourcesId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campaign whereStartCamp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campaign whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campaign whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campaign whereUrl($value)
 * @mixin \Eloquent
 */
class Campaign extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'offer_nums' => 'json'
    ];

    protected $fillable = [
        'binom_id',
        'keyword',
        'name',
        'group_id',
        'status',
        'start_camp',
        'rotation_id',
        'domain_name',
        'red_domain',
        'sources_id',
        'currency',
        'offer_nums',
    ];
}
