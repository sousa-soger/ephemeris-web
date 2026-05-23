@props([
    'variant' => 'neutral',
    'dot' => true,
])

@php
    $variantClass = [
        'success' => 'tint-success',
        'warning' => 'tint-warning',
        'danger' => 'tint-danger',
        'info' => 'tint-info',
        'neutral' => 'tint-neutral',
    ][$variant] ?? 'tint-neutral';
@endphp

<span {{ $attributes->merge(['class' => 'status-badge '.$variantClass]) }}>
    @if ($dot)
        <span class="size-1.5 rounded-full bg-current opacity-70"></span>
    @endif

    {{ $slot }}
</span>
