FROM php:8.2-cli-alpine

# Estensione mysqli per parlare con il DB
RUN docker-php-ext-install mysqli

WORKDIR /app
COPY . .

CMD php -S 0.0.0.0:$PORT
