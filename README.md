# Payslip API

A simple REST API built with Symfony 7 and PHP 8, designed to manage employees, companies, projects, and their relationships. 

## Requirements
- PHP 8+
- Docker & Docker Compose
- Symfony CLI
- Composer

## Run the project
```bash
docker-compose up -d

symfony console doctrine:migrations:migrate
```

Application will be available at: `http://127.0.0.1:8080`


## Database & Migrations

Create a new migration:

```bash
symfony console make:migration
```

Run migrations:
```bash
symfony console doctrine:migrations:migrate
```

## Useful commands

Check available routes:
```bash
symfony console debug:router
```
Clear cache:
```bash
symfony console cache:clear
```

## Tests

Run the test suite:
```bash
php bin/phpunit
```

## API Endpoints

Base URL: `http://127.0.0.1:8080`

### Employee

#### Get all employees

```http
GET /employee
```

#### Get employee projects
```http
GET /employee/{id}/projects
```

#### Create employee
```http
POST /employee
Content-Type: application/json
```

Example body:
```json
{
  "companyId": 1,
  "firstName": "John",
  "lastName": "Doe",
  "email": "john5@example.com",
  "position": "manager",
  "salary": 120000,
  "bonus": 10000,
  "insuranceAmount": 5000,
  "employmentStartDate": "2026-05-17",
  "projects": [
    {
      "projectId": 1,
      "role": "developer"
    },
    {
      "projectId": 2,
      "role": "manager"
    }
  ]
}
```

### Company

#### Get all companies
```http
GET /company
```
#### Create company
```http
POST /company
Content-Type: application/json
```


Example body:
```json
{
  "name": "Payslip"
}
```
### Project

#### Get all projects

```http
GET /project
```

#### Create project

```http
POST /project
Content-Type: application/json
```

Example body:
```json
{
  "name": "Email template refactor"
}
```