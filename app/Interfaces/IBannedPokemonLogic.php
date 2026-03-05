<?php

namespace App\Interfaces;

interface IBannedPokemonLogic
{
    public function getAll(): array;
    public function add(string $name): array;
    public function remove(int $id): bool;
}