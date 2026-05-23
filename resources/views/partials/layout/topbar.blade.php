<header class="sticky top-0 z-30 shrink-0 border-b border-[var(--border)]/80 bg-[var(--background)]/70 backdrop-blur-xl">
    <div class="flex h-14 items-center gap-3 px-4 md:px-6">
        <a class="flex items-center gap-2 lg:hidden" href="/dashboard">
            <span
                class="inline-flex items-center justify-center rounded-md leading-none"
                style="width: 26px; height: 26px; font-size: 24.7px;"
                aria-hidden="true"
            >
                <span style="font-family: 'Times New Roman', Georgia, serif; font-weight: 400; font-style: italic; letter-spacing: -0.02em;">&phi;</span>
            </span>
            <span class="text-sm font-medium">Ephemeris</span>
        </a>

        <div class="ml-auto flex items-center gap-2">
            <button type="button" class="glass rounded-xl p-2" aria-label="Notifications">
                <x-ui.icon name="bell" class="size-4" />
            </button>

            <button
                type="button"
                class="glass rounded-xl p-2"
                aria-label="Toggle theme"
                aria-pressed="false"
                data-theme-toggle
            >
                <span data-theme-icon="light"><x-ui.icon name="moon" class="size-4" /></span>
                <span data-theme-icon="dark" hidden><x-ui.icon name="sun" class="size-4" /></span>
            </button>

            <div class="glass flex items-center gap-2 rounded-xl py-1 pl-1 pr-2.5">
                <div class="grid size-7 place-items-center rounded-lg bg-foreground/90 text-[11px] font-semibold text-background">MR</div>
                <div class="hidden text-[12px] leading-tight md:block">
                    <div class="font-medium">M. Rahman</div>
                    <div class="text-[10.5px] text-muted-foreground">Conductor</div>
                </div>
            </div>
        </div>
    </div>
</header>
