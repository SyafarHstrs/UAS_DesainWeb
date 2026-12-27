@props([
    'tone' => 'terracotta',
])

@php
    $tones = [
        'terracotta' => 'bg-primary-container text-on-primary-container',
        'olive' => 'bg-secondary-container text-on-secondary-container',
        'golden' => 'bg-tertiary-container text-on-tertiary-container',
        'dark' => 'bg-deep-brown text-warm-ivory',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-3 py-1 font-mono text-[11px] font-medium tracking-wider uppercase ' . ($tones[$tone] ?? $tones['terracotta'])]) }}>
    {{ $slot }}
</span>
