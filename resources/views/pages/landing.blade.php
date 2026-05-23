<x-layouts.guest title="Ephemeris">
    <div class="flex min-h-screen flex-col bg-background text-foreground">
        <main class="flex flex-1 flex-col items-center justify-center px-6 py-20">
            <section class="max-w-4xl text-center">
                <div class="mb-8">
                    <div class="metallic-glass inline-block rounded-2xl px-8 py-4 text-8xl font-light" style="font-family: 'Times New Roman', Georgia, serif;">φ</div>
                </div>

                <h1 class="mb-4 text-5xl font-medium">Ephemeris</h1>
                <p class="mx-auto mb-12 max-w-2xl text-xl text-muted-foreground">
                    A structured workspace for band attendance, music sheets, instruments, and inventory.
                </p>

                <div class="mb-20 flex justify-center gap-4">
                    <a href="/dashboard" class="flex items-center gap-2 rounded-xl bg-primary px-8 py-3 font-medium text-primary-foreground transition-opacity hover:opacity-90">
                        Login
                        <x-ui.icon name="arrow-right" class="size-5" />
                    </a>
                    <a href="/dashboard" class="rounded-xl border border-border bg-card px-8 py-3 font-medium text-card-foreground transition-colors hover:bg-accent">
                        Join Organization
                    </a>
                </div>

                <div class="relative">
                    <div class="absolute right-4 top-4 z-10">
                        <div class="flex gap-1 rounded-lg border border-border bg-card/80 p-1 backdrop-blur-sm">
                            <button type="button" class="rounded-md bg-primary p-2 text-primary-foreground"><x-ui.icon name="sun" class="size-[18px]" /></button>
                            <button type="button" class="rounded-md p-2 text-muted-foreground"><x-ui.icon name="moon" class="size-[18px]" /></button>
                        </div>
                    </div>

                    <div class="metallic-glass mx-auto max-w-5xl overflow-hidden rounded-2xl border border-border shadow-2xl">
                        <div class="bg-background p-8 text-foreground">
                            <div class="mb-6 flex h-12 items-center gap-3 rounded-lg border border-border bg-card px-4">
                                <div class="text-xl" style="font-family: 'Times New Roman', Georgia, serif;">φ</div>
                                <div class="h-8 flex-1 rounded-md bg-accent"></div>
                                <div class="flex gap-2">
                                    <div class="size-8 rounded-md bg-accent"></div>
                                    <div class="size-8 rounded-md bg-accent"></div>
                                    <div class="size-8 rounded-md bg-primary"></div>
                                </div>
                            </div>

                            <div class="mb-6 grid grid-cols-4 gap-4">
                                @for ($i = 0; $i < 4; $i++)
                                    <div class="metallic-glass rounded-xl border border-border p-4">
                                        <div class="mb-2 h-3 w-20 rounded bg-muted"></div>
                                        <div class="h-6 w-12 rounded bg-foreground/10"></div>
                                    </div>
                                @endfor
                            </div>

                            <div class="rounded-xl border border-border bg-card p-6">
                                <div class="mb-4 h-4 w-32 rounded bg-muted"></div>
                                <div class="space-y-3">
                                    @for ($i = 0; $i < 4; $i++)
                                        <div class="flex gap-3">
                                            <div class="h-3 flex-1 rounded bg-accent"></div>
                                            <div class="h-3 w-24 rounded bg-accent"></div>
                                            <div class="h-3 w-16 rounded bg-accent"></div>
                                        </div>
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-border py-8 text-center text-muted-foreground">
            <p class="text-sm">Ephemeris 2026 - Professional band management system</p>
        </footer>
    </div>
</x-layouts.guest>
