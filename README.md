1. Goal: Translation service with multi-locale storage, tagging, search, and fast JSON export.
2. Setup: copy .env, php artisan key:generate, set DB creds, composer install, php artisan migrate.
3. Auth: Sanctum tokens via POST /api/login; send Authorization: Bearer <token> (all routes are throttle:api + auth:sanctum).
4. Endpoints: GET/POST /api/translations (filters: tag, key, content, locale); GET /api/translations/{id}; PUT /api/translations/{id}; GET /api/export?locale=xx (cached).
5. Performance: export caches per-locale/all; LargeDatasetSeeder seeds ~120k translations; aim <200ms per endpoint and <500ms export.
6. Data model: translation_keys hold unique keys, translations store per-locale text, tags link via key_tags.
7. Docker: use the provided Dockerfile/docker-compose (nginx/php-fpm/db), then run migrations and hit the endpoints.
