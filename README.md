# Install Sanctum + L5-Swagger
All set! I’ve bundled a complete Laravel API + Swagger starter pack for Brands, Categories, Products, and Variations.

## Prerequisites

```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\\Sanctum\\SanctumServiceProvider"
php artisan migrate
```

# Unzip & copy the contents (app/, routes/, database/, postman_collection.json, README.md) into your Laravel project root (overwrite when asked).
# Migrate & generate docs
```bash
php artisan migrate
php artisan l5-swagger:generate
php artisan serve
```

http://127.0.0.1:8000/api/documentation
