<?php

declare(strict_types=1);

namespace App\View\Composers;

use App\Actions\Resume\BuildResumeObjectForUser;
use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\View\View;

final readonly class UserComposer
{
    public function __construct(
        #[CurrentUser]
        private User $user,
        private BuildResumeObjectForUser $action,
    ) {}

    public function compose(View $view): void
    {
        $view->with(
            key: 'resume',
            value: $this->action->handle(
                user: $this->user,
            ),
        );
        $view->with('user', $this->user);
    }
}
