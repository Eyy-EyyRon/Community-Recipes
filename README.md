# Community Recipes — Laravel JSON:API

This repository is a Laravel-based backend for a community recipe sharing platform. It exposes JSON:API-compliant endpoints for managing recipes, tags, ratings, media uploads, and includes search powered by Laravel Scout + Meilisearch.

This `README.md` consolidates the project purpose, quick start, key structure, and pointers for developers. Other top-level documentation files have been consolidated here to keep the repo tidy.

## Quick overview

- Framework: Laravel (app/ contains the code)
- API style: JSON:API (routes and controllers under `routes/api.php` and `app/Http/Controllers/JsonApi`)
- Search: Laravel Scout + Meilisearch
- Media: Spatie Media Library
- Auth: Laravel Sanctum

## Quick start (development)

1. Clone the repository and enter the directory:

   ```bash
   git clone <repository-url>
   cd "Community Recipes"
   ```

2. Install PHP & JS dependencies:

   ```bash
   composer install
   npm install
   ```

3. Copy env and generate key:

   ```bash
   cp .env.example .env  # (PowerShell: Copy-Item .env.example .env)
   php artisan key:generate
   ```

4. Configure `.env` (database, Meilisearch credentials). Example entries:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=community_recipes
   DB_USERNAME=your_username
   DB_PASSWORD=your_password

   SCOUT_DRIVER=meilisearch
   MEILISEARCH_HOST=http://127.0.0.1:7700
   MEILISEARCH_KEY=your_master_key
   ```

5. Run migrations and (optionally) seeders:

   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. (Optional) Import searchable models into Meilisearch:

   ```bash
   php artisan scout:import "App\Models\Recipe"
   ```

7. Build frontend assets (if modifying JS/CSS):

   ```bash
   npm run dev
   ```

8. Run the app locally:

   ```bash
   php artisan serve
   ```

## What this system contains (key locations)

- `app/Models` — Eloquent models (Recipe, Tag, Rating, User)
- `app/Http/Controllers/JsonApi/V1` — JSON:API controllers for v1 of the API
- `routes/api.php` — API route definitions
- `database/migrations` — schema for users, recipes, tags, ratings, pivot tables
- `resources/js` and `resources/css` — front-end assets (if used)
- `tests` — PHPUnit tests (Feature and Unit)

## Important concepts

- Recipes include rich nutrition fields (calories, protein, carbs, fat, fiber, sugar, sodium).
- The API follows JSON:API formats for resources and relationships.
- Moderation flows: recipes have `is_published` and `is_approved` (with approver references).
- Search uses Meilisearch for fast search-as-you-type and filtering.
- Media uploads are handled via Spatie Media Library with collections (images, gallery).

## Running tests

Run the test suite with:

   ```bash
   php artisan test
   ```

## Developer notes

- Routes: inspect `routes/api.php` to see versioning and route groups (e.g., `/api/v1`).
- Models: check `app/Models/Recipe.php` and relationships with Tag and Rating.
- To add new searchable fields, update the model's Scout configuration and re-import indexes.

## Packages of interest

- Laravel Scout + Meilisearch — full-text search
- Spatie Media Library — media handling and conversions
- CloudCreativity / Laravel JSON:API (or similar package) — JSON:API support
- Laravel Sanctum — API authentication

## Contributing

If you plan to contribute, please:

1. Fork the repository.
2. Create a feature branch.
3. Run tests and linters locally.
4. Open a pull request with a clear description.

---

Note: I consolidated the top-level documentation into this single `README.md` and removed the other top-level docs to keep the repo tidy. If you'd prefer a different layout (e.g., docs/ folder) or to restore any removed doc, tell me which and I will revert or move it.
