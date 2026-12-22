<?php

namespace App\Events\Tracker;

use App\Models\Creature;
use Illuminate\Foundation\Events\Dispatchable;

class TurnEndedEvent
{
    use Dispatchable;

    public function __construct(
        public readonly Creature $creature,
        public readonly int $roundNumber,
    ) {
    }
}
