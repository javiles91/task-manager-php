# TaskFlow — Vanilla PHP Task Manager

A portfolio-grade task manager built with **pure vanilla PHP** — no frameworks, no Composer, no dependencies. Just PHP, JSON file storage, and clean architecture.

## Features

- ✅ User registration & login (session-based auth)
- ✅ Password hashing with `password_hash()` / `password_verify()`
- ✅ Full CRUD for tasks (create, read, update, delete)
- ✅ Task fields: title, description, status, priority, due date, attachment
- ✅ File uploads with validation (type + size)
- ✅ Status filtering (pending / in-progress / done)
- ✅ REST API with Bearer token authentication
- ✅ MVC-like folder structure
- ✅ JSON file storage (no database required)
- ✅ Custom router with regex-based URL matching
- ✅ Overdue task detection

---

## Requirements

- PHP 8.1+
- Apache with `mod_rewrite` enabled (or any server with URL rewriting)

---

## Setup

1. **Clone / extract** the project into your web server root (e.g. `htdocs/taskflow`).

2. **Ensure the `storage/` folder is writable:**
   ```bash
   chmod -R 775 storage/
   ```

3. **Enable `mod_rewrite`** (Apache):
   ```bash
   sudo a2enmod rewrite
   sudo systemctl restart apache2
   ```

4. **Set your `DocumentRoot`** to the `public/` folder, or access via:
   ```
   http://localhost/taskflow/public/
   ```

5. **Visit** `http://localhost/taskflow/public/register` to create your first account.

---

## Folder Structure

```
taskflow/
├── public/              # Web root — point your server here
│   ├── index.php        # Front controller (all requests go here)
│   └── .htaccess
├── src/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── TaskController.php
│   │   └── ApiController.php
│   ├── Models/
│   │   ├── User.php
│   │   └── Task.php
│   ├── Views/
│   │   ├── auth/        login.php, register.php
│   │   ├── tasks/       index.php, create.php, edit.php
│   │   ├── layout.php
│   │   └── layout_end.php
│   └── Core/
│       ├── Router.php
│       ├── Request.php
│       └── Storage.php
├── storage/
│   ├── users.json
│   ├── tasks.json
│   └── uploads/
├── config.php
└── .htaccess
```

---

## REST API

All API endpoints return JSON. Authenticate using your **API token** (shown after registering — stored in `users.json`).

### Auth Header
```
Authorization: Bearer YOUR_API_TOKEN
```

### Endpoints

| Method | URL | Description |
|--------|-----|-------------|
| GET | `/api/tasks` | List all your tasks |
| GET | `/api/tasks/{id}` | Get a single task |
| POST | `/api/tasks` | Create a task |
| PUT | `/api/tasks/{id}` | Update a task |
| DELETE | `/api/tasks/{id}` | Delete a task |

### Filter by status
```
GET /api/tasks?status=pending
GET /api/tasks?status=in-progress
GET /api/tasks?status=done
```

### Create task (POST body — JSON)
```json
{
  "title": "My Task",
  "description": "Details here",
  "status": "pending",
  "priority": "high",
  "due_date": "2025-12-31"
}
```

### Example with curl
```bash
# List tasks
curl -H "Authorization: Bearer YOUR_TOKEN" http://localhost/taskflow/public/api/tasks

# Create task
curl -X POST \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"title":"Buy groceries","priority":"low"}' \
  http://localhost/taskflow/public/api/tasks

# Update task
curl -X PUT \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"status":"done"}' \
  http://localhost/taskflow/public/api/tasks/TASK_ID

# Delete task
curl -X DELETE \
  -H "Authorization: Bearer YOUR_TOKEN" \
  http://localhost/taskflow/public/api/tasks/TASK_ID
```

---

## Key PHP Concepts Demonstrated

| Concept | Where |
|---------|-------|
| Custom router with regex | `src/Core/Router.php` |
| Front controller pattern | `public/index.php` |
| MVC separation | `Controllers/`, `Models/`, `Views/` |
| Session auth | `AuthController.php` |
| `password_hash` / `password_verify` | `User.php` |
| JSON file storage | `Storage.php`, `User.php`, `Task.php` |
| File upload validation | `TaskController.php` |
| REST API + Bearer tokens | `ApiController.php` |
| Method override (PUT/DELETE via POST) | `Router.php` |
| `htmlspecialchars` XSS protection | All views |
| PHP 8.1 arrow functions & match | Models |

---

## Retrieve Your API Token

After registering, open `storage/users.json` and copy the `api_token` field for your user. In a real app you'd expose this via a profile page.
