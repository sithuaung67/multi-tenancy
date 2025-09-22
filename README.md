# Tenant Leads + Media API (Single-DB Multi-tenancy)

Implements tenant scoping via middleware + repository/service pattern. Matches endpoints:

- `POST /api/leads` — Create lead under current tenant
- `GET /api/leads` — List leads (with media metadata + URL)
- `POST /api/leads/{lead}/media` — Upload files (jpg, png, pdf; ≤ 5 MB)
- `GET /api/media/{media}` — Safe download with tenant authorization

## Quick start
```bash
composer install
cp .env.example .env
php artisan key:generate

# Configure DB in .env
php artisan migrate --seed 

# Local storage link
php artisan storage:link

php artisan serve

## echo token this php artisan serve

## Api Doc
TOKEN=PUT_TOKEN_HERE

curl -X POST http://localhost:8000/api/leads \
 -H "Authorization: Bearer $TOKEN" \
 -H "Content-Type: application/json" \
 -d '{"name":"Acme","email":"acme@example.com","phone":"+1-555-0100"}'

curl -X GET http://localhost:8000/api/leads \
 -H "Authorization: Bearer $TOKEN"

curl -X POST http://localhost:8000/api/leads/1/media \
 -H "Authorization: Bearer $TOKEN" \
 -F "files[]=@/path/to/file.jpg"

curl -L -H "Authorization: Bearer $TOKEN" \
 http://localhost:8000/api/media/1 -o out.bin
