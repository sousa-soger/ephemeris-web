<x-layouts.app title="Settings">
    @php
        $tabs = [
            ['label' => 'Appearance', 'icon' => 'sun', 'active' => true],
            ['label' => 'Organization', 'icon' => 'building', 'active' => false],
            ['label' => 'Member Roles', 'icon' => 'users', 'active' => false],
            ['label' => 'Instruments', 'icon' => 'package', 'active' => false],
            ['label' => 'Templates', 'icon' => 'clipboard-check', 'active' => false],
        ];
    @endphp

    <div class="space-y-6 p-6">
        <section>
            <h1 class="mb-2 text-3xl font-medium">Settings</h1>
            <p class="text-muted-foreground">Manage system preferences and configuration</p>
        </section>

        <nav class="flex gap-2 border-b border-border">
            @foreach ($tabs as $tab)
                <button type="button" @class([
                    'flex items-center gap-2 border-b-2 px-4 py-3 transition-colors',
                    'border-primary text-foreground' => $tab['active'],
                    'border-transparent text-muted-foreground hover:text-foreground' => ! $tab['active'],
                ])>
                    <x-ui.icon :name="$tab['icon']" class="size-[18px]" />
                    {{ $tab['label'] }}
                </button>
            @endforeach
        </nav>

        <section class="rounded-xl border border-border bg-card p-8">
            <div class="max-w-2xl space-y-6">
                <div>
                    <h2 class="mb-4 text-xl font-medium">Appearance</h2>
                    <p class="mb-6 text-sm text-muted-foreground">Customize the visual appearance of the application</p>
                </div>

                <div class="space-y-3">
                    <label class="text-sm font-medium">Theme</label>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="cursor-pointer overflow-hidden rounded-xl border-2 border-border transition-colors hover:border-primary">
                            <div class="space-y-2 bg-white p-4">
                                <div class="mb-2 flex items-center gap-2"><x-ui.icon name="sun" class="size-4 text-black" /><span class="text-sm font-medium text-black">Light Mode</span></div>
                                <div class="space-y-1.5"><div class="h-3 w-3/4 rounded bg-gray-200"></div><div class="h-3 w-1/2 rounded bg-gray-200"></div><div class="h-3 w-5/6 rounded bg-gray-200"></div></div>
                            </div>
                        </div>

                        <div class="cursor-pointer overflow-hidden rounded-xl border-2 border-primary">
                            <div class="space-y-2 bg-[#1a1a1a] p-4">
                                <div class="mb-2 flex items-center gap-2"><x-ui.icon name="moon" class="size-4 text-white" /><span class="text-sm font-medium text-white">Dark Mode</span></div>
                                <div class="space-y-1.5"><div class="h-3 w-3/4 rounded bg-gray-700"></div><div class="h-3 w-1/2 rounded bg-gray-700"></div><div class="h-3 w-5/6 rounded bg-gray-700"></div></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-3">
                    <label class="text-sm font-medium">Sidebar</label>
                    <div class="flex items-center justify-between rounded-lg bg-accent p-4">
                        <div><div class="text-sm font-medium">Collapse sidebar by default</div><div class="mt-1 text-xs text-muted-foreground">Show sidebar in compact mode on startup</div></div>
                        <span class="relative inline-flex h-6 w-11 rounded-full bg-muted"><span class="absolute left-0.5 top-0.5 size-5 rounded-full border border-gray-300 bg-white"></span></span>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex justify-end border-t border-border pt-6">
                <button class="flex items-center gap-2 rounded-xl bg-primary px-6 py-2.5 text-primary-foreground transition-opacity hover:opacity-90"><x-ui.icon name="save" class="size-[18px]" />Save Changes</button>
            </div>
        </section>
    </div>
</x-layouts.app>
