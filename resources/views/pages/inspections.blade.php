<x-layouts.app title="Inspections">
    @php
        $templates = [
            ['name' => 'Woodwind Checklist', 'applies' => 'Woodwind', 'items' => 12],
            ['name' => 'Brass Checklist', 'applies' => 'Brass', 'items' => 10],
            ['name' => 'Percussion Checklist', 'applies' => 'Percussion', 'items' => 8],
            ['name' => 'Sound & Light Checklist', 'applies' => 'Sound/Light', 'items' => 9],
        ];

        $inspections = [
            ['tag' => 'CLR-003', 'asset' => 'Clarinet - Buffet R13', 'template' => 'Woodwind Checklist', 'inspector' => 'Sarah Chen', 'date' => '2026-05-18', 'result' => 'Pass', 'notes' => 'All checks passed. Minor pad wear noted.', 'repair' => false],
            ['tag' => 'TRB-007', 'asset' => 'Trombone - Yamaha YSL-448G', 'template' => 'Brass Checklist', 'inspector' => 'Michael Ross', 'date' => '2026-05-17', 'result' => 'Pass', 'notes' => 'Good condition. Slide lubricated.', 'repair' => false],
            ['tag' => 'TPT-009', 'asset' => 'Trumpet - Bach TR300H2', 'template' => 'Brass Checklist', 'inspector' => 'Admin User', 'date' => '2026-05-15', 'result' => 'Fail', 'notes' => 'Valve 2 sticky. Requires professional service.', 'repair' => true],
            ['tag' => 'FRH-005', 'asset' => 'French Horn - Holton H179', 'template' => 'Brass Checklist', 'inspector' => 'Lisa Anderson', 'date' => '2026-05-14', 'result' => 'Warning', 'notes' => 'Minor valve wear. Monitor for next 2 months.', 'repair' => false],
        ];
    @endphp

    <div class="space-y-6 p-6">
        <section class="flex items-center justify-between gap-4">
            <div><h1 class="mb-2 text-3xl font-medium">Inspections</h1><p class="text-muted-foreground">Manage inspection checklists and history</p></div>
            <div class="flex gap-3"><button class="rounded-xl border border-border bg-card px-4 py-2 text-foreground hover:bg-accent">Manage Templates</button><button class="flex items-center gap-2 rounded-xl bg-primary px-4 py-2 text-primary-foreground hover:opacity-90"><x-ui.icon name="plus" class="size-[18px]" />New Inspection</button></div>
        </section>

        <section class="grid grid-cols-4 gap-4">
            <div class="rounded-xl border border-border bg-card p-4"><div class="mb-2 flex items-center gap-3"><x-ui.icon name="clipboard-check" class="size-5 text-primary" /><span class="text-2xl font-medium">4</span></div><div class="text-sm text-muted-foreground">Total Inspections</div></div>
            <div class="metallic-glass rounded-xl border border-green-500/20 bg-green-500/5 p-4"><div class="mb-2 flex items-center gap-3"><x-ui.icon name="check-circle" class="size-5 text-green-600" /><span class="text-2xl font-medium text-green-600">2</span></div><div class="text-sm text-green-600">Passed</div></div>
            <div class="metallic-glass rounded-xl border border-amber-500/20 bg-amber-500/5 p-4"><div class="mb-2 flex items-center gap-3"><x-ui.icon name="alert-circle" class="size-5 text-amber-600" /><span class="text-2xl font-medium text-amber-600">1</span></div><div class="text-sm text-amber-600">Warning</div></div>
            <div class="metallic-glass rounded-xl border border-red-500/20 bg-red-500/5 p-4"><div class="mb-2 flex items-center gap-3"><x-ui.icon name="x-circle" class="size-5 text-red-600" /><span class="text-2xl font-medium text-red-600">1</span></div><div class="text-sm text-red-600">Failed</div></div>
        </section>

        <section>
            <h2 class="mb-4 text-lg font-medium">Inspection Templates</h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
                @foreach ($templates as $template)
                    <article class="metallic-glass cursor-pointer rounded-xl border border-border p-4 transition-shadow hover:shadow-lg">
                        <div class="mb-3 flex items-start justify-between"><x-ui.icon name="clipboard-check" class="size-6 text-primary" /><span class="text-xs text-muted-foreground">{{ $template['items'] }} items</span></div>
                        <h3 class="mb-1 font-medium">{{ $template['name'] }}</h3>
                        <p class="text-sm text-muted-foreground">{{ $template['applies'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        <section>
            <div class="mb-4 flex items-center justify-between gap-4">
                <h2 class="text-lg font-medium">Recent Inspections</h2>
                <label class="relative max-w-xs">
                    <x-ui.icon name="search" class="absolute left-3 top-1/2 size-[18px] -translate-y-1/2 text-muted-foreground" />
                    <input type="text" placeholder="Search inspections..." class="w-full rounded-lg border border-border bg-card py-2 pl-10 pr-4 text-sm focus:border-ring focus:outline-none">
                </label>
            </div>

            <div class="overflow-hidden rounded-xl border border-border bg-card">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1100px]">
                        <thead class="border-b border-border bg-accent/50"><tr>@foreach (['Asset','Template','Inspector','Date','Result','Notes','Repair Needed'] as $heading)<th class="px-6 py-3 text-left text-sm font-medium text-muted-foreground">{{ $heading }}</th>@endforeach</tr></thead>
                        <tbody>
                            @foreach ($inspections as $inspection)
                                <tr class="border-b border-border transition-colors last:border-0 hover:bg-accent/30">
                                    <td class="px-6 py-4"><div class="font-mono text-sm font-medium">{{ $inspection['tag'] }}</div><div class="text-sm text-muted-foreground">{{ $inspection['asset'] }}</div></td>
                                    <td class="px-6 py-4 text-sm">{{ $inspection['template'] }}</td>
                                    <td class="px-6 py-4 text-sm">{{ $inspection['inspector'] }}</td>
                                    <td class="px-6 py-4 text-sm text-muted-foreground">{{ $inspection['date'] }}</td>
                                    <td class="px-6 py-4"><span @class(['inline-flex items-center gap-1.5 rounded-md border px-2.5 py-1 text-xs font-medium','border-green-500/20 bg-green-500/10 text-green-600' => $inspection['result'] === 'Pass','border-amber-500/20 bg-amber-500/10 text-amber-600' => $inspection['result'] === 'Warning','border-red-500/20 bg-red-500/10 text-red-600' => $inspection['result'] === 'Fail'])><x-ui.icon :name="$inspection['result'] === 'Pass' ? 'check-circle' : ($inspection['result'] === 'Warning' ? 'alert-circle' : 'x-circle')" class="size-3" />{{ $inspection['result'] }}</span></td>
                                    <td class="max-w-xs px-6 py-4 text-sm">{{ $inspection['notes'] }}</td>
                                    <td class="px-6 py-4">@if ($inspection['repair'])<span class="rounded-md border border-red-500/20 bg-red-500/10 px-2.5 py-1 text-xs font-medium text-red-600">Yes</span>@else<span class="text-sm text-muted-foreground">No</span>@endif</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</x-layouts.app>
