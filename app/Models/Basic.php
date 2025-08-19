<?php

declare(strict_types=1);

namespace App\Models;

use ArrayObject;
use Carbon\CarbonInterface;
use Database\Factories\BasicFactory;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Casts\AsCollection;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;

/**
 * @property string $id
 * @property string $name
 * @property string $label
 * @property string|null $image
 * @property string $email
 * @property string|null $phone
 * @property string|null $url
 * @property string|null $summary
 * @property ArrayObject|null $location
 * @property Collection|null $profiles
 * @property string $user_id
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 * @property-read User $user
 */
final class Basic extends Model
{
    /** @use HasFactory<BasicFactory> */
    use HasFactory;
    use HasUlids;

    /** @var list<string> */
    protected $fillable = [
        'name',
        'label',
        'image',
        'email',
        'phone',
        'url',
        'summary',
        'location',
        'profiles',
        'user_id',
    ];

    /** @var array<string,string|class-string> */
    protected $casts = [
        'location' => AsArrayObject::class,
        'profiles' => AsCollection::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            related: User::class,
            foreignKey: 'user_id',
        );
    }
}
