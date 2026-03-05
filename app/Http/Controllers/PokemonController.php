<?php

namespace App\Http\Controllers;

use App\Interfaces\IPokemonLogic;
use App\Messages\PokemonMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Requests\PokemonRequest;

class PokemonController extends Controller
{
    public function __construct(private IPokemonLogic $logic) {}

    public function index(Request $request): JsonResponse
    {
        $limit = $request->query('limit', 20);
        $offset = $request->query('offset', 0);

        $pokemons = $this->logic->getList($limit, $offset);

        if (empty($pokemons))
        {
            return response()->json(['message' => PokemonMessage::notFound()], 404);
        }

        return response()->json($pokemons);
    }

    public function show(string $name): JsonResponse
    {
        $pokemon = $this->logic->getByName($name);

        if (isset($pokemon['banned']))
        {
            return response()->json(['message' => PokemonMessage::banned()], 403);
        }

        if (empty($pokemon))
        {
            return response()->json(['message' => PokemonMessage::notFound()], 404);
        }

        return response()->json($pokemon);
    }

    public function add(PokemonRequest $request): JsonResponse
    {
        $pokemon = $this->logic->addCustom($request->name, $request->data);

        return response()->json($pokemon, 201);
    }

    public function remove(string $name): JsonResponse
    {
        $removed = $this->logic->remove($name);

        if (!$removed)
        {
            return response()->json(['message' => PokemonMessage::notFound()], 404);
        }

        return response()->json(null, 204);
    }
}