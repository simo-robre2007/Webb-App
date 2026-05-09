FROM php:8.2-cli-alpine

# Pacchetti di sistema necessari per Composer (curl, unzip, git)
RUN apk add --no-cache curl unzip git

# Estensione mysqli per parlare con il DB
RUN docker-php-ext-install mysqli

# Installa Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

WORKDIR /app

# Prima copio composer.json e installo le dipendenze (PHPMailer)
# Cosi' Docker mette in cache questo passaggio finche' composer.json non cambia
COPY composer.json composer.lock* ./
RUN composer install --no-dev --optimize-autoloader --no-scripts --no-interaction

# Poi copio tutto il resto del progetto
COPY . .

CMD php -S 0.0.0.0:$PORT
