FROM php:8.4-cli

# Installer les extensions PHP requises par Laravel 13, Filament 5 et MySQL
RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libicu-dev libpng-dev libjpeg-dev libfreetype6-dev libonig-dev libxml2-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql intl zip gd mbstring xml bcmath opcache \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Installer Composer et Node.js 22
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN curl -fsSL https://nodesource.com | bash - \
    && apt-get install -y nodejs \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

WORKDIR /app
COPY . .

# Installer les dépendances et compiler les fichiers CSS/JS
RUN composer install --optimize-autoloader --no-interaction --no-dev
RUN npm ci && php artisan wayfinder:generate && npm run build

EXPOSE 8080

CMD php artisan migrate --force && php artisan config:cache && php artisan route:cache && php artisan view:cache && php artisan serve --host=0.0.0.0 --port=8080
