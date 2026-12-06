# IRONHIVE

Магазин электроинструментов на Laravel 13 + Livewire + Filament.

## Стек
- Laravel 13
- Livewire 4
- Filament 5
- Tailwind CSS
- MySQL
- Alpine.js (для мелкой интерактивности, идёт с Livewire)

## Установка

1. Клонируй репозиторий:
   git clone https://github.com/Arkann095/ironhive.git
   cd ironhive

2. Установи зависимости (Composer сам подтянет Livewire и Filament):
   composer install
   npm install

3. Скопируй .env и сгенерируй ключ:
   cp .env.example .env
   php artisan key:generate

4. Настрой БД в .env (DB_DATABASE, DB_USERNAME, DB_PASSWORD)

5. Запусти миграции и сидеры:
   php artisan migrate:fresh --seed

6. Создай символическую ссылку для картинок:
   php artisan storage:link

7. Собери фронтенд:
   npm run build

## Запуск

php artisan serve  
npm run dev (если нужна горячая перезагрузка)  
php artisan queue:work (для очередей)  
php artisan schedule:work (для планировщика)  

## Админ

- URL: /admin
- Email: admin@test.com
- Пароль: password

## Тесты

php artisan test

## Лицензия

MIT
