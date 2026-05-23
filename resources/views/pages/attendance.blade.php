<x-layouts.app title="Attendance">
    @php
        $stats = [
            ['label' => 'Present', 'value' => '48', 'color' => 'var(--success)'],
            ['label' => 'Late', 'value' => '6', 'color' => 'var(--warning)'],
            ['label' => 'Absent', 'value' => '4', 'color' => 'var(--destructive)'],
            ['label' => 'Excused', 'value' => '4', 'color' => 'var(--muted-foreground)'],
        ];

        $members = [
            ['initials' => 'AT', 'name' => 'Ahmad Tan', 'id' => 'M-001', 'section' => 'Brass', 'instrument' => 'Trumpet', 'status' => 'Present', 'tint' => 'tint-success', 'time' => '18:02', 'remarks' => null],
            ['initials' => 'SL', 'name' => 'Sofia Lim', 'id' => 'M-002', 'section' => 'Woodwind', 'instrument' => 'Clarinet', 'status' => 'Present', 'tint' => 'tint-success', 'time' => '18:01', 'remarks' => null],
            ['initials' => 'RC', 'name' => 'Rajiv Cheng', 'id' => 'M-003', 'section' => 'Brass', 'instrument' => 'Trombone', 'status' => 'Late', 'tint' => 'tint-warning', 'time' => '18:14', 'remarks' => 'Traffic'],
            ['initials' => 'MP', 'name' => 'Mei Park', 'id' => 'M-004', 'section' => 'Strings', 'instrument' => 'Cello', 'status' => 'Present', 'tint' => 'tint-success', 'time' => '17:58', 'remarks' => null],
            ['initials' => 'KP', 'name' => 'Khalid Park', 'id' => 'M-005', 'section' => 'Percussion', 'instrument' => 'Snare', 'status' => 'Present', 'tint' => 'tint-success', 'time' => '17:55', 'remarks' => null],
            ['initials' => 'JW', 'name' => 'Jia Wong', 'id' => 'M-006', 'section' => 'Woodwind', 'instrument' => 'Alto Sax', 'status' => 'Excused', 'tint' => 'tint-neutral', 'time' => null, 'remarks' => 'Medical'],
            ['initials' => 'DH', 'name' => 'Daniel Ho', 'id' => 'M-007', 'section' => 'Brass', 'instrument' => 'French Horn', 'status' => 'Absent', 'tint' => 'tint-error', 'time' => null, 'remarks' => null],
            ['initials' => 'NR', 'name' => 'Naomi Reyes', 'id' => 'M-008', 'section' => 'Vocal', 'instrument' => 'Soprano', 'status' => 'Present', 'tint' => 'tint-success', 'time' => '18:03', 'remarks' => null],
        ];

        $eventDays = [21, 26, 28];
        $upcoming = [
            ['day' => '19', 'title' => 'Spring Concert &mdash; Run 3', 'weekday' => 'Tuesday'],
            ['day' => '21', 'title' => 'Sectional &middot; Brass', 'weekday' => 'Thursday'],
            ['day' => '26', 'title' => 'Spring Concert &mdash; Run 4', 'weekday' => 'Tuesday'],
            ['day' => '28', 'title' => 'Sectional &middot; Woodwind', 'weekday' => 'Thursday'],
        ];
    @endphp

    <div class="px-4 py-6 pb-24 md:px-6 lg:px-8 lg:pb-10">
        <div class="max-w-[1400px] space-y-5">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h1 class="mt-1 text-[28px] font-medium">Attendance</h1>
                </div>

                <div class="flex gap-2">
                    <button type="button" class="glass inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-[13px]">
                        <x-ui.icon name="download" class="size-3.5" />
                        Export
                    </button>
                    <button
                        type="button"
                        class="inline-flex items-center gap-2 rounded-xl bg-foreground px-4 py-2 text-[13px] font-medium text-background"
                        aria-haspopup="dialog"
                        aria-expanded="false"
                        aria-controls="new-session-dialog"
                        data-state="closed"
                    >
                        <x-ui.icon name="plus" class="size-4" />
                        New session
                    </button>
                </div>
            </div>

            <div class="grid gap-3 lg:grid-cols-4">
                <div class="glass-metallic relative rounded-2xl p-4 lg:col-span-2">
                    <div class="label-xs">Session</div>
                    <div class="mt-3 grid grid-cols-2 gap-3 text-[13px]">
                        <div class="glass rounded-xl p-2.5">
                            <div class="label-xs flex items-center gap-1.5">
                                <x-ui.icon name="calendar" class="size-3" />
                                Date
                            </div>
                            <div class="mt-1 font-medium">Tue &middot; May 19, 2026</div>
                        </div>
                        <div class="glass rounded-xl p-2.5">
                            <div class="label-xs flex items-center gap-1.5">
                                <x-ui.icon name="users" class="size-3" />
                                Members
                            </div>
                            <div class="mt-1 font-medium">62 active</div>
                        </div>
                        <div class="glass rounded-xl p-2.5">
                            <div class="label-xs flex items-center gap-1.5">Event</div>
                            <div class="mt-1 font-medium">Spring Concert &mdash; Run 3</div>
                        </div>
                        <div class="glass rounded-xl p-2.5">
                            <div class="label-xs flex items-center gap-1.5">Filter</div>
                            <div class="mt-1 font-medium">All sections &middot; All parts</div>
                        </div>
                    </div>
                </div>

                <div class="grid content-stretch grid-cols-2 gap-3 lg:col-span-2">
                    @foreach ($stats as $stat)
                        <div class="glass relative flex items-center justify-between gap-3 rounded-2xl px-4 py-2.5">
                            <div class="flex min-w-0 items-center gap-2.5">
                                <span class="size-1.5 shrink-0 rounded-full" style="background: {{ $stat['color'] }}"></span>
                                <div class="label-xs truncate !mt-0">{{ $stat['label'] }}</div>
                            </div>
                            <div class="text-[22px] font-medium tabular-nums leading-none">{{ $stat['value'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="grid gap-3 lg:grid-cols-[1fr_320px]">
                <div class="min-w-0 space-y-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" class="glass rounded-xl px-3 py-1.5 text-[12.5px]">Bulk mark present</button>
                        <button type="button" class="glass rounded-xl px-3 py-1.5 text-[12.5px]">Section: All</button>
                        <button type="button" class="glass rounded-xl px-3 py-1.5 text-[12.5px]">Instrument: All</button>
                        <div class="ml-auto text-[12px] text-muted-foreground">94% checked in &middot; 4 pending</div>
                    </div>

                    <div class="glass relative overflow-hidden rounded-2xl">
                        <div class="overflow-x-auto">
                            <table class="w-full text-[13px]">
                                <thead>
                                    <tr class="label-xs border-b border-[var(--border)] text-left">
                                        @foreach (['Member', 'Section', 'Instrument', 'Status', 'Time', 'Remarks', 'Actions'] as $heading)
                                            <th class="px-4 py-3 font-medium">{{ $heading }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($members as $member)
                                        <tr class="border-b border-[var(--border)] transition last:border-0 hover:bg-[var(--muted)]/40">
                                            <td class="px-4 py-2.5">
                                                <div class="flex items-center gap-2.5">
                                                    <span class="grid size-7 place-items-center rounded-lg bg-foreground/90 text-[10.5px] font-semibold text-background">{{ $member['initials'] }}</span>
                                                    <div>
                                                        <div class="font-medium">{{ $member['name'] }}</div>
                                                        <div class="text-[11px] text-muted-foreground">{{ $member['id'] }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-4 py-2.5">{{ $member['section'] }}</td>
                                            <td class="px-4 py-2.5">{{ $member['instrument'] }}</td>
                                            <td class="px-4 py-2.5">
                                                <span class="{{ $member['tint'] }} inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[11px] font-medium backdrop-blur">
                                                    <span class="size-1.5 rounded-full bg-current opacity-70"></span>
                                                    {{ $member['status'] }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-2.5 tabular-nums">{!! $member['time'] ?? '&mdash;' !!}</td>
                                            <td class="px-4 py-2.5 text-muted-foreground">{!! $member['remarks'] ?? '&mdash;' !!}</td>
                                            <td class="px-4 py-2.5">
                                                <div class="flex gap-1">
                                                    @foreach (['P', 'L', 'A', 'E'] as $action)
                                                        <button type="button" class="glass rounded-md px-2 py-0.5 text-[11px]">{{ $action }}</button>
                                                    @endforeach
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="glass-metallic relative h-fit rounded-2xl p-4 lg:sticky lg:top-4">
                    <div class="flex items-center justify-between">
                        <div class="label-xs">Schedule</div>
                        <div class="flex items-center gap-1">
                            <button type="button" class="glass grid size-7 place-items-center rounded-md" aria-label="Previous month">
                                <x-ui.icon name="chevron-left" class="size-3.5" />
                            </button>
                            <button type="button" class="glass grid size-7 place-items-center rounded-md" aria-label="Next month">
                                <x-ui.icon name="chevron-right" class="size-3.5" />
                            </button>
                        </div>
                    </div>

                    <div class="mt-2 text-[14px] font-medium">May 2026</div>
                    <div class="mt-3 grid grid-cols-7 gap-0.5 text-center">
                        @foreach (['M', 'T', 'W', 'T', 'F', 'S', 'S'] as $dayLabel)
                            <div class="py-1 text-[10px] text-muted-foreground">{{ $dayLabel }}</div>
                        @endforeach

                        @for ($blank = 0; $blank < 4; $blank++)
                            <div class="h-9"></div>
                        @endfor

                        @for ($day = 1; $day <= 31; $day++)
                            @php
                                $selected = $day === 19;
                                $hasEvent = in_array($day, $eventDays, true);
                            @endphp
                            <button
                                type="button"
                                @class([
                                    'relative flex h-9 flex-col items-center justify-center rounded-md text-[12px] transition',
                                    'bg-foreground text-background hover:bg-foreground' => $selected,
                                    'hover:bg-[var(--muted)]/60' => ! $selected,
                                ])
                            >
                                <span @class(['leading-none tabular-nums', 'font-medium' => $hasEvent])>{{ $day }}</span>
                                @if ($selected)
                                    <span class="absolute bottom-1 size-1 rounded-full bg-background"></span>
                                @elseif ($hasEvent)
                                    <span class="absolute bottom-1 size-1 rounded-full bg-foreground/70"></span>
                                @endif
                            </button>
                        @endfor
                    </div>

                    <div class="mt-4 space-y-2 border-t border-[var(--border)] pt-3">
                        <div class="label-xs">Upcoming</div>
                        @foreach ($upcoming as $event)
                            <div class="flex items-start gap-2.5">
                                <div class="glass w-10 shrink-0 rounded-md py-1 text-center">
                                    <div class="text-[9px] uppercase text-muted-foreground">May</div>
                                    <div class="text-[14px] font-medium tabular-nums leading-none">{{ $event['day'] }}</div>
                                </div>
                                <div class="min-w-0">
                                    <div class="truncate text-[12.5px]">{!! $event['title'] !!}</div>
                                    <div class="text-[11px] text-muted-foreground">{{ $event['weekday'] }} &middot; 18:00</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
