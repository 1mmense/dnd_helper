@props(['text', 'position' => 'top'])

<div class="relative group inline-block">
    {{ $slot }}

    @if ($text)
        <div
            class="
                pointer-events-none absolute z-50
                px-3 py-1.5 rounded-md text-xs whitespace-nowrap
                bg-red-900 text-gray-300 shadow-lg border border-white/30
                opacity-0 invisible transition-all duration-150 ease-out
                {{ $position === 'top' ? 'bottom-full left-1/2 -translate-x-1/2 mb-2 translate-y-1 group-hover:translate-y-0' : '' }}
                {{ $position === 'bottom' ? 'top-full left-1/2 -translate-x-1/2 mt-2 -translate-y-1 group-hover:translate-y-0' : '' }}
                group-hover:opacity-100 group-hover:visible
            "
        >
            {{ $text }}

            @if ($position === 'top')
                {{-- Внешний треугольник: окантовка --}}
                <div
                    class="
                        absolute top-full left-1/2 -translate-x-1/2
                        border-12 border-transparent border-t-white/30
                    "
                >
                </div>

                {{-- Внутренний треугольник: фон, сдвинут вверх на 1px --}}
                <div
                    class="
                        absolute top-full left-1/2 -translate-x-1/2 -mt-px
                        border-12 border-transparent border-t-red-900
                    "
                >
                </div>
            @endif

            @if ($position === 'bottom')
                {{-- Внешний треугольник: окантовка --}}
                <div
                    class="
                        absolute bottom-full left-1/2 -translate-x-1/2
                        border-12 border-transparent border-b-white/30
                    "
                >
                </div>

                {{-- Внутренний треугольник: фон, сдвинут вверх на 1px --}}
                <div
                    class="
                        absolute bottom-full left-1/2 -translate-x-1/2 -mb-px
                        border-12 border-transparent border-b-red-900
                    "
                >
                </div>
            @endif
        </div>
    @endif
</div>
