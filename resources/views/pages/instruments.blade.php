<x-layouts.app title="Instruments">
    @php
        $categories = ['All', 'Woodwind', 'Brass', 'Percussion', 'Strings', 'Keyboard', 'Sound', 'Accessory'];
        $instruments = [
            ['tag' => 'TRB-007', 'name' => 'Trombone', 'type' => 'Tenor Trombone', 'category' => 'Brass', 'brand' => 'Yamaha', 'model' => 'YSL-448G', 'assigned' => 'Michael Ross', 'condition' => 'Good', 'status' => 'Assigned', 'location' => 'In Use', 'serviced' => '2026-03-15'],
            ['tag' => 'CLR-003', 'name' => 'Clarinet', 'type' => 'Bb Clarinet', 'category' => 'Woodwind', 'brand' => 'Buffet Crampon', 'model' => 'R13', 'assigned' => 'Sarah Chen', 'condition' => 'Excellent', 'status' => 'Assigned', 'location' => 'In Use', 'serviced' => '2026-04-01'],
            ['tag' => 'FRH-005', 'name' => 'French Horn', 'type' => 'Double French Horn', 'category' => 'Brass', 'brand' => 'Holton', 'model' => 'H179', 'assigned' => 'Lisa Anderson', 'condition' => 'Fair', 'status' => 'Assigned', 'location' => 'In Use', 'serviced' => '2026-02-20'],
            ['tag' => 'FLT-012', 'name' => 'Flute', 'type' => 'C Flute', 'category' => 'Woodwind', 'brand' => 'Gemeinhardt', 'model' => '3OB', 'assigned' => '-', 'condition' => 'Good', 'status' => 'Available', 'location' => 'Storage Room A', 'serviced' => '2026-01-10'],
            ['tag' => 'TMP-001', 'name' => 'Timpani', 'type' => 'Concert Timpani 32 inch', 'category' => 'Percussion', 'brand' => 'Ludwig', 'model' => 'LKS403PG', 'assigned' => 'David Park', 'condition' => 'Good', 'status' => 'Assigned', 'location' => 'Rehearsal Hall', 'serviced' => '2026-04-10'],
            ['tag' => 'TPT-009', 'name' => 'Trumpet', 'type' => 'Bb Trumpet', 'category' => 'Brass', 'brand' => 'Bach', 'model' => 'TR300H2', 'assigned' => '-', 'condition' => 'Needs Repair', 'status' => 'In Repair', 'location' => 'Repair Shop', 'serviced' => '2025-12-15'],
        ];
    @endphp

    <div class="space-y-6 p-6">
        <section class="flex items-center justify-between gap-4">
            <div><h1 class="mb-2 text-3xl font-medium">Instruments</h1><p class="text-muted-foreground">Manage band instruments and equipment</p></div>
            <button class="flex items-center gap-2 rounded-xl bg-primary px-4 py-2 text-primary-foreground transition-opacity hover:opacity-90"><x-ui.icon name="plus" class="size-[18px]" />Add Instrument</button>
        </section>

        <section class="grid grid-cols-4 gap-4">
            <div class="rounded-xl border border-border bg-card p-4"><div class="mb-2 flex items-center gap-3"><x-ui.icon name="package" class="size-5 text-primary" /><span class="text-2xl font-medium">6</span></div><div class="text-sm text-muted-foreground">Total Instruments</div></div>
            <div class="rounded-xl border border-border bg-card p-4"><div class="mb-2 flex items-center gap-3"><div class="size-2 rounded-full bg-blue-500"></div><span class="text-2xl font-medium">4</span></div><div class="text-sm text-muted-foreground">Assigned</div></div>
            <div class="rounded-xl border border-border bg-card p-4"><div class="mb-2 flex items-center gap-3"><div class="size-2 rounded-full bg-green-500"></div><span class="text-2xl font-medium">1</span></div><div class="text-sm text-muted-foreground">Available</div></div>
            <div class="rounded-xl border border-border bg-card p-4"><div class="mb-2 flex items-center gap-3"><x-ui.icon name="triangle-alert" class="size-5 text-amber-500" /><span class="text-2xl font-medium">1</span></div><div class="text-sm text-muted-foreground">In Repair</div></div>
        </section>

        <section class="flex items-center gap-4">
            <label class="relative max-w-md flex-1"><x-ui.icon name="search" class="absolute left-3 top-1/2 size-[18px] -translate-y-1/2 text-muted-foreground" /><input type="text" placeholder="Search instruments..." class="w-full rounded-xl border border-border bg-card py-2.5 pl-10 pr-4 focus:border-ring focus:outline-none"></label>
            <div class="flex flex-wrap gap-2">@foreach ($categories as $category)<button @class(['rounded-lg px-4 py-2 text-sm transition-colors','bg-primary text-primary-foreground' => $loop->first,'border border-border bg-card text-foreground hover:bg-accent' => ! $loop->first])>{{ $category }}</button>@endforeach</div>
        </section>

        <section class="overflow-hidden rounded-xl border border-border bg-card">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1120px]">
                    <thead class="border-b border-border bg-accent/50"><tr>@foreach (['Asset Tag','Instrument','Category','Brand/Model','Assigned To','Condition','Status','Location','Last Serviced'] as $heading)<th class="px-6 py-3 text-left text-sm font-medium text-muted-foreground">{{ $heading }}</th>@endforeach</tr></thead>
                    <tbody>
                        @foreach ($instruments as $instrument)
                            <tr class="border-b border-border transition-colors last:border-0 hover:bg-accent/30">
                                <td class="px-6 py-4 font-mono text-sm font-medium">{{ $instrument['tag'] }}</td>
                                <td class="px-6 py-4"><div class="font-medium">{{ $instrument['name'] }}</div><div class="text-sm text-muted-foreground">{{ $instrument['type'] }}</div></td>
                                <td class="px-6 py-4 text-sm">{{ $instrument['category'] }}</td>
                                <td class="px-6 py-4 text-sm"><div>{{ $instrument['brand'] }}</div><div class="text-muted-foreground">{{ $instrument['model'] }}</div></td>
                                <td class="px-6 py-4 text-sm">{{ $instrument['assigned'] }}</td>
                                <td class="px-6 py-4"><span @class(['rounded-md border px-2.5 py-1 text-xs font-medium','border-green-500/20 bg-green-500/10 text-green-600' => in_array($instrument['condition'], ['Excellent','Good'], true),'border-amber-500/20 bg-amber-500/10 text-amber-600' => $instrument['condition'] === 'Fair','border-red-500/20 bg-red-500/10 text-red-600' => $instrument['condition'] === 'Needs Repair'])>{{ $instrument['condition'] }}</span></td>
                                <td class="px-6 py-4"><span @class(['rounded-md border px-2.5 py-1 text-xs font-medium','border-green-500/20 bg-green-500/10 text-green-600' => $instrument['status'] === 'Available','border-blue-500/20 bg-blue-500/10 text-blue-600' => $instrument['status'] === 'Assigned','border-amber-500/20 bg-amber-500/10 text-amber-600' => $instrument['status'] === 'In Repair'])>{{ $instrument['status'] }}</span></td>
                                <td class="px-6 py-4 text-sm">{{ $instrument['location'] }}</td>
                                <td class="px-6 py-4 text-sm text-muted-foreground">{{ $instrument['serviced'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.app>
