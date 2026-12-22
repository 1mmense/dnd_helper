<?php

namespace App\Events\Tracker;

use Illuminate\Foundation\Events\Dispatchable;

class RoundIncreasedEvent
{
    use Dispatchable;

    public function __construct(
        public readonly int $roundNumber,
    ) {
    }
}
