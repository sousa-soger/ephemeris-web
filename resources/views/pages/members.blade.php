<x-layouts.app title="Members">
    @php
        $families = [
            ['name' => 'Brass', 'sections' => ['Trumpet', 'Trombone', 'French Horn']],
            ['name' => 'Woodwinds', 'sections' => ['Clarinet', 'Saxophone']],
            ['name' => 'Strings', 'sections' => ['Cello']],
            ['name' => 'Percussion', 'sections' => ['Snare', 'Timpani']],
            ['name' => 'Vocal', 'sections' => ['Soprano']],
            ['name' => 'Support', 'sections' => ['Sound Crew']],
        ];

        $sections = [
            ['name' => 'Trumpet Section', 'family' => 'Brass', 'count' => 1],
            ['name' => 'Trombone Section', 'family' => 'Brass', 'count' => 1],
            ['name' => 'French Horn Section', 'family' => 'Brass', 'count' => 1],
            ['name' => 'Clarinet Section', 'family' => 'Woodwinds', 'count' => 1],
            ['name' => 'Saxophone Section', 'family' => 'Woodwinds', 'count' => 1],
            ['name' => 'Cello Section', 'family' => 'Strings', 'count' => 1],
            ['name' => 'Snare Section', 'family' => 'Percussion', 'count' => 1],
            ['name' => 'Timpani Section', 'family' => 'Percussion', 'count' => 1],
            ['name' => 'Soprano Section', 'family' => 'Vocal', 'count' => 1],
            ['name' => 'Sound Crew', 'family' => 'Support', 'count' => 1],
        ];

        $members = [
            ['id' => 'M-001', 'initials' => 'AT', 'name' => 'Ahmad Tan', 'family' => 'Brass', 'section' => 'Trumpet Section', 'primary' => 'Trumpet', 'secondary' => 'Flugelhorn', 'role' => 'Principal', 'status' => 'Active', 'tint' => 'tint-success', 'attendance' => 96, 'assets' => 4],
            ['id' => 'M-002', 'initials' => 'SL', 'name' => 'Sofia Lim', 'family' => 'Woodwinds', 'section' => 'Clarinet Section', 'primary' => 'Clarinet', 'secondary' => 'Bass Clarinet', 'role' => 'Section Lead', 'status' => 'Active', 'tint' => 'tint-success', 'attendance' => 92, 'assets' => 3],
            ['id' => 'M-003', 'initials' => 'RC', 'name' => 'Rajiv Cheng', 'family' => 'Brass', 'section' => 'Trombone Section', 'primary' => 'Trombone', 'secondary' => 'Euphonium', 'role' => 'Member', 'status' => 'Active', 'tint' => 'tint-success', 'attendance' => 88, 'assets' => 5],
            ['id' => 'M-004', 'initials' => 'MP', 'name' => 'Mei Park', 'family' => 'Strings', 'section' => 'Cello Section', 'primary' => 'Cello', 'secondary' => '&mdash;', 'role' => 'Section Lead', 'status' => 'Active', 'tint' => 'tint-success', 'attendance' => 95, 'assets' => 2],
            ['id' => 'M-005', 'initials' => 'KP', 'name' => 'Khalid Park', 'family' => 'Percussion', 'section' => 'Snare Section', 'primary' => 'Snare', 'secondary' => 'Marimba', 'role' => 'Drum Major', 'status' => 'Active', 'tint' => 'tint-success', 'attendance' => 98, 'assets' => 6],
            ['id' => 'M-006', 'initials' => 'JW', 'name' => 'Jia Wong', 'family' => 'Woodwinds', 'section' => 'Saxophone Section', 'primary' => 'Alto Sax', 'secondary' => 'Flute', 'role' => 'Member', 'status' => 'Active', 'tint' => 'tint-success', 'attendance' => 84, 'assets' => 3],
            ['id' => 'M-007', 'initials' => 'DH', 'name' => 'Daniel Ho', 'family' => 'Brass', 'section' => 'French Horn Section', 'primary' => 'French Horn', 'secondary' => '&mdash;', 'role' => 'Member', 'status' => 'Guest', 'tint' => 'tint-info', 'attendance' => 72, 'assets' => 2],
            ['id' => 'M-008', 'initials' => 'NR', 'name' => 'Naomi Reyes', 'family' => 'Vocal', 'section' => 'Soprano Section', 'primary' => 'Soprano', 'secondary' => 'Alto', 'role' => 'Member', 'status' => 'Active', 'tint' => 'tint-success', 'attendance' => 90, 'assets' => 1],
            ['id' => 'M-009', 'initials' => 'EC', 'name' => 'Eli Chua', 'family' => 'Support', 'section' => 'Sound Crew', 'primary' => '&mdash;', 'secondary' => '&mdash;', 'role' => 'Crew Lead', 'status' => 'Active', 'tint' => 'tint-success', 'attendance' => 100, 'assets' => 8],
            ['id' => 'M-010', 'initials' => 'PL', 'name' => 'Pham Linh', 'family' => 'Percussion', 'section' => 'Timpani Section', 'primary' => 'Timpani', 'secondary' => 'Cymbals', 'role' => 'Member', 'status' => 'Inactive', 'tint' => 'tint-neutral', 'attendance' => 54, 'assets' => 3],
        ];
    @endphp

    <div class="flex-1 px-4 py-6 pb-24 md:px-6 lg:px-8 lg:pb-10">
        <div class="max-w-[1400px] space-y-5">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <div class="label-xs">Roster</div>
                    <h1 class="mt-1 text-[28px] font-medium tracking-[-0.02em]">Members</h1>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" data-open-members-modal="taxonomy" class="glass inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-[13px] font-medium" aria-haspopup="dialog" aria-controls="members-taxonomy-dialog">
                        <x-ui.icon name="settings-2" class="size-4" />
                        Sections &amp; families
                    </button>
                    <button type="button" data-open-members-modal="add-member" class="inline-flex items-center gap-2 rounded-xl bg-foreground px-4 py-2 text-[13px] font-medium text-background" aria-haspopup="dialog" aria-controls="add-member-dialog">
                        <x-ui.icon name="plus" class="size-4" />
                        Add member
                    </button>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <label class="glass flex min-w-[220px] flex-1 items-center gap-2 rounded-xl px-3 py-1.5 text-[13px]">
                    <x-ui.icon name="search" class="size-3.5 opacity-60" />
                    <input type="text" placeholder="Search by name, ID, instrument&hellip;" class="flex-1 bg-transparent outline-none">
                </label>

                @foreach (['Family: All', 'Section: All', 'Status: Active'] as $filter)
                    <button type="button" class="glass inline-flex items-center gap-1.5 rounded-xl px-3 py-1.5 text-[12.5px]">
                        <x-ui.icon name="filter" class="size-3" />
                        {{ $filter }}
                    </button>
                @endforeach

                <div class="glass flex rounded-xl p-1">
                    <button type="button" class="rounded-lg bg-foreground p-1.5 text-background" aria-label="List view">
                        <x-ui.icon name="list" class="size-3.5" />
                    </button>
                    <button type="button" class="rounded-lg p-1.5" aria-label="Grid view">
                        <x-ui.icon name="grid" class="size-3.5" />
                    </button>
                </div>
            </div>

            <div>
                <div class="mb-2 flex items-center justify-between">
                    <div class="label-xs">Instrument families</div>
                    <span class="text-[11.5px] text-[var(--muted-foreground)]">{{ count($families) }} families &middot; {{ count($sections) }} sections</span>
                </div>

                <div class="grid grid-cols-2 gap-2 md:grid-cols-3 xl:grid-cols-6">
                    @foreach ($families as $family)
                        <button type="button" class="glass glass-hover relative cursor-pointer rounded-xl p-3 text-left hover:-translate-y-[1px] hover:[background:color-mix(in_oklab,var(--glass-bg)_100%,white_4%)]">
                            <div class="flex items-center justify-between">
                                <span class="text-[13px] font-medium">{{ $family['name'] }}</span>
                                <span class="text-[11px] tabular-nums text-[var(--muted-foreground)]">{{ count($family['sections']) }}</span>
                            </div>
                            <div class="mt-1.5 truncate text-[11px] text-[var(--muted-foreground)]">{!! implode(' &middot; ', $family['sections']) !!}</div>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="flex flex-wrap gap-1.5">
                @foreach ($sections as $section)
                    <button type="button" class="glass inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-[12px]">
                        <span class="size-1.5 rounded-full bg-foreground/70"></span>
                        {{ $section['name'] }}
                        <span class="tabular-nums text-[var(--muted-foreground)]">{{ $section['count'] }}</span>
                    </button>
                @endforeach
            </div>

            <div class="glass relative overflow-hidden p-0">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1180px] text-[13px]">
                        <thead>
                            <tr class="label-xs border-b border-[var(--border)] text-left">
                                @foreach (['ID', 'Name', 'Family', 'Section', 'Primary', 'Secondary', 'Role', 'Status', 'Attendance', 'Assets', ''] as $heading)
                                    <th class="px-4 py-3 font-medium">{{ $heading }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($members as $member)
                                <tr class="border-b border-[var(--border)] transition last:border-0 hover:bg-[var(--muted)]/40">
                                    <td class="px-4 py-3 font-mono text-[11.5px] text-[var(--muted-foreground)]">{{ $member['id'] }}</td>
                                    <td class="px-4 py-3">
                                        <a href="/members/{{ $member['id'] }}" class="group flex items-center gap-2.5">
                                            <span class="grid size-7 place-items-center rounded-lg bg-foreground/90 text-[10.5px] font-semibold text-background">{{ $member['initials'] }}</span>
                                            <span class="font-medium group-hover:underline">{{ $member['name'] }}</span>
                                        </a>
                                    </td>
                                    <td class="px-4 py-3">{{ $member['family'] }}</td>
                                    <td class="px-4 py-3">{{ $member['section'] }}</td>
                                    <td class="px-4 py-3">{!! $member['primary'] !!}</td>
                                    <td class="px-4 py-3 text-[var(--muted-foreground)]">{!! $member['secondary'] !!}</td>
                                    <td class="px-4 py-3">{{ $member['role'] }}</td>
                                    <td class="px-4 py-3">
                                        <span class="{{ $member['tint'] }} inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[11px] font-medium tracking-tight backdrop-blur">
                                            <span class="size-1.5 rounded-full bg-current opacity-70"></span>
                                            {{ $member['status'] }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <div class="h-1.5 w-16 overflow-hidden rounded-full bg-[var(--muted)]">
                                                <div class="h-full bg-foreground/80" style="width: {{ $member['attendance'] }}%"></div>
                                            </div>
                                            <span class="text-[11.5px] tabular-nums">{{ $member['attendance'] }}%</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 tabular-nums">{{ $member['assets'] }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <a href="/members/{{ $member['id'] }}" class="inline-flex opacity-60 hover:opacity-100" aria-label="View {{ $member['name'] }}">
                                            <x-ui.icon name="chevron-right" class="size-4" />
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div data-members-modal="taxonomy" class="hidden" aria-hidden="true">
        <button type="button" data-close-members-modal class="fixed inset-0 z-40 bg-background/50 backdrop-blur-sm" aria-label="Close dialog"></button>
        <div role="dialog" id="members-taxonomy-dialog" aria-describedby="members-taxonomy-description" aria-labelledby="members-taxonomy-title" data-state="open" class="glass-metallic fixed left-1/2 top-1/2 z-50 grid w-[calc(100%-2rem)] max-w-[640px] translate-x-[-50%] translate-y-[-50%] gap-4 border bg-background p-6 shadow-lg duration-200 sm:rounded-lg" tabindex="-1">
            <div class="flex flex-col space-y-1.5 text-center sm:text-left">
                <h2 id="members-taxonomy-title" class="text-[17px] font-semibold tracking-tight">Sections &amp; instrument families</h2>
                <p id="members-taxonomy-description" class="text-[12.5px] text-muted-foreground">Organize the roster taxonomy. Sections belong to a family (e.g. Trumpet - Brass).</p>
            </div>

            <div dir="ltr" data-orientation="horizontal" class="mt-1" data-members-tabs>
                <div role="tablist" aria-orientation="horizontal" class="glass inline-flex h-9 items-center justify-center rounded-xl bg-muted p-1 text-muted-foreground" tabindex="0" data-orientation="horizontal">
                    <button type="button" role="tab" aria-selected="true" aria-controls="members-tab-families" data-state="active" data-members-tab="families" id="members-trigger-families" class="cursor-pointer whitespace-nowrap rounded-md px-3 py-1 text-sm font-medium transition-all data-[state=active]:bg-background data-[state=active]:text-foreground data-[state=active]:shadow">Families</button>
                    <button type="button" role="tab" aria-selected="false" aria-controls="members-tab-sections" data-state="inactive" data-members-tab="sections" id="members-trigger-sections" class="cursor-pointer whitespace-nowrap rounded-md px-3 py-1 text-sm font-medium transition-all data-[state=active]:bg-background data-[state=active]:text-foreground data-[state=active]:shadow">Sections</button>
                </div>

                <div data-state="active" data-members-panel="families" data-orientation="horizontal" role="tabpanel" aria-labelledby="members-trigger-families" id="members-tab-families" tabindex="0" class="mt-3 space-y-3">
                    <div class="flex gap-2">
                        <input class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-base shadow-sm transition-colors placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring md:text-sm" placeholder="New family (e.g. Brass, Woodwinds, Strings)&hellip;">
                        <button type="button" class="inline-flex items-center gap-1.5 rounded-xl bg-foreground px-3.5 py-2 text-[13px] font-medium text-background">
                            <x-ui.icon name="plus" class="size-4" />
                            Add
                        </button>
                    </div>

                    <div class="glass max-h-[280px] divide-y divide-[var(--border)] overflow-y-auto rounded-2xl">
                        @foreach ($families as $family)
                            <div class="flex items-center gap-2 px-3 py-2">
                                <x-ui.icon name="grip-vertical" class="size-3.5 opacity-30" />
                                <input class="flex-1 bg-transparent text-[13px] font-medium outline-none" value="{{ $family['name'] }}">
                                <span class="text-[11px] text-[var(--muted-foreground)]">{{ count($family['sections']) }} sections</span>
                                <button type="button" class="p-1.5 opacity-60 hover:text-[var(--destructive)] hover:opacity-100" aria-label="Delete {{ $family['name'] }}">
                                    <x-ui.icon name="trash-2" class="size-3.5" />
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div data-state="inactive" data-members-panel="sections" data-orientation="horizontal" role="tabpanel" aria-labelledby="members-trigger-sections" hidden id="members-tab-sections" tabindex="0" class="mt-3 space-y-3">
                    <div class="flex gap-2">
                        <input class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-base shadow-sm transition-colors placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring md:text-sm" placeholder="New section (e.g. Trumpet Section)&hellip;">
                        <button type="button" class="inline-flex items-center gap-1.5 rounded-xl bg-foreground px-3.5 py-2 text-[13px] font-medium text-background">
                            <x-ui.icon name="plus" class="size-4" />
                            Add
                        </button>
                    </div>

                    <div class="glass max-h-[280px] divide-y divide-[var(--border)] overflow-y-auto rounded-2xl">
                        @foreach ($sections as $section)
                            <div class="grid grid-cols-[auto_1fr_auto_auto] items-center gap-2 px-3 py-2">
                                <x-ui.icon name="grip-vertical" class="size-3.5 opacity-30" />
                                <input class="min-w-0 bg-transparent text-[13px] font-medium outline-none" value="{{ $section['name'] }}">
                                <span class="rounded-full border border-[var(--border)] px-2 py-0.5 text-[11px] text-[var(--muted-foreground)]">{{ $section['family'] }}</span>
                                <button type="button" class="p-1.5 opacity-60 hover:text-[var(--destructive)] hover:opacity-100" aria-label="Delete {{ $section['name'] }}">
                                    <x-ui.icon name="trash-2" class="size-3.5" />
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end sm:space-x-2">
                <button type="button" data-close-members-modal class="rounded-xl bg-foreground px-4 py-2 text-[13px] font-medium text-background">Done</button>
            </div>

            <button type="button" data-close-members-modal class="absolute right-4 top-4 rounded-sm opacity-70 ring-offset-background transition-opacity hover:opacity-100 focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2" aria-label="Close">
                <x-ui.icon name="x" class="h-4 w-4" />
                <span class="sr-only">Close</span>
            </button>
        </div>
    </div>

    <div data-members-modal="add-member" class="hidden" aria-hidden="true">
        <button type="button" data-close-members-modal class="fixed inset-0 z-40 bg-background/50 backdrop-blur-sm" aria-label="Close dialog"></button>
        <div role="dialog" id="add-member-dialog" aria-describedby="add-member-description" aria-labelledby="add-member-title" data-state="open" class="glass-metallic fixed left-1/2 top-1/2 z-50 grid w-[calc(100%-2rem)] max-w-[560px] translate-x-[-50%] translate-y-[-50%] gap-4 border bg-background p-6 shadow-lg duration-200 sm:rounded-lg" tabindex="-1">
            <div class="flex flex-col space-y-1.5 text-center sm:text-left">
                <h2 id="add-member-title" class="text-[17px] font-semibold tracking-tight">Add member</h2>
                <p id="add-member-description" class="text-[12.5px] text-muted-foreground">New roster entry &middot; ID <span class="font-mono">M-011</span></p>
            </div>

            <div class="grid grid-cols-2 gap-3 pt-1">
                <div class="col-span-2 space-y-1.5">
                    <label class="text-[11px] font-medium uppercase tracking-[0.08em] text-[var(--muted-foreground)]">Full name</label>
                    <input class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-base shadow-sm transition-colors placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring md:text-sm" placeholder="e.g. Anya Suharto">
                </div>

                @foreach ([
                    ['label' => 'Instrument family', 'value' => 'Brass'],
                    ['label' => 'Section', 'value' => 'Choose section', 'placeholder' => true],
                ] as $field)
                    <div class="space-y-1.5">
                        <label class="text-[11px] font-medium uppercase tracking-[0.08em] text-[var(--muted-foreground)]">{{ $field['label'] }}</label>
                        <button type="button" role="combobox" aria-expanded="false" @class([
                            'flex h-9 w-full items-center justify-between whitespace-nowrap rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-sm ring-offset-background focus:outline-none focus:ring-1 focus:ring-ring',
                            'text-muted-foreground' => $field['placeholder'] ?? false,
                        ])>
                            <span>{{ $field['value'] }}</span>
                            <x-ui.icon name="chevron-down" class="h-4 w-4 opacity-50" />
                        </button>
                    </div>
                @endforeach

                <div class="space-y-1.5">
                    <label class="text-[11px] font-medium uppercase tracking-[0.08em] text-[var(--muted-foreground)]">Primary instrument</label>
                    <input class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-base shadow-sm transition-colors placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring md:text-sm" placeholder="e.g. Trumpet">
                </div>
                <div class="space-y-1.5">
                    <label class="text-[11px] font-medium uppercase tracking-[0.08em] text-[var(--muted-foreground)]">Secondary instrument</label>
                    <input class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-base shadow-sm transition-colors placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring md:text-sm" placeholder="optional">
                </div>

                @foreach ([['label' => 'Role', 'value' => 'Member'], ['label' => 'Status', 'value' => 'Active']] as $field)
                    <div class="space-y-1.5">
                        <label class="text-[11px] font-medium uppercase tracking-[0.08em] text-[var(--muted-foreground)]">{{ $field['label'] }}</label>
                        <button type="button" role="combobox" aria-expanded="false" class="flex h-9 w-full items-center justify-between whitespace-nowrap rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-sm ring-offset-background focus:outline-none focus:ring-1 focus:ring-ring">
                            <span>{{ $field['value'] }}</span>
                            <x-ui.icon name="chevron-down" class="h-4 w-4 opacity-50" />
                        </button>
                    </div>
                @endforeach

                <div class="col-span-2 space-y-1.5">
                    <label class="text-[11px] font-medium uppercase tracking-[0.08em] text-[var(--muted-foreground)]">Notes</label>
                    <textarea class="flex min-h-[60px] w-full rounded-md border border-input bg-transparent px-3 py-2 text-base shadow-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring md:text-sm" rows="2" placeholder="optional"></textarea>
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end sm:space-x-2">
                <button type="button" data-close-members-modal class="glass rounded-xl px-3.5 py-2 text-[13px]">Cancel</button>
                <button type="button" disabled class="rounded-xl bg-foreground px-4 py-2 text-[13px] font-medium text-background disabled:opacity-40">Add member</button>
            </div>

            <button type="button" data-close-members-modal class="absolute right-4 top-4 rounded-sm opacity-70 ring-offset-background transition-opacity hover:opacity-100 focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2" aria-label="Close">
                <x-ui.icon name="x" class="h-4 w-4" />
                <span class="sr-only">Close</span>
            </button>
        </div>
    </div>

    <script>
        (() => {
            const page = document.currentScript.closest('[data-members-page]') ?? document;
            const modalTriggers = page.querySelectorAll('[data-open-members-modal]');
            const modals = page.querySelectorAll('[data-members-modal]');

            const closeModal = () => {
                modals.forEach((modal) => {
                    modal.classList.add('hidden');
                    modal.setAttribute('aria-hidden', 'true');
                });
            };

            modalTriggers.forEach((trigger) => {
                trigger.addEventListener('click', () => {
                    closeModal();

                    const modal = page.querySelector(`[data-members-modal="${trigger.dataset.openMembersModal}"]`);

                    if (! modal) return;

                    modal.classList.remove('hidden');
                    modal.setAttribute('aria-hidden', 'false');
                    modal.querySelector('[role="dialog"]')?.focus();
                });
            });

            page.querySelectorAll('[data-close-members-modal]').forEach((trigger) => {
                trigger.addEventListener('click', closeModal);
            });

            page.querySelectorAll('[data-members-tabs]').forEach((tabs) => {
                tabs.querySelectorAll('[data-members-tab]').forEach((tab) => {
                    tab.addEventListener('click', () => {
                        const target = tab.dataset.membersTab;

                        tabs.querySelectorAll('[data-members-tab]').forEach((item) => {
                            const active = item === tab;
                            item.dataset.state = active ? 'active' : 'inactive';
                            item.setAttribute('aria-selected', active ? 'true' : 'false');
                        });

                        tabs.querySelectorAll('[data-members-panel]').forEach((panel) => {
                            const active = panel.dataset.membersPanel === target;
                            panel.dataset.state = active ? 'active' : 'inactive';
                            panel.hidden = ! active;
                        });
                    });
                });
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    closeModal();
                }
            });
        })();
    </script>
</x-layouts.app>
