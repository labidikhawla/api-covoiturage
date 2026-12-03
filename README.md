# API Covoiturage (Laravel 13 & Sanctum)

Mini-projet API REST développé avec Laravel 13, SQLite et Laravel Sanctum.

## Modèles et relations
- `User` (`hasMany` `Trajet`)
- `Ville` (`hasMany` `Trajet`)
- `Trajet` (`belongsTo` `User`, `belongsTo` `Ville`, `belongsToMany` `Option`)
- `Option` (`belongsToMany` `Trajet`)

## Endpoints principaux
- `POST /api/register`, `POST /api/login`, `POST /api/logout`, `GET /api/user`
- `GET/POST /api/villes`, `GET /api/villes/{id}`
- `GET/POST /api/options`, `GET /api/options/{id}`
- `GET/POST /api/trajets`, `GET/PUT/DELETE /api/trajets/{id}`

## Installation et tests
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan test