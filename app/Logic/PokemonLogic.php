<?php

namespace App\Logic;

use App\Repositories\BannedPokemonRepository;
use App\Repositories\PokemonRepository;
use App\Services\PokeApiService;
use App\Interfaces\IPokemonLogic;

class PokemonLogic implements IPokemonLogic
{
    public function __construct(
        private PokeApiService $pokeApiService,
        private PokemonRepository $pokemonRepository,
        private BannedPokemonRepository $bannedPokemonRepository,
    ) {}

    public function getList(int $limit = 20, int $offset = 0): array
    {
        $customPokemons = $this->pokemonRepository->getCustomAll();

        $customCount = count($customPokemons);
        $apiLimit = max(0, $limit - $customCount);

        $pokemons = $apiLimit > 0
            ? $this->pokeApiService->getPokemonList($apiLimit, $offset)
            : ['results' => [], 'count' => 0];

        if (empty($pokemons))
        {
            $pokemons = ['results' => [], 'count' => 0];
        }

        $banned = $this->bannedPokemonRepository->getAll();
        $bannedNames = array_column($banned, 'name');

        $pokemons['results'] = array_values(
            array_filter(
                $pokemons['results'],
                fn($pokemon) => !in_array($pokemon['name'], $bannedNames)
            )
        );

        foreach ($customPokemons as $custom)
        {
            $pokemons['results'][] = [
                'name' => $custom['name'],
                'data' => $custom['data'],
                'is_custom' => true,
            ];
        }

        return $pokemons;
    }

    public function getByName(string $name): array
    {
        if ($this->bannedPokemonRepository->isBanned($name))
        {
            return ['banned' => true];
        }

        return $this->pokeApiService->getPokemon($name);
    }

    public function addCustom(string $name, array $data): array
    {
        return $this->pokemonRepository->add($name, $data, true)->toArray();
    }

    public function remove(string $name): bool
    {
        return $this->pokemonRepository->remove($name);
    }
}