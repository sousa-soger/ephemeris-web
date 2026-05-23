@php
    $navItems = [
        ['href' => '/dashboard', 'label' => 'Dashboard', 'icon' => 'layout-dashboard', 'soon' => true],
        ['href' => '/attendance', 'label' => 'Attendance', 'icon' => 'calendar-check'],
        ['href' => '/members', 'label' => 'Members', 'icon' => 'users'],
        ['href' => '/music', 'label' => 'Music PDFs', 'icon' => 'file-music', 'aliases' => ['pdfs'], 'soon' => true],
        ['href' => '/downloads', 'label' => 'Downloads', 'icon' => 'download', 'soon' => true],
        ['href' => '/workspace', 'label' => 'Workspace', 'icon' => 'folder-heart', 'soon' => true],
        ['href' => '/instruments', 'label' => 'Instruments', 'icon' => 'music', 'soon' => true],
        ['href' => '/inventory', 'label' => 'Inventory', 'icon' => 'boxes', 'soon' => true],
        ['href' => '/assets', 'label' => 'Assets', 'icon' => 'package-search', 'soon' => true],
        ['href' => '/inspections', 'label' => 'Inspections', 'icon' => 'clipboard-check', 'soon' => true],
        ['href' => '/settings', 'label' => 'Settings', 'icon' => 'settings'],
    ];

    $currentPath = request()->path();
@endphp

<aside class="sticky top-0 hidden h-screen w-[252px] shrink-0 flex-col self-start border-r border-sidebar-border bg-sidebar/80 backdrop-blur-xl lg:flex">
    <div class="border-b border-sidebar-border px-5 pb-4 pt-5">
        <a class="block" href="/dashboard">
            <span class="flex items-center gap-2.5">
                <span class="grid size-8 place-items-center rounded-lg border border-[var(--glass-border)] bg-[var(--glass-bg)]">
                    <span class="text-[1.35rem] italic leading-none" style="font-family: 'Times New Roman', Georgia, serif;">&phi;</span>
                </span>

                <span class="flex flex-col leading-none">
                    <span class="text-[15px] font-medium tracking-tight">Ephemeris</span>
                    <span class="label-xs mt-1">Band Operations</span>
                </span>
            </span>
        </a>
    </div>

    <nav class="flex-1 overflow-y-auto px-3 py-4" aria-label="Primary navigation">
        <div class="label-xs mb-2 px-3">Workspace</div>

        <ul class="space-y-0.5">
            @foreach ($navItems as $item)
                @php
                    $path = trim($item['href'], '/');
                    $isSoon = $item['soon'] ?? false;
                    $isActive = ! $isSoon && ($currentPath === $path || in_array($currentPath, $item['aliases'] ?? [], true));
                @endphp

                <li>
                    @if ($isSoon)
                        <span class="sidebar-link sidebar-link-disabled group" aria-disabled="true">
                            <span class="sidebar-link-icon opacity-50">
                                <x-ui.icon :name="$item['icon']" class="size-[16px]" />
                            </span>
                            <span class="sidebar-link-label">{{ $item['label'] }}</span>
                            <span class="ml-auto shrink-0 rounded-full border border-current/30 px-1.5 py-0.5 text-[10px] font-medium uppercase leading-none">
                                soon
                            </span>
                        </span>
                    @else
                        <a
                            href="{{ $item['href'] }}"
                            @class([
                                'sidebar-link group',
                                'sidebar-link-active active' => $isActive,
                            ])
                            @if ($isActive) aria-current="page" @endif
                        >
                            <span @class([
                                'sidebar-link-icon',
                                'opacity-100' => $isActive,
                                'opacity-70 group-hover:opacity-100' => ! $isActive,
                            ])>
                                <x-ui.icon :name="$item['icon']" class="size-[16px]" />
                            </span>
                            <span class="sidebar-link-label">{{ $item['label'] }}</span>
                            @if ($isActive)
                                <span class="ml-auto size-1.5 rounded-full bg-current"></span>
                            @endif
                        </a>
                    @endif
                </li>
            @endforeach
        </ul>
    </nav>

    <div class="border-t border-sidebar-border p-3">
        <div class="glass rounded-xl p-3 text-[12px] leading-relaxed">
            <div class="label-xs mb-1">Storage</div>
            <div class="flex items-baseline justify-between">
                <span class="font-medium">12.4 GB</span>
                <span class="text-muted-foreground">of 50 GB</span>
            </div>
            <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-muted">
                <div class="h-full w-[24%] bg-foreground/80"></div>
            </div>
        </div>
    </div>
</aside>
