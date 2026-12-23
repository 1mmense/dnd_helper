<?php

use App\Enums\EffectTriggerType;
use App\Enums\EventNames;
use App\Events\Tracker\CreatureRemovedEvent;
use App\Events\Tracker\EffectRemovedEvent;
use App\Helpers\Config;
use App\Models\Creature;
use App\Models\Effect;
use App\Models\MainList;
use App\Services\Tracker\InitiativeService;
use App\Services\Tracker\TurnService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\On;
use Livewire\Component;

new class () extends Component {
    protected TurnService $turnService;
    protected InitiativeService $initiativeService;

    public Collection $creatures;
    public $effectContainers = [];
    public $effectsList      = [];
    public $roundNumber      = Config::DEFAULT_ROUND_NUMBER;

    public function boot(TurnService $turnService, InitiativeService $initiativeService): void
    {
        $this->turnService       = $turnService;
        $this->initiativeService = $initiativeService;
    }

    public function mount(): void
    {
        $this->ensureActiveCreature();
    }

    private function ensureActiveCreature(): void
    {
        $creatures = $this->initiativeService->getOrderedCreatures();

        if ($creatures->isEmpty()) {
            return;
        }

        if ($creatures->firstWhere('is_active', true) === null) {
            $creatures->first()->update(['is_active' => true]);
        }
    }

    public function render()
    {
        $this->roundNumber = MainList::first()->round_number;
        $this->creatures   = $this->initiativeService->getOrderedCreatures();

        if ($this->creatures->isNotEmpty()) {
            $activeIndex = $this->creatures->search(
                fn ($creature) => $creature->is_active
            );

            $this->creatures = $this->creatures->slice($activeIndex)
                ->merge($this->creatures->take($activeIndex))
                ->values();
        }

        return $this->view([
            'creatures'    => $this->creatures,
            'round_number' => $this->roundNumber,
            'event_names'  => EventNames::all()
        ]);
    }

    #[On(EventNames::RELOAD_MAIN_CONTENT)]
    public function refresh()
    {
        // Intentionally empty
    }

    #[On(EventNames::REMOVE_EFFECT)]
    public function removeEffect(int $creatureId, int $effectId)
    {
        /** @var Creature $creature */
        $creature = Creature::find($creatureId);

        if (empty($creature)) {
            return;
        }

        Gate::authorize('update', $creature);

        /** @var Effect $effect */
        $effect = $creature->effects()->find($effectId);

        if (empty($effect)) {
            return;
        }

        $creature->effects()->detach($effectId);

        EffectRemovedEvent::dispatch($creature, $effect);
    }

    public function nextTurn(): void
    {
        $activeCreature = $this->initiativeService->getOrderedCreatures()
            ->firstWhere('is_active', true);

        Gate::authorize('end-turn', $activeCreature);

        $this->turnService->nextTurn();
    }

    public function resetOrder(): void
    {
        Gate::authorize('manage-tracker');

        $this->turnService->resetOrder();
    }

    public function increaseRoundNumber(): void
    {
        Gate::authorize('manage-tracker');

        $this->turnService->increaseRoundNumber();
    }

    public function resetRoundNumber(): void
    {
        Gate::authorize('manage-tracker');

        $this->turnService->resetRoundNumber();
    }

    public function destroyCreature($creatureId = null)
    {
        if (!isset($creatureId)) {
            return;
        }

        $creature = Creature::find($creatureId);

        if (!isset($creature)) {
            return;
        }

        Gate::authorize('manage-tracker');

        $creature->delete();

        CreatureRemovedEvent::dispatch($creature);
    }

    // TEMP
    public function applyRage($creatureId = null)
    {
        if (!isset($creatureId)) {
            return;
        }

        /** @var Creature $creature */
        $creature = Creature::find($creatureId);

        if (empty($creature)) {
            return;
        }

        $creature->effects()->syncWithoutDetaching([
            Config::RAGE_EFFECT_ID => [
                'trigger_type'       => EffectTriggerType::ON_TARGET_TURN_END,
                'source_creature_id' => $creatureId,
                'duration'           => Config::RAGE_EFFECT_DURATION
            ]
        ]);
    }

    // TEMP
    public function applySchratShield($creatureId = null)
    {
        if (!isset($creatureId)) {
            return;
        }

        /** @var Creature $creature */
        $creature = Creature::find($creatureId);

        if (empty($creature)) {
            return;
        }

        $creature->effects()->syncWithoutDetaching([
            Config::SCHRAT_SHIELD_EFFECT_ID => [
                'trigger_type'       => EffectTriggerType::ON_TARGET_TURN_END,
                'source_creature_id' => $creatureId,
                'duration'           => Config::SCHRAT_SHIELD_EFFECT_DURATION
            ]
        ]);
    }

    /**
     * Возвращает CSS класс для цвета сущности в зависимости от её типа
     */
    public function getCreatureColorClass(Creature $creature): string
    {
        if ($creature->isPlayer()) {
            return 'bg-blue-500';
        } elseif ($creature->isAlly()) {
            return 'bg-green-500';
        } elseif ($creature->isEnemy()) {
            return 'bg-red-500';
        }

        return '';
    }
};
