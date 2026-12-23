<div>
    <livewire:popup.add-effect
        submit_button_text="Применить"
    />

    <livewire:popup.creature
        popup_title="Добавить существо"
        submit_button_text="Применить"
    />

    <div class="flex flex-col gap-2">
        <div class="flex text-xl items-center">
            Раунд #{{ $roundNumber }}
        </div>

        <div class="my-2 flex items-center gap-2">
            @php
                $canManageTracker = auth()->user()->can('manage-tracker');

                $activeCreature = $creatures->firstWhere('is_active', true);

                $canEndTurn = $canManageTracker
                    || ($activeCreature && $activeCreature->owner_user_id === auth()->id());
            @endphp

            <x-tooltip :text="$canEndTurn ? '' : 'Сейчас не Ваш ход'">
                <button
                    wire:click="nextTurn"
                    class="
                        bg-black/20 text-gray-300 border-white/30
                        font-medium ease-in-out duration-150
                        inline-flex items-center overflow-hidden rounded-full border text-xs transition
                        px-4 py-2
                        enabled:hover:bg-white/25 enabled:hover:text-white
                        enabled:cursor-pointer
                        disabled:opacity-40 disabled:cursor-not-allowed
                    "
                    @disabled(!$canEndTurn)
                >
                    Следующий ход
                </button>
            </x-tooltip>

            @if ($canManageTracker)
                <button
                    wire:click="$dispatch(
                        '{{ App\Enums\EventNames::OPEN_POPUP }}', {
                            eventTarget: '{{ App\Enums\EventTargets::CREATURE }}'
                        }
                    )"
                    class="
                        bg-black/20 text-gray-300 border-white/30
                        hover:bg-white/25 hover:text-white
                        font-medium ease-in-out duration-150
                        inline-flex items-center overflow-hidden rounded-full border text-xs transition
                        px-4 py-2
                    "
                >
                    Добавить существо
                </button>

                <button
                    wire:confirm="Сбросить и отсортировать текущий список?"
                    wire:click="resetOrder"
                    class="
                        bg-black/20 text-gray-300 border-white/30
                        hover:bg-white/25 hover:text-white
                        font-medium ease-in-out duration-150
                        inline-flex items-center overflow-hidden rounded-full border text-xs transition
                        px-4 py-2
                    "
                >
                    Сброс + сортировка
                </button>
            @endif
        </div>

        @foreach ($creatures as $creature)
            {{-- Creature card --}}
            <div wire:key="{{ $creature->id }}"
                class="
                    overflow-hidden flex gap-2 items-stretch
                    rounded-[10px] pl-4 bg-red-800/20
                    border border-white/30
                    {{ $creature->isActive() ? "text shadow-[0_0_16px_0_var(--tw-shadow-color)] shadow-{$creature->factionColor} mb-2" : '' }}
                    relative
                "
            >
                <div class="absolute left-0 top-0 bottom-0 w-1 bg-{{ $creature->factionColor }}"></div>

                @php
                    $effectsContainerId = "effects_container_{$creature->id}";

                    $canUpdateCreature = auth()->user()->can('update', $creature);
                    $canDeleteCreature = auth()->user()->can('delete', $creature);
                @endphp

                <div class="py-2 flex w-full align-top">
                    <div id="{{ $effectsContainerId }}"
                        class="flex flex-col w-full gap-2"
                    >
                        <div class="flex items-center justify-start gap-2 font-medium text-white">
                            <div class="flex">
                                <button
                                    class="
                                        size-10 cursor-pointer rounded-full bg-red-600/80 flex items-center justify-center text-lg font-semibold text-white
                                        border border-white/30
                                    "
                                    wire:click="$dispatch(
                                        '{{ App\Enums\EventNames::OPEN_POPUP }}', {
                                            eventTarget: '{{ App\Enums\EventTargets::CREATURE }}',
                                            creatureId: {{ $creature->id }}
                                        }
                                    )"
                                >
                                    {{ $creature->initiative }}
                                </button>
                            </div>

                            <div class="flex flex-col items-start align-middle">
                                <span class="text-xs text-gray-400">
                                    {{ App\Enums\CreatureType::getLabel($creature->type) }}
                                </span>

                                <span class="text-lg font-medium text-white cursor-pointer"
                                    wire:click="$dispatch(
                                        '{{ App\Enums\EventNames::OPEN_POPUP }}', {
                                            eventTarget: '{{ App\Enums\EventTargets::CREATURE }}',
                                            creatureId: {{ $creature->id }}
                                        }
                                    )"
                                >
                                    <strong>{{ $creature->name }}</strong>
                                </span>
                            </div>

                            {{-- TEMP --}}
                            @if ($creature->id === App\Helpers\Config::BARBARIAN_ID)
                                <div class="px-2 border-l border-white/30 h-full flex items-center justify-start gap-2">
                                    <img
                                        class="size-11 border border-white/30 rounded-full cursor-pointer"
                                        src="{{ asset('icons/rage.png') }}"
                                        wire:click="applyRage({{ $creature->id }})"
                                    />
                                </div>
                            @endif

                            {{-- TEMP --}}
                            @if (strpos(mb_strtolower($creature->name), App\Helpers\Config::SCHRAT_NAME_TEMPLATE) !== false)
                                <div class="px-2 border-l border-white/30 h-full flex items-center justify-start gap-2">
                                    <img
                                        class="size-11 border border-white/30 rounded-full cursor-pointer"
                                        src="{{ asset('icons/schrat_shield.png') }}"
                                        wire:click="applySchratShield({{ $creature->id }})"
                                    />
                                </div>
                            @endif
                        </div>

                        <div class="pt-2 flex flex-wrap gap-1 border-t border-white/30">
                            @if ($canUpdateCreature)
                                <button
                                    wire:click="$dispatch(
                                        '{{ App\Enums\EventNames::OPEN_POPUP }}', {
                                            eventTarget: '{{ App\Enums\EventTargets::EFFECT }}',
                                            creatureId: {{ $creature->id }}
                                        }
                                    )"
                                    class="
                                        bg-black/20 text-gray-300 border-white/30 font-medium
                                        hover:bg-white/25 hover:text-white
                                        inline-flex items-center overflow-hidden rounded-full border text-xs transition
                                        px-2 py-1
                                    "
                                >
                                    Добавить эффект...
                                </button>
                            @endif

                            @foreach ($creature->effects->all() as $effect)
                                <span
                                    class="
                                        {{ $effect->colorString }}
                                        inline-flex items-center p-0 overflow-hidden rounded-full border text-xs
                                        @if ($canUpdateCreature)
                                            cursor-pointer
                                        @else
                                            cursor-default
                                        @endif
                                        {{ $effect->color ? "shadow-[0_0_5px_0_var(--tw-shadow-color)] shadow-{$effect->color}" : '' }}
                                    "
                                    type="button"
                                >
                                    @if ($canUpdateCreature)
                                        <button
                                            class="
                                                inline-flex items-center justify-center
                                                py-1 pl-1 pr-0.5 min-w-5
                                                border-r border-inherit
                                                hover:bg-black/20 transition-colors
                                            "
                                            wire:confirm="Удалить эффект ({{ $effect->name }}) с существа ({{ $creature->name }})?"
                                            wire:click="removeEffect({{ $creature->id }}, {{ $effect->id }})"
                                            type="button"
                                        >
                                            &#x2717;
                                        </button>
                                    @endif

                                    <span class="py-1 px-1 font-medium"
                                        @if ($canUpdateCreature)
                                            wire:click="$dispatch(
                                                '{{ App\Enums\EventNames::OPEN_POPUP }}', {
                                                    eventTarget: '{{ App\Enums\EventTargets::EFFECT }}',
                                                    creatureId: {{ $creature->id }},
                                                    effectId: {{ $effect->id }},
                                                    duration: {{ $effect->effect_data->duration ?? 0 }}
                                                }
                                            )"
                                        @endif
                                    >
                                        {{ $effect->name }}
                                    </span>

                                    @if ($effect->effect_data->duration)
                                        <button
                                            @if ($canUpdateCreature)
                                                wire:click="$dispatch(
                                                    '{{ App\Enums\EventNames::OPEN_POPUP }}', {
                                                        eventTarget: '{{ App\Enums\EventTargets::EFFECT }}',
                                                        creatureId: {{ $creature->id }},
                                                        effectId: {{ $effect->id }},
                                                        duration: {{ $effect->effect_data->duration ?? 0 }}
                                                    }
                                                )"
                                            @endif
                                            class="
                                                inline-flex items-center justify-center
                                                py-1 pl-0.5 pr-1 min-w-5
                                                border-l border-inherit
                                                @if ($canUpdateCreature)
                                                    hover:bg-black/30 transition-colors
                                                @endif
                                            "
                                        >
                                            {{ $effect->effect_data->duration }}
                                        </button>
                                    @endif
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>

                @if ($canDeleteCreature)
                    <div>
                        <button
                            wire:confirm="Удалить существо ({{ $creature->name }})?"
                            wire:click="destroyCreature({{ $creature->id }})"
                            class="h-full px-1 py-1 bg-black/30 rounded-r-[10px] border-l border-white/30 hover:bg-white/15"
                        >
                            &#x2717;
                        </button>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>
