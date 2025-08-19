<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\Enums\Identity\Provider;
use App\Models\User;
use Illuminate\Database\DatabaseManager;
use Laravel\Socialite\Contracts\User as UserContract;
use Laravel\Socialite\Two\User as SocialiteUser;
use Throwable;

final readonly class CreateOrUpdateGithubUser
{
    public function __construct(
        private DatabaseManager $database,
    ) {}

    /**
     * @param SocialiteUser|UserContract $user
     * @return User
     * @throws Throwable
     */
    public function handle(SocialiteUser|UserContract $user): User
    {
        return $this->database->transaction(
            callback: fn() => User::query()->updateOrCreate(
                attributes: [
                    'provider_id' => $user->getId(),
                    'provider' => Provider::GitHub,
                ],
                values: [
                    'name' => $user->name,
                    'email' => $user->email,
                    'handle' => $user->nickname,
                    'avatar' => $user->avatar,
                    'access_token' => $user->token,
                ],
            ),
            attempts: 3,
        );
    }
}
