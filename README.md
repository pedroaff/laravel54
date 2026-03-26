# Laravel API Project

Simple REST API built with Laravel 5.4, PHP 7.2, and Docker. All data is mocked (no database).

## Requirements

- Docker
- Docker Compose

## Setup

```bash
docker compose up --build -d
```

The API will be available at `http://localhost:8080`.

## API Endpoints

| Method | Endpoint                  | Description              |
|--------|---------------------------|--------------------------|
| GET    | /api/employees            | List all employees       |
| GET    | /api/employees/{id}       | Get employee by ID       |
| GET    | /api/positions            | List all positions       |
| GET    | /api/positions/{id}       | Get position by ID       |
| GET    | /api/departments          | List all departments     |
| GET    | /api/departments/{id}     | Get department by ID     |

## Running Tests

```bash
docker exec project-php-app-1 vendor/bin/phpunit
```

## Stop

```bash
docker compose down
```
