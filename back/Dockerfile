FROM php:8.2-cli

# Устанавливаем необходимые пакеты
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    && rm -rf /var/lib/apt/lists/*

# Устанавливаем Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Копируем composer файлы и устанавливаем зависимости
COPY composer.json composer.lock* /app/
RUN composer install --no-dev --optimize-autoloader

# Копируем остальной PHP-код
COPY . /app

# Команда запуска PHP встроенного сервера
CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]
