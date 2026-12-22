<?php

namespace Tests\Feature\Tracker;

use App\Enums\CreatureType;
use App\Enums\EffectTriggerType;
use App\Models\Creature;
use App\Models\Effect;
use App\Models\MainList;
use App\Services\Tracker\EffectService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EffectTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        MainList::create(['round_number' => 1]);
    }

    private function makeCreature(string $name, int $initiative, bool $isActive = false): Creature
    {
        return Creature::create([
            'name'       => $name,
            'type'       => CreatureType::PLAYER,
            'initiative' => $initiative,
            'is_active'  => $isActive,
        ]);
    }

    private function makeEffect(string $name = 'Effect'): Effect
    {
        return Effect::create([
            'name'  => $name,
            'color' => 'red-500',
        ]);
    }

    private function attachEffect(Creature $target, Effect $effect, int $duration, string $trigger, ?Creature $source = null): void
    {
        $target->effects()->attach($effect->id, [
            'duration'           => $duration,
            'trigger_type'       => $trigger,
            'source_creature_id' => $source?->id,
        ]);
    }

    private function runProcessEffects(Creature $current, Creature $next): void
    {
        app(EffectService::class)->processEffects($current, $next);
    }

    public function test_on_caster_turn_end_decrements_source_creature_effects(): void
    {
        $caster = $this->makeCreature('Caster', 20, true);
        $target = $this->makeCreature('Target', 10);
        $effect = $this->makeEffect();

        $this->attachEffect($target, $effect, 3, EffectTriggerType::ON_CASTER_TURN_END, $caster);

        $this->runProcessEffects($caster, $target);

        $pivot = $target->effects()->first()->effect_data;
        $this->assertSame(2, $pivot->duration);
    }

    public function test_on_target_turn_end_decrements_target_creature_effects(): void
    {
        $caster = $this->makeCreature('Caster', 20);
        $target = $this->makeCreature('Target', 10, true);
        $effect = $this->makeEffect();

        $this->attachEffect($target, $effect, 3, EffectTriggerType::ON_TARGET_TURN_END, $caster);

        $this->runProcessEffects($target, $caster);

        $pivot = $target->effects()->first()->effect_data;
        $this->assertSame(2, $pivot->duration);
    }

    public function test_on_caster_turn_start_decrements_source_creature_effects(): void
    {
        $caster = $this->makeCreature('Caster', 20);
        $target = $this->makeCreature('Target', 10, true);
        $effect = $this->makeEffect();

        $this->attachEffect($target, $effect, 3, EffectTriggerType::ON_CASTER_TURN_START, $caster);

        $this->runProcessEffects($target, $caster);

        $pivot = $target->effects()->first()->effect_data;
        $this->assertSame(2, $pivot->duration);
    }

    public function test_on_target_turn_start_decrements_target_creature_effects(): void
    {
        $caster = $this->makeCreature('Caster', 20, true);
        $target = $this->makeCreature('Target', 10);
        $effect = $this->makeEffect();

        $this->attachEffect($target, $effect, 3, EffectTriggerType::ON_TARGET_TURN_START, $caster);

        $this->runProcessEffects($caster, $target);

        $pivot = $target->effects()->first()->effect_data;
        $this->assertSame(2, $pivot->duration);
    }

    public function test_effect_with_duration_one_is_removed_when_trigger_fires(): void
    {
        $caster = $this->makeCreature('Caster', 20, true);
        $target = $this->makeCreature('Target', 10);
        $effect = $this->makeEffect();

        $this->attachEffect($target, $effect, 1, EffectTriggerType::ON_CASTER_TURN_END, $caster);

        $this->runProcessEffects($caster, $target);

        $this->assertCount(0, $target->effects()->get());
    }

    public function test_effect_with_duration_two_survives_with_duration_one(): void
    {
        $caster = $this->makeCreature('Caster', 20, true);
        $target = $this->makeCreature('Target', 10);
        $effect = $this->makeEffect();

        $this->attachEffect($target, $effect, 2, EffectTriggerType::ON_CASTER_TURN_END, $caster);

        $this->runProcessEffects($caster, $target);

        $pivot = $target->effects()->first()->effect_data;
        $this->assertSame(1, $pivot->duration);
    }
}
