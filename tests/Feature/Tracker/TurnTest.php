<?php

namespace Tests\Feature\Tracker;

use App\Enums\CreatureType;
use App\Enums\UserRole;
use App\Models\Creature;
use App\Models\MainList;
use App\Models\User;
use App\Services\Tracker\TurnService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TurnTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        MainList::create(['round_number' => 1]);

        /** @var User $master */
        $master = User::factory()->create(['role' => UserRole::MASTER]);

        $this->actingAs($master);
    }

    private function makeCreature(string $name, int $initiative, bool $isActive = false, string $type = CreatureType::PLAYER): Creature
    {
        return Creature::create([
            'name'       => $name,
            'type'       => $type,
            'initiative' => $initiative,
            'is_active'  => $isActive,
        ]);
    }

    public function test_next_turn_moves_active_to_next_creature(): void
    {
        $a = $this->makeCreature('A', 20, true);
        $b = $this->makeCreature('B', 10);

        Livewire::test('tracker-comp')->call('nextTurn');

        $this->assertFalse($a->fresh()->is_active);
        $this->assertTrue($b->fresh()->is_active);
    }

    public function test_next_turn_activates_first_creature_when_none_is_active(): void
    {
        $a = $this->makeCreature('A', 20);
        $b = $this->makeCreature('B', 10);

        app(TurnService::class)->nextTurn();

        $this->assertTrue($a->fresh()->is_active);
        $this->assertFalse($b->fresh()->is_active);
    }

    public function test_next_turn_increases_round_when_wrapping_to_first(): void
    {
        $a = $this->makeCreature('A', 20, true);
        $b = $this->makeCreature('B', 10);

        Livewire::test('tracker-comp')->call('nextTurn'); // A -> B
        $this->assertSame(1, MainList::first()->round_number);

        Livewire::test('tracker-comp')->call('nextTurn'); // B -> A
        $this->assertSame(2, MainList::first()->round_number);
    }

    public function test_next_turn_does_nothing_on_empty_list(): void
    {
        app(TurnService::class)->nextTurn();

        $this->assertSame(1, MainList::first()->round_number);
        $this->assertSame(0, Creature::count());
    }

    public function test_reset_order_activates_first_creature(): void
    {
        $a = $this->makeCreature('A', 20, true);
        $b = $this->makeCreature('B', 10);

        app(TurnService::class)->resetOrder();

        $this->assertTrue($a->fresh()->is_active);
        $this->assertFalse($b->fresh()->is_active);
        $this->assertSame(1, MainList::first()->round_number);
    }

    public function test_reset_order_does_nothing_on_empty_list(): void
    {
        app(TurnService::class)->resetOrder();

        $this->assertSame(1, MainList::first()->round_number);
    }
}
