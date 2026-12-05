# API Covoiturage (Laravel 13 & Sanctum)

Mini-projet API REST développé avec **Laravel 13**, **SQLite** et **Laravel Sanctum**.

## Modèles et relations
- `User` (`hasMany` `Trajet`)
- `Ville` (`hasMany` `Trajet`)
- `Trajet` (`belongsTo` `User`, `belongsTo` `Ville`, `belongsToMany` `Option`)
- `Option` (`belongsToMany` `Trajet`)

## Endpoints principaux
- `POST /api/register`, `POST /api/login`, `POST /api/logout`, `GET /api/user`
- `GET /api/villes`, `GET /api/villes/{id}`
- `GET /api/options`, `GET /api/options/{id}`
- `GET /api/trajets` (filtre exact disponible : `?ville=<slug>`), `GET /api/trajets/{id}`
- `POST /api/trajets`, `PUT/PATCH /api/trajets/{id}`, `DELETE /api/trajets/{id}` (protégés par `auth:sanctum` et `TrajetPolicy` : propriétaire uniquement)

## Installation et tests
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test