<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Identity\Provider;
use App\Enums\Identity\Role;
use Carbon\CarbonInterface;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property string $id
 * @property string $name
 * @property string $email
 * @property string $handle
 * @property string|null $avatar
 * @property Provider $provider
 * @property Role $role
 * @property string $provider_id
 * @property string|null $access_token
 * @property string|null $remember_token
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 * @property CarbonInterface|null $deleted_at
 * @property-read Collection<int,Basic> $basics
 * @property-read Collection<int,Work> $works
 * @property-read Collection<int,Volunteer> $volunteers
 * @property-read Collection<int,Education> $educations
 * @property-read Collection<int,Award> $awards
 */
final class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;
    use HasUlids;
    use Notifiable;

    /** @var list<string> */
    protected $fillable = [
        'name',
        'email',
        'handle',
        'avatar',
        'provider',
        'role',
        'provider_id',
        'access_token',
    ];

    /** @var list<string> */
    protected $hidden = [
        'access_token',
    ];

    /** @var array<string,string|class-string> */
    protected $casts = [
        'provider' => Provider::class,
        'role' => Role::class,
        'access_token' => 'encrypted',
    ];

    public function basics(): HasMany
    {
        return $this->hasMany(
            related: Basic::class,
            foreignKey: 'user_id',
        );
    }

    public function works(): HasMany
    {
        return $this->hasMany(
            related: Work::class,
            foreignKey: 'user_id',
        );
    }

    public function volunteers(): HasMany
    {
        return $this->hasMany(
            related: Volunteer::class,
            foreignKey: 'user_id',
        );
    }

    public function educations(): HasMany
    {
        return $this->hasMany(
            related: Education::class,
            foreignKey: 'user_id',
        );
    }

    public function awards(): HasMany
    {
        return $this->hasMany(
            related: Award::class,
            foreignKey: 'user_id',
        );
    }
}
