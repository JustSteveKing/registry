<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\CreateOrUpdateGithubUser;
use Illuminate\Auth\AuthManager;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Throwable;

final readonly class GitHubController
{
    public function __construct(
        private AuthManager $auth,
    ) {}

    /**
     * @return RedirectResponse
     */
    public function handleRedirect(): RedirectResponse
    {
        return Socialite::driver('github')->redirect();
    }

    /**
     * @param Request $request
     * @param CreateOrUpdateGithubUser $action
     * @return RedirectResponse
     * @throws Throwable
     */
    public function handleCallback(Request $request, CreateOrUpdateGithubUser $action): RedirectResponse
    {
        $user = $action->handle(
            user: Socialite::driver('github')->user(),
        );

        $this->auth->login(
            user: $user,
        );

        return new RedirectResponse(
            url: route('pages:home'),
        );
    }
}
