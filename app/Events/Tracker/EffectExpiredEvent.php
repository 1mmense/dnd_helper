<?php

namespace App\Events\Tracker;

use App\Models\Creature;
use App\Models\Effect;
use Illuminate\Foundation\Events\Dispatchable;

class EffectExpiredEvent
{
    use Dispatchable;

    public function __construct(
        public readonly Creature $creature,
        public readonly Effect $effect,
    ) {
    }
}
