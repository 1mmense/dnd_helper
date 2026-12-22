<?php

namespace App\Services\Tracker;

use App\Models\Creature;
use Illuminate\Support\Collection;

class InitiativeService
{
    public function getOrderedCreatures(): Collection
    {
        return Creature::with(['effects' => function ($query) {
            $query->orderBy('creature_effect.created_at', 'asc');
        }])
        ->orderByDesc('initiative')
        ->get();
    }
}
