<?php

namespace App\Events\Tracker;

use Illuminate\Foundation\Events\Dispatchable;

class RoundResetEvent
{
    use Dispatchable;

    public function __construct(
        public readonly int $roundNumber,
    ) {
    }
}
