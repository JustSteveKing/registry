<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\EducationFactory;
use Illuminate\Database\Eloquent\Casts\AsCollection;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use JustSteveKing\Resume\Enums\EducationLevel;

/**
 * @property string $id
 * @property string $institution
 * @property string|null $url
 * @property string|null $area
 * @property EducationLevel|null $study_type
 * @property string|null $score
 * @property Collection $courses
 * @property string $user_id
 * @property CarbonInterface $starts_at
 * @property CarbonInterface|null $ends_at
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 * @property-read User $user
 */
final class Education extends Model
{
    /** @use HasFactory<EducationFactory> */
    use HasFactory;
    use HasUlids;

    /** @var list<string> */
    protected $fillable = [
        'institution',
        'url',
        'area',
        'study_type',
        'score',
        'courses',
        'user_id',
        'starts_at',
        'ends_at',
    ];

    /** @var array<string,string|class-string> */
    protected $casts = [
        'courses' => AsCollection::class,
        'study_type' => EducationLevel::class,
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            related: User::class,
            foreignKey: 'user_id',
        );
    }
}
