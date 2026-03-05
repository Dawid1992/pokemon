# Pokemon API

REST API do pobierania danych z [PokeAPI](https://pokeapi.co/) z możliwością zarządzania customowymi pokemonami oraz listą zbanowanych.

## Wymagania

- PHP 8.1+
- Composer
- PostgreSQL

## Instalacja

```bash
git clone <repo>
cd <projekt>
composer install
cp .env.example .env
php artisan key:generate
```

Uzupełnij `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5433
DB_DATABASE=pokemon_db
DB_USERNAME=postgres
DB_PASSWORD=postgres

APP_SECRET_KEY=kP8rYn9xM2vT4qJ6bC5W
```

Uruchom migracje i serwer:

```bash
php artisan migrate
php artisan serve
```

## Autoryzacja

Chronione endpointy wymagają nagłówka:

```
X-SUPER-SECRET-KEY: kP8rYn9xM2vT4qJ6bC5W
```

## Endpointy

### Pokemony

| Metoda | Endpoint | Opis | Autoryzacja |
|--------|----------|------|-------------|
| GET | `/api/info` | Lista pokemonów | Nie |
| GET | `/api/info/{name}` | Szczegóły pokemona | Nie |
| POST | `/api/info` | Dodaj customowego pokemona | Tak |
| DELETE | `/api/info/{name}` | Usuń customowego pokemona | Tak |

#### Parametry GET `/api/info`

| Parametr | Domyślnie | Opis |
|----------|-----------|------|
| `limit` | 20 | Liczba wyników |
| `offset` | 0 | Przesunięcie |

#### Body POST `/api/info`

```json
{
    "name": "nazwa-pokemona",
    "data": {
        "type": "fire",
        "hp": 100
    }
}
```

### Zbanowani

| Metoda | Endpoint | Opis | Autoryzacja |
|--------|----------|------|-------------|
| GET | `/api/banned` | Lista zbanowanych | Tak |
| POST | `/api/banned` | Dodaj do bana | Tak |
| DELETE | `/api/banned/{id}` | Usuń z bana | Tak |

#### Body POST `/api/banned`

```json
{
    "name": "nazwa-pokemona"
}
```

## Przykłady

```bash
# Lista pokemonów
curl http://localhost:8000/api/info?limit=5

# Szczegóły pokemona
curl http://localhost:8000/api/info/pikachu

# Dodaj customowego pokemona
curl -X POST http://localhost:8000/api/info \
  -H "Content-Type: application/json" \
  -H "X-SUPER-SECRET-KEY: kP8rYn9xM2vT4qJ6bC5W" \
  -d '{"name": "custom-pokemon", "data": {"type": "fire", "hp": 100}}'

# Dodaj do bana
curl -X POST http://localhost:8000/api/banned \
  -H "Content-Type: application/json" \
  -H "X-SUPER-SECRET-KEY: kP8rYn9xM2vT4qJ6bC5W" \
  -d '{"name": "pikachu"}'

# Usuń z bana
curl -X DELETE http://localhost:8000/api/banned/1 \
  -H "X-SUPER-SECRET-KEY: kP8rYn9xM2vT4qJ6bC5W"
```
