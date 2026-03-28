<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyVersion newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyVersion newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyVersion query()
 *
 * @property int $id
 * @property string $versionable_type
 * @property int $versionable_id
 * @property int $version
 * @property array<array-key, mixed> $data
 * @property Carbon $created_at
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyVersion whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyVersion whereData($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyVersion whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyVersion whereVersion($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyVersion whereVersionableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyVersion whereVersionableType($value)
 *
 * @mixin \Eloquent
 */
class CompanyVersion extends Model
{
    use HasFactory;

    protected $table = 'company_versions';

    const UPDATED_AT = null;

    protected $fillable = [
        'versionable_type',
        'versionable_id',
        'version',
        'data',
    ];

    protected $casts = [
        'data' => 'array',
    ];
}
