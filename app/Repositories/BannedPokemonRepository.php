<?php

namespace App\Repositories;

use App\Models\BannedPokemon;

class BannedPokemonRepository
{
    public function getAll(): array
    {
        return BannedPokemon::all()->toArray();
    }

    public function add(string $name): array
    {
        return BannedPokemon::create(['name' => $name])->toArray();
    }

    public function remove(int $id): bool
    {
        $banned = BannedPokemon::find($id);

        if (!$banned) {
            return false;
        }

        return $banned->delete();
    }

    public function isBanned(string $name): bool
    {
        return BannedPokemon::where('name', $name)->exists();
    }
}