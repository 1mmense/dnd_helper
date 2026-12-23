@php
    $classes = 'my-4 px-4 py-2 bg-black/30 rounded border border-white/30 hover:bg-white/15 inline-block cursor-pointer';
@endphp

@if ($attributes->has('href'))
    <a {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge(['class' => $classes, 'type' => 'submit']) }}>
        {{ $slot }}
    </button>
@endif
