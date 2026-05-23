<x-layouts.app title="Assets">
    <div class="space-y-6 p-6">
        <section class="flex items-center justify-between gap-4">
            <div><h1 class="mb-2 text-3xl font-medium">Assets</h1><p class="text-muted-foreground">Manage physical assets and assignment history</p></div>
            <button class="flex items-center gap-2 rounded-xl bg-primary px-4 py-2 text-primary-foreground transition-opacity hover:opacity-90"><x-ui.icon name="plus" class="size-[18px]" />Add Asset</button>
        </section>

        <section class="rounded-xl border border-border bg-card p-12 text-center">
            <div class="mx-auto max-w-md space-y-4">
                <div class="mx-auto flex size-16 items-center justify-center rounded-full bg-primary/10"><x-ui.icon name="package" class="size-8 text-primary" /></div>
                <h3 class="text-xl font-medium">Asset Management</h3>
                <p class="text-muted-foreground">Track physical assets including music stands, uniforms, folders, and equipment with full assignment and inspection history.</p>
            </div>
        </section>
    </div>
</x-layouts.app>
