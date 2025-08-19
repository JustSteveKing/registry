<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\Identity\Provider;
use App\Enums\Identity\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<User> */
final class UserFactory extends Factory
{
    /** @var class-string<User> */
    protected $model = User::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'handle' => $this->faker->unique()->userName(),
            'avatar' => $this->faker->imageUrl(640, 480, 'people', true),
            'provider' => Provider::GitHub,
            'role' => $this->faker->randomElement(array: Role::cases()),
            'provider_id' => $this->faker->unique()->uuid(),
            'access_token' => $this->faker->optional()->sha256(),
            'remember_token' => Str::random(10),
        ];
    }
}
