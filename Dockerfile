FROM php:8.2-cli-alpine

# Estensione mysqli per parlare con il DB
RUN docker-php-ext-install mysqli

WORKDIR /app
COPY . .

# Alzo i limiti di upload (foto da telefono possono essere pesanti)
CMD php -d upload_max_filesize=10M -d post_max_size=40M -d memory_limit=128M -S 0.0.0.0:$PORT
