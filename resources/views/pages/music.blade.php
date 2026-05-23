<x-layouts.app title="Music PDFs">
    @php
        $folders = [
            ['name' => 'Brass', 'count' => 24],
            ['name' => 'Woodwind', 'count' => 32],
            ['name' => 'Percussion', 'count' => 18],
            ['name' => 'Strings', 'count' => 28],
            ['name' => 'Full Score', 'count' => 15],
            ['name' => 'Concert Pieces', 'count' => 42],
        ];

        $pdfs = [
            ['title' => 'Beethoven - Symphony No. 5', 'composer' => 'Ludwig van Beethoven', 'folder' => 'Full Score', 'part' => 'Score', 'date' => '2026-05-15', 'size' => '2.4 MB', 'tags' => ['Classical', 'Symphony']],
            ['title' => 'Holst - The Planets', 'composer' => 'Gustav Holst', 'folder' => 'Brass', 'part' => 'Trombone 1', 'date' => '2026-05-14', 'size' => '1.2 MB', 'tags' => ['Classical', 'Suite']],
            ['title' => 'Gershwin - Rhapsody in Blue', 'composer' => 'George Gershwin', 'folder' => 'Woodwind', 'part' => 'Clarinet', 'date' => '2026-05-12', 'size' => '1.8 MB', 'tags' => ['Jazz', 'Concerto']],
            ['title' => 'Tchaikovsky - 1812 Overture', 'composer' => 'Pyotr Tchaikovsky', 'folder' => 'Percussion', 'part' => 'Timpani', 'date' => '2026-05-10', 'size' => '0.9 MB', 'tags' => ['Classical', 'Overture']],
            ['title' => 'Mozart - Eine Kleine Nachtmusik', 'composer' => 'Wolfgang Mozart', 'folder' => 'Strings', 'part' => 'Violin 1', 'date' => '2026-05-08', 'size' => '1.1 MB', 'tags' => ['Classical', 'Serenade']],
        ];
    @endphp

    <div class="space-y-6 p-6">
        <section class="flex items-center justify-between gap-4">
            <div>
                <h1 class="mb-2 text-3xl font-medium">Music PDFs</h1>
                <p class="text-muted-foreground">Organize and manage sheet music library</p>
            </div>
            <div class="flex gap-3">
                <button type="button" class="flex items-center gap-2 rounded-xl border border-border bg-card px-4 py-2 text-foreground transition-colors hover:bg-accent"><x-ui.icon name="plus" class="size-[18px]" />New Folder</button>
                <button type="button" class="flex items-center gap-2 rounded-xl bg-primary px-4 py-2 text-primary-foreground transition-opacity hover:opacity-90"><x-ui.icon name="upload" class="size-[18px]" />Upload PDF</button>
            </div>
        </section>

        <section class="flex items-center gap-4">
            <label class="relative max-w-md flex-1">
                <x-ui.icon name="search" class="absolute left-3 top-1/2 size-[18px] -translate-y-1/2 text-muted-foreground" />
                <input type="text" placeholder="Search PDFs..." class="w-full rounded-xl border border-border bg-card py-2.5 pl-10 pr-4 focus:border-ring focus:outline-none">
            </label>
            <div class="flex gap-1 rounded-lg border border-border bg-card p-1">
                <button type="button" class="rounded-md p-2 text-muted-foreground transition-colors hover:bg-accent"><x-ui.icon name="grid" class="size-[18px]" /></button>
                <button type="button" class="rounded-md bg-primary p-2 text-primary-foreground"><x-ui.icon name="list" class="size-[18px]" /></button>
            </div>
        </section>

        <section>
            <h2 class="mb-4 text-lg font-medium">Folders</h2>
            <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-6">
                @foreach ($folders as $folder)
                    <article class="metallic-glass group cursor-pointer rounded-xl border border-border p-4 transition-all hover:shadow-lg">
                        <div class="flex flex-col items-center text-center">
                            <div class="mb-3 flex size-14 items-center justify-center rounded-lg bg-primary/10 transition-colors group-hover:bg-primary/20">
                                <x-ui.icon name="folder" class="size-7 text-primary" />
                            </div>
                            <div class="mb-1 text-sm font-medium">{{ $folder['name'] }}</div>
                            <div class="text-xs text-muted-foreground">{{ $folder['count'] }} files</div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section>
            <h2 class="mb-4 text-lg font-medium">Recent PDFs</h2>
            <div class="overflow-hidden rounded-xl border border-border bg-card">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1080px]">
                        <thead class="border-b border-border bg-accent/50">
                            <tr>
                                @foreach (['Title', 'Composer', 'Folder', 'Part', 'Upload Date', 'Size', 'Tags', 'Actions'] as $heading)
                                    <th class="px-6 py-3 text-left text-sm font-medium text-muted-foreground">{{ $heading }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pdfs as $pdf)
                                <tr class="border-b border-border transition-colors last:border-0 hover:bg-accent/30">
                                    <td class="px-6 py-4"><div class="flex items-center gap-3"><div class="flex size-10 items-center justify-center rounded-lg bg-primary/10"><x-ui.icon name="file-text" class="size-5 text-primary" /></div><div class="font-medium">{{ $pdf['title'] }}</div></div></td>
                                    <td class="px-6 py-4 text-sm text-muted-foreground">{{ $pdf['composer'] }}</td>
                                    <td class="px-6 py-4 text-sm">{{ $pdf['folder'] }}</td>
                                    <td class="px-6 py-4"><span class="rounded-md border border-border bg-accent px-2.5 py-1 text-xs font-medium">{{ $pdf['part'] }}</span></td>
                                    <td class="px-6 py-4 text-sm text-muted-foreground">{{ $pdf['date'] }}</td>
                                    <td class="px-6 py-4 text-sm text-muted-foreground">{{ $pdf['size'] }}</td>
                                    <td class="px-6 py-4"><div class="flex gap-1">@foreach ($pdf['tags'] as $tag)<span class="rounded bg-muted px-2 py-0.5 text-xs">{{ $tag }}</span>@endforeach</div></td>
                                    <td class="px-6 py-4"><div class="flex gap-2"><button class="rounded-lg p-1.5 hover:bg-accent"><x-ui.icon name="eye" class="size-4" /></button><button class="rounded-lg p-1.5 hover:bg-accent"><x-ui.icon name="download" class="size-4" /></button><button class="rounded-lg p-1.5 hover:bg-accent"><x-ui.icon name="more-vertical" class="size-4" /></button></div></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</x-layouts.app>
