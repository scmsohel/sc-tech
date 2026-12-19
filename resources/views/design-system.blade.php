<x-layouts.app :title="__('Design system')">
    <div class="mx-auto max-w-7xl space-y-16 px-4 py-12 sm:px-6 lg:px-8">
        <div>
            <h1 class="text-4xl font-extrabold tracking-tight">Design system</h1>
            <p class="mt-2 text-muted">Local preview only. Hidden in production. Try the dark mode button and resize the window (375px, 768px, 1280px).</p>
        </div>

        <section class="space-y-6">
            <x-section-heading title="Colours" subtitle="Tokens from docs/DESIGN.md" />
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-4 lg:grid-cols-7">
                @foreach (['page' => 'bg-page', 'surface' => 'bg-surface', 'ink' => 'bg-ink', 'muted' => 'bg-muted', 'brand' => 'bg-brand', 'accent' => 'bg-accent', 'success' => 'bg-success'] as $name => $class)
                    <div>
                        <div class="h-16 rounded-xl border border-line {{ $class }}"></div>
                        <p class="mt-2 text-sm font-semibold">{{ $name }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="space-y-6">
            <x-section-heading title="Buttons" />
            <div class="flex flex-wrap items-center gap-3">
                <x-button>Primary</x-button>
                <x-button variant="secondary">Secondary</x-button>
                <x-button variant="ghost">Ghost</x-button>
                <x-button size="sm">Small</x-button>
                <x-button size="lg">Large</x-button>
            </div>
        </section>

        <section class="space-y-6">
            <x-section-heading title="Badges" />
            <div class="flex flex-wrap gap-3">
                <x-badge>Brand</x-badge>
                <x-badge variant="success">Active</x-badge>
                <x-badge variant="muted">Draft</x-badge>
            </div>
        </section>

        <section class="space-y-6">
            <x-section-heading title="Cards" subtitle="Hover to see the lift">
                <x-slot:action>
                    <x-button href="#" size="sm" variant="secondary">View all</x-button>
                </x-slot:action>
            </x-section-heading>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (['RedRose WiFi', 'Amar Hisab', 'Telegram Bot Suite', 'More Projects'] as $name)
                    <x-card>
                        <x-badge variant="success">Placeholder</x-badge>
                        <h3 class="mt-4 text-lg font-extrabold">{{ $name }}</h3>
                        <p class="mt-1 text-sm text-muted">Short description goes here.</p>
                    </x-card>
                @endforeach
            </div>
        </section>
    </div>
</x-layouts.app>
