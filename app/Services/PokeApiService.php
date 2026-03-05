<?php

namespace App\Services;

use App\Interfaces\ICacheService;
use Illuminate\Support\Facades\Http;

class PokeApiService
{
    private string $baseUrl = 'https://pokeapi.co/api/v2';

    public function __construct(private ICacheService $cache) {}

    public function getPokemon(string $name): array
    {
        return $this->cache->untilNoon("pokemon:{$name}", function () use ($name)
        {
            $response = Http::get("{$this->baseUrl}/pokemon/{$name}");

            return $response->failed() ? [] : $response->json();
        });
    }

    public function getPokemonList(int $limit = 20, int $offset = 0): array
    {
        return $this->cache->untilNoon("pokemon:list:{$limit}:{$offset}", function () use ($limit, $offset)
        {
            $response = Http::get("{$this->baseUrl}/pokemon", [
                'limit' => $limit,
                'offset' => $offset,
            ]);

            return $response->failed() ? [] : $response->json();
        });
    }
}