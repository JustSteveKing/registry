<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\User;
use App\Models\Work;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Work> */
final class WorkFactory extends Factory
{
    /** @var class-string<Work> */
    protected $model = Work::class;

    /** @return array<string,mixed> */
    public function definition(): array
    {
        return [
            'name' => $this->faker->company(),
            'position' => $this->faker->jobTitle(),
            'summary' => $this->faker->optional()->realText(),
            'highlights' => $this->faker->paragraphs(),
            'user_id' => User::factory(),
            'starts_at' => $start = $this->faker->dateTime(),
            'ends_at' => $this->faker->optional()->dateTimeBetween(
                startDate: $start,
                endDate: 'now',
            ),
        ];
    }
}
