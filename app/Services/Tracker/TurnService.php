<?php

namespace App\Services\Tracker;

use App\Events\Tracker\RoundIncreasedEvent;
use App\Events\Tracker\RoundResetEvent;
use App\Events\Tracker\TurnEndedEvent;
use App\Events\Tracker\TurnStartedEvent;
use App\Helpers\Config;
use App\Models\Creature;
use App\Models\MainList;
use Illuminate\Support\Facades\DB;

class TurnService
{
    public function __construct(
        private readonly EffectService $effectService,
        private readonly InitiativeService $initiativeService,
    ) {
    }

    public function nextTurn(): void
    {
        DB::transaction(function () {
            $creatures = $this->initiativeService->getOrderedCreatures();

            if ($creatures->isEmpty()) {
                return;
            }

            $roundNumber = MainList::first()->round_number;

            /** @var Creature|null $currentActiveCreature */
            $currentActiveCreature = $creatures->firstWhere('is_active', true);

            if ($currentActiveCreature) {
                TurnEndedEvent::dispatch($currentActiveCreature, $roundNumber);

                $currentActiveCreature->update([
                    'is_active' => false
                ]);

                $currentIndex = $creatures->search(
                    fn ($creature) => $creature->id === $currentActiveCreature->id
                );

                $nextIndex = ($currentIndex + 1) % $creatures->count();

                if ($nextIndex === Config::INDEX_FIRST) {
                    $this->increaseRoundNumber();
                    $roundNumber++;
                }

                /** @var Creature $nextCreature */
                $nextCreature = $creatures->get($nextIndex);
            } else {
                /** @var Creature $nextCreature */
                $nextCreature = $creatures->first();
            }

            $nextCreature->update([
                'is_active' => true
            ]);

            TurnStartedEvent::dispatch($nextCreature, $roundNumber);

            $this->effectService->processEffects(
                currentCreature: $currentActiveCreature,
                nextCreature: $nextCreature,
            );
        });
    }

    public function resetOrder(): void
    {
        DB::transaction(function () {
            $creatures = $this->initiativeService->getOrderedCreatures();

            if ($creatures->isEmpty()) {
                return;
            }

            $roundNumber = MainList::first()->round_number;

            $currentActiveCreature = $creatures->firstWhere('is_active', true);

            if ($currentActiveCreature) {
                TurnEndedEvent::dispatch($currentActiveCreature, $roundNumber);

                $currentActiveCreature->update([
                    'is_active' => false
                ]);
            }

            $creatures->first()->update([
                'is_active' => true
            ]);

            $this->resetRoundNumber();

            TurnStartedEvent::dispatch($creatures->first(), Config::DEFAULT_ROUND_NUMBER);

            RoundResetEvent::dispatch(Config::DEFAULT_ROUND_NUMBER);
        });
    }

    public function increaseRoundNumber(): void
    {
        $mainList = MainList::first();
        $mainList->increment('round_number');

        RoundIncreasedEvent::dispatch($mainList->round_number);
    }

    public function resetRoundNumber(): void
    {
        $mainList = MainList::first();
        $mainList->update([
            'round_number' => Config::DEFAULT_ROUND_NUMBER
        ]);
    }
}
