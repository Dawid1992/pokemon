<?php

namespace App\Logic;

use App\Repositories\BannedPokemonRepository;
use App\Interfaces\IBannedPokemonLogic;

class BannedPokemonLogic implements IBannedPokemonLogic
{
    public function __construct(private BannedPokemonRepository $repository) {}

    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function add(string $name): array
    {
        return $this->repository->add(strtolower($name));
    }

    public function remove(int $id): bool
    {
        return $this->repository->remove($id);
    }
}