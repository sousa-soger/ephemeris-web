<x-layouts.app title="Dashboard">
    @php
        $summaryData = [
            ['label' => 'Active Members', 'value' => '48', 'icon' => 'users', 'change' => '+3 this month'],
            ['label' => 'Music PDF Folders', 'value' => '24', 'icon' => 'file-music', 'change' => '156 total files'],
            ['label' => 'Assigned Instruments', 'value' => '42', 'icon' => 'package', 'change' => '6 available'],
            ['label' => 'Pending Inspections', 'value' => '8', 'icon' => 'clipboard-check', 'change' => 'Due this week'],
        ];

        $attendanceData = [
            ['month' => 'Jan', 'rate' => 92],
            ['month' => 'Feb', 'rate' => 88],
            ['month' => 'Mar', 'rate' => 94],
            ['month' => 'Apr', 'rate' => 91],
            ['month' => 'May', 'rate' => 95],
        ];

        $recentActivity = [
            ['action' => 'New member joined', 'detail' => 'Sarah Chen - Clarinet', 'time' => '2 hours ago'],
            ['action' => 'PDF uploaded', 'detail' => 'Beethoven Symphony No. 5', 'time' => '5 hours ago'],
            ['action' => 'Instrument assigned', 'detail' => 'Trombone 007 to Michael Ross', 'time' => '1 day ago'],
            ['action' => 'Inspection completed', 'detail' => 'French Horn 003', 'time' => '1 day ago'],
        ];

        $lowStockItems = [
            ['item' => 'Clarinet Reeds (2.5)', 'quantity' => 4, 'minimum' => 20, 'status' => 'critical'],
            ['item' => 'Valve Oil', 'quantity' => 8, 'minimum' => 15, 'status' => 'low'],
            ['item' => 'Drum Sticks (5A)', 'quantity' => 12, 'minimum' => 30, 'status' => 'low'],
        ];
    @endphp

    <div class="space-y-6 p-6">
        <section>
            <h1 class="mb-2 text-3xl font-medium">Dashboard</h1>
            <p class="text-muted-foreground">Overview of band operations and activity</p>
        </section>

        <section class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
            @foreach ($summaryData as $item)
                <article class="metallic-glass rounded-xl border border-border p-6 transition-shadow hover:shadow-lg">
                    <div class="mb-4 flex items-start justify-between">
                        <div class="rounded-lg bg-primary/10 p-2.5">
                            <x-ui.icon :name="$item['icon']" class="size-5 text-primary" />
                        </div>
                        <x-ui.icon name="trending-up" class="size-4 text-green-600" />
                    </div>
                    <div class="space-y-1">
                        <p class="text-sm text-muted-foreground">{{ $item['label'] }}</p>
                        <p class="text-3xl font-medium">{{ $item['value'] }}</p>
                        <p class="text-xs text-muted-foreground">{{ $item['change'] }}</p>
                    </div>
                </article>
            @endforeach
        </section>

        <section class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <article class="rounded-xl border border-border bg-card p-6">
                <h2 class="mb-4 text-lg font-medium">Attendance Trend</h2>
                <div class="relative h-60">
                    <div class="absolute inset-0 grid grid-rows-4">
                        @for ($i = 0; $i < 4; $i++)
                            <div class="border-b border-dashed border-border"></div>
                        @endfor
                    </div>
                    <svg class="relative z-10 h-full w-full" viewBox="0 0 500 220" preserveAspectRatio="none" aria-hidden="true">
                        <polyline points="20,50 135,82 250,38 365,58 480,28" fill="none" stroke="var(--primary)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />
                        @foreach ([[20, 50], [135, 82], [250, 38], [365, 58], [480, 28]] as $point)
                            <circle cx="{{ $point[0] }}" cy="{{ $point[1] }}" r="5" fill="var(--primary)" />
                        @endforeach
                    </svg>
                </div>
                <div class="mt-2 grid grid-cols-5 text-center text-xs text-muted-foreground">
                    @foreach ($attendanceData as $month)
                        <span>{{ $month['month'] }}</span>
                    @endforeach
                </div>
            </article>

            <article class="rounded-xl border border-border bg-card p-6">
                <div class="mb-4 flex items-center gap-2">
                    <x-ui.icon name="alert-circle" class="size-5 text-amber-500" />
                    <h2 class="text-lg font-medium">Low Stock Items</h2>
                </div>
                <div class="space-y-3">
                    @foreach ($lowStockItems as $item)
                        @php($percent = min(($item['quantity'] / $item['minimum']) * 100, 100))
                        <div class="rounded-lg border border-border bg-accent/50 p-3">
                            <div class="mb-2 flex items-center justify-between gap-3">
                                <span class="text-sm font-medium">{{ $item['item'] }}</span>
                                <span @class([
                                    'rounded-md border px-2 py-1 text-xs',
                                    'border-red-500/20 bg-red-500/10 text-red-600' => $item['status'] === 'critical',
                                    'border-amber-500/20 bg-amber-500/10 text-amber-600' => $item['status'] !== 'critical',
                                ])>
                                    {{ $item['status'] === 'critical' ? 'Critical' : 'Low' }}
                                </span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="h-2 flex-1 overflow-hidden rounded-full bg-muted">
                                    <div @class([
                                        'h-full',
                                        'bg-red-500' => $item['status'] === 'critical',
                                        'bg-amber-500' => $item['status'] !== 'critical',
                                    ]) style="width: {{ $percent }}%;"></div>
                                </div>
                                <span class="text-xs text-muted-foreground">{{ $item['quantity'] }}/{{ $item['minimum'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </article>
        </section>

        <section class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <article class="rounded-xl border border-border bg-card p-6">
                <h2 class="mb-4 text-lg font-medium">Recent Activity</h2>
                <div class="space-y-4">
                    @foreach ($recentActivity as $activity)
                        <div class="flex items-start gap-4">
                            <div class="mt-2 size-2 rounded-full bg-primary"></div>
                            <div class="flex-1">
                                <p class="text-sm font-medium">{{ $activity['action'] }}</p>
                                <p class="text-sm text-muted-foreground">{{ $activity['detail'] }}</p>
                                <p class="mt-1 text-xs text-muted-foreground">{{ $activity['time'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </article>

            <article class="metallic-glass rounded-xl border border-border p-6">
                <h2 class="mb-4 text-lg font-medium">Upcoming Rehearsal</h2>
                <div class="space-y-4">
                    <div class="rounded-lg border border-border bg-card/50 p-4">
                        <div class="mb-3 flex items-start justify-between gap-3">
                            <div>
                                <h3 class="font-medium">Spring Concert Preparation</h3>
                                <p class="text-sm text-muted-foreground">Full Band Rehearsal</p>
                            </div>
                            <span class="rounded-md border border-green-500/20 bg-green-500/10 px-3 py-1 text-xs text-green-600">Confirmed</span>
                        </div>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between gap-3"><span class="text-muted-foreground">Date</span><span class="font-medium">May 22, 2026</span></div>
                            <div class="flex justify-between gap-3"><span class="text-muted-foreground">Time</span><span class="font-medium">7:00 PM - 9:30 PM</span></div>
                            <div class="flex justify-between gap-3"><span class="text-muted-foreground">Location</span><span class="font-medium">Concert Hall A</span></div>
                            <div class="flex justify-between gap-3"><span class="text-muted-foreground">Expected</span><span class="font-medium">48 members</span></div>
                        </div>
                    </div>
                </div>
            </article>
        </section>
    </div>
</x-layouts.app>
