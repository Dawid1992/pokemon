dodawanie do listy zbanowanych
curl -X POST http://localhost:8001/api/banned \
   -H "Accept: application/json" \
   -H "Content-Type: application/json" \
   -H "X-SUPER-SECRET-KEY: kP8rYn9xM2vT4qJ6bC5W" \
   -d '{"name": "bulbasaur"}'

usuwanie z listy
curl -X DELETE http://localhost:8001/api/banned/{id} \
   -H "X-SUPER-SECRET-KEY: kP8rYn9xM2vT4qJ6bC5W" \
   -H "Accept: application/json"

lista zbanwanych:
curl http://localhost:8001/api/banned \
   -H "Accept: application/json" \
   -H "X-SUPER-SECRET-KEY: kP8rYn9xM2vT4qJ6bC5W"


dodanie nowego pokemona

curl -X POST http://localhost:8001/api/info \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -H "X-SUPER-SECRET-KEY: kP8rYn9xM2vT4qJ6bC5W" \
  -d '{"name": "custom-pokemon", "data": {"type": "fire"}}'


APP_SECRET_KEY=kP8rYn9xM2vT4qJ6bC5W





1.
git clone <repo>
cd <projekt>
composer install

2.
cp .env.example .env
php artisan key:generate

3.
w .env dodać:

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5433
DB_DATABASE=pokemon_db
DB_USERNAME=postgres
DB_PASSWORD=postgres

APP_SECRET_KEY=kP8rYn9xM2vT4qJ6bC5W

4.
uruchomienie migracji:

php artisan migrate

5.
start servera:

php artisan serve

6.
endpointy


**Publiczne (`GET`):**
```
GET /api/info?limit=20&offset=0   - lista pokemonów
GET /api/info/{name}              - szczegóły pokemona
```

**Chronione `X-SUPER-SECRET-KEY` (`/api/info`):**
```
POST   /api/info          - dodaj customowego pokemona
DELETE /api/info/{name}   - usuń customowego pokemona
```

**Chronione `X-SUPER-SECRET-KEY` (`/api/banned`):**
```
GET    /api/banned        - lista zbanowanych
POST   /api/banned        - dodaj do bana
DELETE /api/banned/{id}   - usuń z bana