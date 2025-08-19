<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\WorkFactory;
use Illuminate\Database\Eloquent\Casts\AsCollection;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;

/**
 * @property string $id
 * @property string $organisation
 * @property string $position
 * @property string|null $summary
 * @property Collection $highlights
 * @property string $user_id
 * @property CarbonInterface $starts_at
 * @property CarbonInterface|null $ends_at
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 * @property-read User $user
 */
final class Volunteer extends Model
{
    /** @use HasFactory<WorkFactory> */
    use HasFactory;
    use HasUlids;

    /** @var list<string> */
    protected $fillable = [
        'organisation',
        'position',
        'summary',
        'highlights',
        'user_id',
        'starts_at',
        'ends_at',
    ];

    /** @var array<string,string|class-string> */
    protected $casts = [
        'highlights' => AsCollection::class,
        'starts_at' => 'date',
        'ends_at' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            related: User::class,
            foreignKey: 'user_id',
        );
    }
}
