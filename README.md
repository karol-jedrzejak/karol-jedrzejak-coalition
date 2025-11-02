## Installation

1. Installing dependencies and setting up docker:
Firstly rename ".env.example" to ".env"

```
php artisan key:generate
npm install
composer install
docker compose up -d
```

2. Making migrations and seeding the database:

```
php artisan migrate
php artisan db:seed
```

3. Run the application:

```
npm run dev
php artisan serve
```

Created by Karol Jędrzejak