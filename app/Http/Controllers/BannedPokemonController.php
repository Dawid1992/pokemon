<?php

namespace App\Http\Controllers;

use App\Interfaces\IBannedPokemonLogic;
use App\Messages\PokemonMessage;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\BannedPokemonRequest;

class BannedPokemonController extends Controller
{
    public function __construct(private IBannedPokemonLogic $logic) {}

    public function index(): JsonResponse
    {
        return response()->json($this->logic->getAll());
    }

    public function add(BannedPokemonRequest $request): JsonResponse
    {
        $this->logic->add($request->name);

        return response()->json(['message' => PokemonMessage::bannedAdded()], 201);
    }

    public function remove(int $id): JsonResponse
    {
        $removed = $this->logic->remove($id);

        if (!$removed)
        {
            return response()->json(['message' => PokemonMessage::notFound()], 404);
        }

        return response()->json(['message' => PokemonMessage::bannedRemoved()]);
    }
}