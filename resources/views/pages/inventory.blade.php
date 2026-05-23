<x-layouts.app title="Inventory">
    @php
        $items = [
            ['name' => 'Clarinet Reeds (2.5)', 'category' => 'Reeds & Mouthpieces', 'family' => 'Woodwind', 'quantity' => 4, 'unit' => 'box', 'minimum' => 20, 'location' => 'Storage Room A - Shelf 2', 'status' => 'Out of Stock', 'notes' => 'Urgent restock needed'],
            ['name' => 'Valve Oil', 'category' => 'Maintenance', 'family' => 'Brass', 'quantity' => 8, 'unit' => 'bottle', 'minimum' => 15, 'location' => 'Storage Room A - Shelf 1', 'status' => 'Low Stock', 'notes' => ''],
            ['name' => 'Drum Sticks (5A)', 'category' => 'Sticks & Mallets', 'family' => 'Percussion', 'quantity' => 12, 'unit' => 'pair', 'minimum' => 30, 'location' => 'Percussion Storage', 'status' => 'Low Stock', 'notes' => ''],
            ['name' => 'Music Stands', 'category' => 'Accessories', 'family' => 'General', 'quantity' => 52, 'unit' => 'unit', 'minimum' => 50, 'location' => 'Equipment Room', 'status' => 'In Stock', 'notes' => ''],
            ['name' => 'Slide Grease', 'category' => 'Maintenance', 'family' => 'Brass', 'quantity' => 22, 'unit' => 'tube', 'minimum' => 15, 'location' => 'Storage Room A - Shelf 1', 'status' => 'In Stock', 'notes' => ''],
            ['name' => 'Cork Grease', 'category' => 'Maintenance', 'family' => 'Woodwind', 'quantity' => 18, 'unit' => 'tube', 'minimum' => 12, 'location' => 'Storage Room A - Shelf 2', 'status' => 'In Stock', 'notes' => ''],
        ];
    @endphp

    <div class="space-y-6 p-6">
        <section class="flex items-center justify-between gap-4">
            <div><h1 class="mb-2 text-3xl font-medium">Inventory</h1><p class="text-muted-foreground">Track consumables, accessories, and stock items</p></div>
            <div class="flex gap-3"><button class="rounded-xl border border-border bg-card px-4 py-2 text-foreground hover:bg-accent">Import/Export</button><button class="flex items-center gap-2 rounded-xl bg-primary px-4 py-2 text-primary-foreground hover:opacity-90"><x-ui.icon name="plus" class="size-[18px]" />Add Item</button></div>
        </section>

        <section class="grid grid-cols-4 gap-4">
            <div class="rounded-xl border border-border bg-card p-4"><div class="mb-2 flex items-center gap-3"><x-ui.icon name="package" class="size-5 text-primary" /><span class="text-2xl font-medium">6</span></div><div class="text-sm text-muted-foreground">Total Items</div></div>
            <div class="rounded-xl border border-border bg-card p-4"><div class="mb-2 flex items-center gap-3"><div class="size-2 rounded-full bg-green-500"></div><span class="text-2xl font-medium">3</span></div><div class="text-sm text-muted-foreground">In Stock</div></div>
            <div class="metallic-glass rounded-xl border border-amber-500/20 bg-amber-500/5 p-4"><div class="mb-2 flex items-center gap-3"><x-ui.icon name="alert-circle" class="size-5 text-amber-600" /><span class="text-2xl font-medium text-amber-600">2</span></div><div class="text-sm text-amber-600">Low Stock</div></div>
            <div class="metallic-glass rounded-xl border border-red-500/20 bg-red-500/5 p-4"><div class="mb-2 flex items-center gap-3"><x-ui.icon name="alert-circle" class="size-5 text-red-600" /><span class="text-2xl font-medium text-red-600">1</span></div><div class="text-sm text-red-600">Out of Stock</div></div>
        </section>

        <label class="relative block max-w-md">
            <x-ui.icon name="search" class="absolute left-3 top-1/2 size-[18px] -translate-y-1/2 text-muted-foreground" />
            <input type="text" placeholder="Search inventory..." class="w-full rounded-xl border border-border bg-card py-2.5 pl-10 pr-4 focus:border-ring focus:outline-none">
        </label>

        <section class="overflow-hidden rounded-xl border border-border bg-card">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1100px]">
                    <thead class="border-b border-border bg-accent/50"><tr>@foreach (['Item Name','Category','Instrument Family','Quantity','Unit','Min Stock','Location','Status','Actions'] as $heading)<th class="px-6 py-3 text-left text-sm font-medium text-muted-foreground">{{ $heading }}</th>@endforeach</tr></thead>
                    <tbody>
                        @foreach ($items as $item)
                            @php($percent = min(($item['quantity'] / $item['minimum']) * 100, 100))
                            <tr class="border-b border-border transition-colors last:border-0 hover:bg-accent/30">
                                <td class="px-6 py-4"><div class="font-medium">{{ $item['name'] }}</div>@if ($item['notes'])<div class="mt-1 text-xs text-muted-foreground">{{ $item['notes'] }}</div>@endif</td>
                                <td class="px-6 py-4 text-sm">{{ $item['category'] }}</td>
                                <td class="px-6 py-4 text-sm">{{ $item['family'] }}</td>
                                <td class="px-6 py-4"><div class="flex items-center gap-2"><span class="text-sm font-medium">{{ $item['quantity'] }}</span><div class="h-2 max-w-[60px] flex-1 overflow-hidden rounded-full bg-muted"><div @class(['h-full','bg-green-500' => $item['status'] === 'In Stock','bg-amber-500' => $item['status'] === 'Low Stock','bg-red-500' => $item['status'] === 'Out of Stock']) style="width: {{ $percent }}%;"></div></div></div></td>
                                <td class="px-6 py-4 text-sm text-muted-foreground">{{ $item['unit'] }}</td>
                                <td class="px-6 py-4 text-sm text-muted-foreground">{{ $item['minimum'] }}</td>
                                <td class="px-6 py-4 text-sm">{{ $item['location'] }}</td>
                                <td class="px-6 py-4"><span @class(['rounded-md border px-2.5 py-1 text-xs font-medium','border-green-500/20 bg-green-500/10 text-green-600' => $item['status'] === 'In Stock','border-amber-500/20 bg-amber-500/10 text-amber-600' => $item['status'] === 'Low Stock','border-red-500/20 bg-red-500/10 text-red-600' => $item['status'] === 'Out of Stock'])>{{ $item['status'] }}</span></td>
                                <td class="px-6 py-4"><button class="text-sm text-primary hover:underline">Adjust</button></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.app>
