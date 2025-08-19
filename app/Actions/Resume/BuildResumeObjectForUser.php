<?php

declare(strict_types=1);

namespace App\Actions\Resume;

use App\Models\User;
use JustSteveKing\Resume\Builders\ResumeBuilder;
use JustSteveKing\Resume\DataObjects\Basics;
use JustSteveKing\Resume\DataObjects\Education;
use JustSteveKing\Resume\DataObjects\Location;
use JustSteveKing\Resume\DataObjects\Profile;
use JustSteveKing\Resume\DataObjects\Resume;
use JustSteveKing\Resume\DataObjects\Volunteer;
use JustSteveKing\Resume\DataObjects\Work;
use JustSteveKing\Resume\Enums\Network;

final class BuildResumeObjectForUser
{
    public function handle(User $user): Resume
    {
        $user->loadMissing(['basics', 'works', 'volunteers', 'educations']);

        $resume = new ResumeBuilder()->basics(
            basics: new Basics(
                name: $user->basics->first()->name,
                label: $user->basics->first()->label,
                email: $user->basics->first()->email,
                url: $user->basics->first()->url,
                summary: $user->basics->first()->summary,
                location: $user->basics->first()->location ? new Location(
                    address: $user->basics->first()->location['address'],
                    postalCode: $user->basics->first()->location['postalCode'],
                    city: $user->basics->first()->location['city'],
                    countryCode: $user->basics->first()->location['countryCode'],
                    region: $user->basics->first()->location['region'],
                ) : null,
                profiles: $user->basics->first()->profiles->map(
                    callback: fn(array $profile) => new Profile(
                        network: Network::GitHub,
                        username: $profile['username'],
                        url: $profile['url'],
                    ),
                )->toArray(),
            ),
        );

        foreach ($user->works as $work) {
            $resume->addWork(
                work: new Work(
                    name: $work->name,
                    position: $work->position,
                    startDate: $work->starts_at->toDateString(),
                    endDate: $work->ends_at?->toDateString(),
                    summary: $work->summary,
                    highlights: $work->highlights->toArray(),
                ),
            );
        }

        foreach ($user->volunteers as $volunteer) {
            $resume->addVolunteer(
                volunteer: new Volunteer(
                    organization: $volunteer->organisation,
                    position: $volunteer->position,
                    url: $volunteer->url,
                    startDate: $volunteer->starts_at->toDateString(),
                    endDate: $volunteer->ends_at?->toDateString(),
                    summary: $volunteer->summary,
                    highlights: $volunteer->highlights->toArray(),
                ),
            );
        }

        foreach ($user->educations as $education) {
            $resume->addEducation(
                education: new Education(
                    institution: $education->institution,
                    area: $education->area,
                    studyType: $education->study_type,
                    startDate: $education->starts_at->toDateString(),
                    endDate: $education->ends_at?->toDateString(),
                    courses: $education->courses->toArray(),
                ),
            );
        }

        return $resume->build();
    }
}
