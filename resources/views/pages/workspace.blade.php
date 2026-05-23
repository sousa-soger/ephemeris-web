<x-layouts.app title="Local Workspace">
    <div class="space-y-6 p-6">
        <section>
            <h1 class="mb-2 text-3xl font-medium">Local Workspace</h1>
            <p class="text-muted-foreground">Access your saved and offline music PDFs</p>
        </section>

        <section class="grid grid-cols-1 gap-6 md:grid-cols-3">
            @foreach ([['pin','Pinned Sheets','Your most frequently used music sheets'], ['clock','Recently Opened','PDFs you have accessed recently'], ['hard-drive','Offline Available','Downloaded for offline access']] as $item)
                <article class="metallic-glass rounded-xl border border-border p-6">
                    <div class="mb-4 flex items-center gap-3"><x-ui.icon :name="$item[0]" class="size-5 text-primary" /><h3 class="font-medium">{{ $item[1] }}</h3></div>
                    <p class="text-sm text-muted-foreground">{{ $item[2] }}</p>
                </article>
            @endforeach
        </section>

        <section class="rounded-xl border border-border bg-card p-12 text-center">
            <div class="mx-auto max-w-md space-y-4">
                <div class="mx-auto flex size-16 items-center justify-center rounded-full bg-primary/10"><x-ui.icon name="file-music" class="size-8 text-primary" /></div>
                <h3 class="text-xl font-medium">Your Workspace is Empty</h3>
                <p class="text-muted-foreground">Pin or download PDFs from the Music Library to access them quickly here.</p>
            </div>
        </section>
    </div>
</x-layouts.app>
