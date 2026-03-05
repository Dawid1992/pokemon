<?php

namespace App\Messages;

class PokemonMessage
{
    public static function notFound(): string { return __('Nie znaleziono pokemona.'); }
    public static function banned(): string { return __('Ten pokemon jest zakazany.'); }
    public static function bannedAdded(): string { return __('Pokemon został dodany do listy zakazanych.'); }
    public static function bannedRemoved(): string { return __('Pokemon został usunięty z listy zakazanych.'); }
}