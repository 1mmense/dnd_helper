<?php

namespace App\Services\Tracker;

use App\Enums\EffectTriggerType;
use App\Events\Tracker\EffectExpiredEvent;
use App\Helpers\Config;
use App\Models\Creature;
use Illuminate\Support\Facades\DB;

class EffectService
{
    public function processEffects(?Creature $currentCreature, ?Creature $nextCreature): void
    {
        if (!empty($currentCreature)) {
            DB::table('creature_effect')
                ->where('source_creature_id', $currentCreature->id)
                ->where('trigger_type', EffectTriggerType::ON_CASTER_TURN_END)
                ->where('duration', '>', Config::DURATION_TO_REMOVE)
                ->decrement('duration');

            DB::table('creature_effect')
                ->where('creature_id', $currentCreature->id)
                ->where('trigger_type', EffectTriggerType::ON_TARGET_TURN_END)
                ->where('duration', '>', Config::DURATION_TO_REMOVE)
                ->decrement('duration');

            $expiredEffects = $currentCreature->effects()
                ->wherePivot('duration', '<=', Config::DURATION_TO_REMOVE)
                ->get();

            $currentCreature->effects()
                ->wherePivot('duration', '<=', Config::DURATION_TO_REMOVE)
                ->detach();

            foreach ($expiredEffects as $effect) {
                EffectExpiredEvent::dispatch($currentCreature, $effect);
            }
        }

        if (!empty($nextCreature)) {
            DB::table('creature_effect')
                ->where('source_creature_id', $nextCreature->id)
                ->where('trigger_type', EffectTriggerType::ON_CASTER_TURN_START)
                ->where('duration', '>', Config::DURATION_TO_REMOVE)
                ->decrement('duration');

            DB::table('creature_effect')
                ->where('creature_id', $nextCreature->id)
                ->where('trigger_type', EffectTriggerType::ON_TARGET_TURN_START)
                ->where('duration', '>', Config::DURATION_TO_REMOVE)
                ->decrement('duration');

            $expiredEffects = $nextCreature->effects()
                ->wherePivot('duration', '<=', Config::DURATION_TO_REMOVE)
                ->get();

            $nextCreature->effects()
                ->wherePivot('duration', '<=', Config::DURATION_TO_REMOVE)
                ->detach();

            foreach ($expiredEffects as $effect) {
                EffectExpiredEvent::dispatch($nextCreature, $effect);
            }
        }
    }
}
