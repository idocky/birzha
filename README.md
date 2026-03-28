Как поднять проект:

Копирование конфига
cp .env.example .env

docker-compose build
docker-compose up -d

внутри контейнера:

composer install
php artisan key:generate

php artisan migrate
php artisan db:seed

Проект доступен по
http://localhost:8000


Тесты реализованы
php artisan test

p.s. По правильному я бы бизнес логику вынес из контроллера в сервис, 
но в тз сказано "Реалізація логіки в контролері"

механизм версионирования реализовал через трейт модели HasVersioning
для удобного переиспользования для других сущностей

