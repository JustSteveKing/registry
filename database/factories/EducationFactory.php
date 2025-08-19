<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Education;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use JustSteveKing\Resume\Enums\EducationLevel;

/** @extends Factory<Education> */
final class EducationFactory extends Factory
{
    /** @var class-string<Education> */
    protected $model = Education::class;

    /** @return array<string,mixed> */
    public function definition(): array
    {
        return [
            'institution' => $this->faker->company(),
            'url' => $this->faker->url(),
            'area' => $this->faker->word(),
            'study_type' => $this->faker->randomElement(array: EducationLevel::cases()),
            'score' => $this->faker->randomFloat(2, 0, ),
            'courses' => $this->faker->paragraphs(3),
            'user_id' => User::factory(),
            'starts_at' => $this->faker->dateTimeBetween('-5 years', '-1 year'),
            'ends_at' => $this->faker->optional()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
