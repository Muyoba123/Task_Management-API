# Task Management API Documentation

## 1. Setup Instructions
### Prerequisites
- PHP 8.2+
- Composer
- MySQL

### Installation
1. Clone the repository
2. Install dependencies:
   ```bash
   composer install
   ```
3. Copy `.env.example` to `.env`:
   ```bash
   cp .env.example .env
   ```
4. Configure your `.env` file with database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=task_manager
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. Generate application key:
   ```bash
   php artisan key:generate
   ```
6. Run migrations and seeders:
   ```bash
   php artisan migrate --seed
   ```
7. Start the server:
   ```bash
   php artisan serve
   ```

## 2. Database Structure

### Users Table
- `id`: PK
- `name`: string
- `email`: string
- `password`: string
- `role`: enum('admin', 'employee')

### Projects Table
- `id`: PK
- `name`: string
- `description`: text

### Tasks Table
- `id`: PK
- `project_id`: FK -> projects.id
- `assigned_to`: FK -> users.id (nullable)
- `name`: string
- `description`: text
- `status`: enum('pending', 'completed')

### Project_User Table (Pivot)
- `project_id`: FK -> projects.id
- `user_id`: FK -> users.id

## 3. API Endpoints

### Authentication
- **Register**: `POST /api/register`
  ```json
  { "name": "User", "email": "user@example.com", "password": "password", "password_confirmation": "password", "role": "admin" }
  ```
- **Login**: `POST /api/login`
  ```json
  { "email": "user@example.com", "password": "password" }
  ```
- **Logout**: `POST /api/logout` (Auth required)

### Projects (Admin Only)
- **List Projects**: `GET /api/projects`
- **Create Project**: `POST /api/projects`
- **Show Project**: `GET /api/projects/{id}`
- **Update Project**: `PUT /api/projects/{id}`
- **Delete Project**: `DELETE /api/projects/{id}`
- **Assign Employee**: `POST /api/projects/{id}/assign-employee`
  ```json
  { "user_id": 1 }
  ```
- **Remove Employee**: `DELETE /api/projects/{id}/remove-employee/{user_id}`
- **Get Progress**: `GET /api/projects/{id}/progress`

### Tasks (Admin Only)
- **List Tasks**: `GET /api/tasks`
- **Create Task**: `POST /api/tasks`
  ```json
  { "project_id": 1, "name": "Task 1", "assigned_to": 2 }
  ```
- **Show Task**: `GET /api/tasks/{id}`
- **Update Task**: `PUT /api/tasks/{id}`
- **Delete Task**: `DELETE /api/tasks/{id}`

### Employee Features
- **My Tasks**: `GET /api/my-tasks`
- **My Projects**: `GET /api/my-projects`
- **Complete Task**: `PATCH /api/tasks/{id}/complete`

## 4. Testing
A Postman collection is included in `postman_collection.json`. Import it into Postman to test all endpoints.

**Default Test Users (Seed):**
- **Admin**: `admin@example.com` / `password`
- **Employee**: `employee@example.com` / `password`
