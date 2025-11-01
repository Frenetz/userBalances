## Задание "Создание REST API"

### Стек технологий
1. Laravel
2. PostgreSQL
3. Nginx
4. Docker

### Инструкция по развертыванию проекта
1. Склонировать проект и перейти в него
```bash
    git clone git@github.com:Frenetz/userBalances.git
    cd userBalances
```
2. Указать конфигурацию в файле .env (DB)
3. Запустить Docker-контейнеры
```bash
    docker-compose up -d --build
```
5. Выполнить миграции
```bash
    docker exec -it app php artisan migrate
```
6. Заполните БД тестовыми данными
```bash
    docker exec -it app php artisan db:seed
```
7. Выполнение тестов производится командой
```bash
    docker exec -it app php artisan test
```
