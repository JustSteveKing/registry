<x-layout.app>
    <flux:main container>
        <flux:heading size="xl" level="1">Good afternoon, {{ $user->handle }}</flux:heading>
        <flux:text class="mt-2 mb-6 text-base">Here's what's new today</flux:text>
        <flux:separator variant="subtle"/>

        <ul>
            @foreach($user->basics as $basic)
                <li>
                    <flux:card class="space-y-6">
                        <div>
                            <flux:heading size="lg">{{ $basic->label }}</flux:heading>
                            <flux:text class="mt-2">{{ $basic->url }}</flux:text>
                        </div>
                    </flux:card>
                </li>
            @endforeach
        </ul>

        <flux:separator variant="subtle"/>

        <div class="prose dark:prose-invert">
            {!! str($resume->toMarkdown())->markdown() !!}
        </div>
    </flux:main>
</x-layout.app>
