@props(['compact' => false])

<span
    {{ $attributes->class([
        'grid place-items-center border border-[var(--glass-border)] bg-[var(--glass-bg)] text-[var(--foreground)]',
        'rounded-md' => $compact,
        'rounded-lg' => ! $compact,
    ]) }}
    style="width: {{ $compact ? '26px' : '32px' }}; height: {{ $compact ? '26px' : '32px' }};"
    aria-hidden="true"
>
    <span
        class="leading-none italic"
        style="font-family: 'Times New Roman', Georgia, serif; font-size: {{ $compact ? '24px' : '1.35rem' }};"
    >φ</span>
</span>
