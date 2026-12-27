@props([
    'items' => [],
    'dark' => false,
])

<nav aria-label="Breadcrumb" class="font-mono text-xs {{ $dark ? 'text-white/70' : 'text-deep-brown/70' }}">
    <ol class="flex flex-wrap items-center gap-2">
        @foreach ($items as $item)
            <li class="flex items-center gap-2">
                @if (! empty($item['url']))
                    <a href="{{ $item['url'] }}" class="transition {{ $dark ? 'hover:text-golden-yellow' : 'hover:text-terracotta' }}">{{ $item['label'] }}</a>
                @else
                    <span class="{{ $dark ? 'text-golden-yellow' : 'text-terracotta' }}" aria-current="page">{{ $item['label'] }}</span>
                @endif
                @unless ($loop->last)
                    <span aria-hidden="true" class="{{ $dark ? 'text-white/40' : 'text-outline' }}">/</span>
                @endunless
            </li>
        @endforeach
    </ol>
</nav>
