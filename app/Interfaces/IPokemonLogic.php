<?php

namespace App\Interfaces;

interface IPokemonLogic
{
    public function getList(int $limit = 20, int $offset = 0): array;
    public function getByName(string $name): array;
    public function addCustom(string $name, array $data): array;
    public function remove(string $name): bool;
}