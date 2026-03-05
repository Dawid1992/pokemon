<?php

namespace App\Repositories;

use App\Models\Pokemon;

class PokemonRepository
{
    public function findByName(string $name): ?Pokemon
    {
        return Pokemon::where('name', $name)->first();
    }

    public function getCustomAll(): array
    {
        return Pokemon::where('is_custom', true)->get()->toArray();
    }

    public function add(string $name, array $data, bool $isCustom = false): Pokemon
    {
        return Pokemon::create([
            'name' => $name,
            'data' => $data,
            'is_custom' => $isCustom,
        ]);
    }

    public function existsByName(string $name): bool
    {
        return Pokemon::where('name', $name)->exists();
    }

    public function remove(string $name): bool
    {
        $pokemon = $this->findByName($name);

        if (!$pokemon)
        {
            return false;
        }

        return $pokemon->delete();
    }
}