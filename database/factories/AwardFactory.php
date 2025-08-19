<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Award;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Award> */
final class AwardFactory extends Factory
{
    /** @var class-string<Award> */
    protected $model = Award::class;

    /** @return array<string,mixed> */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(),
            'awarder' => $this->faker->company(),
            'summary' => $this->faker->optional()->paragraph(),
            'user_id' => User::factory(),
            'awarded_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
