#  Company Reviews API

REST API для управления компаниями, пользователями и отзывами с системой рейтингов. Проект построен на Laravel 11 с полной Docker-контейнеризацией.


##  Технологии

- **Backend:** Laravel 11, PHP 8.2
- **Frontend:** Vanilla JavaScript, HTML5, CSS3
- **Database:** MySQL 8.0
- **Web Server:** Nginx
- **Containerization:** Docker, Docker Compose
- **API:** RESTful JSON API

## Установка и запуск

### Клонируйте репозиторий:
```
git clone https://github.com/Alex51210/Company-Reviews-API.git
cd my-first-api
```
### Настройте окружение:
```
cp .env.docker .env
```
### Запустите проект:
```
docker-compose up -d --build
```
### Настройте приложение:
```
docker-compose exec app php artisan key:generate 
docker-compose exec app php artisan migrate
```
### Проверьте работоспособность:
```
curl http://localhost:8080/api/health
```
## Доступ к приложению
1. Веб-интерфейс: http://localhost:8080/test-api
2. Health Check: http://localhost:8080/api/health

## API Документация
### Базовые endpoints
| Метод | Endpoint | Описание | Требуемые параметры |
|-------|----------|-----------|---------------------|
| GET | `/health` | Проверка работоспособности API | - |
| GET | `/test` | Тестовый endpoint | - |

### Основные ресурсы
| Ресурс | Endpoint | Операции |
|--------|----------|----------|
| Пользователи | `/users` | GET, POST, GET/{id}, PUT/{id}, DELETE/{id} |
| Компании | `/companies` | GET, POST, GET/{id}, PUT/{id}, DELETE/{id} |
| Комментарии | `/comments` | GET, POST, GET/{id}, PUT/{id}, DELETE/{id} |

### Дополнительные endpoints
| Метод | Endpoint | Описание |
|-------|----------|-----------|
| GET | `/companies/top-rated` | Топ-10 компаний по рейтингу |
| GET | `/companies/{id}/comments` | Комментарии компании |
| GET | `/companies/{id}/rating` | Рейтинг компании |

## Детальная документация API
### Получить всех пользователей
```
GET /api/users
```
### Создать пользователя
```
POST /api/users
Content-Type: multipart/form-data

{
  "first_name": "Иван",      // required, 3-40 символов
  "last_name": "Петров",     // required, 3-40 символов  
  "phone": "+79161234567",   // required, формат +7XXXXXXXXXX
  "avatar": file            // optional, PNG/JPG до 2MB
}
```
### Получить пользователя по ID
```
GET /api/users/{id}
```
### Обновить пользователя
```
PUT /api/users/{id}
Content-Type: multipart/form-data

{
  "first_name": "Новое Имя",  // optional
  "last_name": "Новая Фамилия", // optional
  "phone": "+79169876543",    // optional
  "avatar": file             // optional
}
```
### Удалить пользователя
```
DELETE /api/users/{id}
```
### Получить все компании
```
GET /api/companies
```
### Создать компанию
```
POST /api/companies
Content-Type: multipart/form-data

{
  "name": "Название компании",        // required, 3-40 символов
  "description": "Описание компании...", // required, 150-400 символов
  "logo": file                       // optional, PNG до 3MB
}
```
### Получить компанию по ID
```
GET /api/companies/{id}
```
### Получить комментарии компании
```
GET /api/companies/{id}/comments
```
### Получить рейтинг компании
```
GET /api/companies/{id}/rating
```
### Обновить компанию
```
PUT /api/companies/{id}
Content-Type: multipart/form-data

{
  "name": "Новое название",      // optional
  "description": "Новое описание...", // optional
  "logo": file                  // optional
}
```
### Удалить компанию
```
DELETE /api/companies/{id}
```
### Получить все комментарии
```
GET /api/comments
```
### Создать комментарий
```
POST /api/comments
Content-Type: application/json

{
  "user_id": 1,           // required, существующий ID пользователя
  "company_id": 1,        // required, существующий ID компании
  "content": "Текст комментария...", // required, 150-550 символов
  "rating": 8             // required, число от 1 до 10
}
```
### Получить комментарий по ID
```
GET /api/comments/{id}
```
### Обновить комментарий
```
PUT /api/comments/{id}
Content-Type: application/json

{
  "content": "Обновленный текст...", // optional
  "rating": 9                       // optional
}
```
### Удалить комментарий
```
DELETE /api/comments/{id}
```
