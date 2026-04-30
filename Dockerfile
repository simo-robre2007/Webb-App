FROM php:8.2-cli-alpine

# Installa l'estensione mysqli (necessaria per connettersi al DB MySQL)
RUN docker-php-ext-install mysqli

WORKDIR /app
COPY . .

CMD php -S 0.0.0.0:$PORT
