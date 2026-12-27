@props([
    'status',
])

@php
    $map = [
        'published' => ['label' => 'Dipublikasikan', 'class' => 'bg-secondary-container text-on-secondary-container'],
        'draft' => ['label' => 'Draft', 'class' => 'bg-tertiary-container text-on-tertiary-container'],
        'archived' => ['label' => 'Arsip', 'class' => 'bg-soft-sand text-on-surface-variant'],
        'admin' => ['label' => 'Admin', 'class' => 'bg-primary-container text-on-primary-container'],
        'editor' => ['label' => 'Editor', 'class' => 'bg-tertiary-container text-on-tertiary-container'],
    ];
    $item = $map[$status] ?? ['label' => ucfirst((string) $status), 'class' => 'bg-soft-sand text-on-surface-variant'];
@endphp

<span class="inline-flex items-center rounded-full px-3 py-1 font-mono text-[11px] font-medium tracking-wider uppercase {{ $item['class'] }}">{{ $item['label'] }}</span>
