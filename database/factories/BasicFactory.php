<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Basic;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Basic> */
final class BasicFactory extends Factory
{
    /** @var class-string<Basic> */
    protected $model = Basic::class;

    /** @return array<string,mixed> */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'label' => $this->faker->jobTitle(),
            'image' => $this->faker->imageUrl(640, 480, 'people', true),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->optional()->phoneNumber(),
            'url' => $this->faker->optional()->url(),
            'summary' => $this->faker->optional()->realText(),
            'location' => [
                "address" => $this->faker->address(),
                "postalCode" => $this->faker->postcode(),
                "city" => $this->faker->city(),
                "countryCode" => $this->faker->countryCode(),
                "region" => $this->faker->state(),
            ],
            'profiles' => [
                [
                    "network" => "Twitter",
                    "username" => $username = $this->faker->userName(),
                    "url" =>  "https://twitter.com/{$username}",
                ],
            ],
            'user_id' => User::factory(),
        ];
    }
}
