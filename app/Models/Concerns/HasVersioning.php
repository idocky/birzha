<?php

namespace App\Models\Concerns;

use App\Models\CompanyVersion;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

/**
 * @method MorphOne(string $class)
 * @method morphMany(string $class)
 * @method toArray()
 * @method static saving(\Closure $param)
 */
trait HasVersioning
{
    public function saveVersion(array $data): int
    {
        $lastVersion = $this->latestVersion();

        $this->versions()->create([
            'version' => $lastVersion + 1,
            'data' => $data,
        ]);

        return $lastVersion + 1;
    }

    public function versions(): MorphMany
    {
        return $this->morphMany(CompanyVersion::class, 'versionable')->orderByDesc('version');
    }

    public function latestVersion(): int
    {
        return $this->versions()->max('version') ?? 0;
    }
}
