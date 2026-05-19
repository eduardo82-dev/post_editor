# PostEditor — PHP Блог

Блог с категориями и статьями на чистом PHP 8.4, MySQL, Smarty, SCSS.

## Требования

- Docker и Docker Compose

## Запуск

```bash
# 1. Поднять контейнеры
docker compose up -d --build

# 2. Установить PHP-зависимости
docker exec post_editor-php-1 composer install --working-dir=/var/www

# 3. Заполнить базу тестовыми данными
docker exec post_editor-php-1 php /var/www/database/seed.php

# 4. Скомпилировать стили
docker exec post_editor-node-1 npx sass assets/scss/main.scss public/css/style.css
```

Открыть [http://localhost:8080](http://localhost:8080)

## Страницы

- `/` — главная (категории с 3 последними статьями)
- `/category/{id}` — страница категории (сортировка, пагинация)
- `/article/{id}` — страница статьи (полный контент, похожие статьи)

## Стек

- PHP 8.4
- MySQL 8
- Smarty 5
- SCSS (Dart Sass через Node.js)
- Nginx + PHP-FPM
- Docker
