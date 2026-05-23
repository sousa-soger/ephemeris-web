@props([
    'label',
    'value',
    'detail',
    'icon',
    'badge' => null,
    'badgeVariant' => 'neutral',
    'metallic' => false,
])

<article class="{{ $metallic ? 'glass-metallic' : 'glass' }} glass-hover rounded-2xl p-4">
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <div class="label-xs">{{ $label }}</div>
            <div class="mt-2 text-[26px] font-medium leading-none">{{ $value }}</div>
            <div class="mt-1 truncate text-[12px] text-[var(--muted-foreground)]">{{ $detail }}</div>
        </div>

        <div class="grid size-8 shrink-0 place-items-center rounded-lg border border-[var(--glass-border)] bg-[var(--glass-highlight)]">
            <x-ui.icon :name="$icon" class="size-4 opacity-70" />
        </div>
    </div>

    @if ($badge)
        <div class="mt-3">
            <x-ui.badge :variant="$badgeVariant">{{ $badge }}</x-ui.badge>
        </div>
    @endif
</article>
