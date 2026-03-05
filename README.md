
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