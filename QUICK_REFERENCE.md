# Quick Reference Card

## 🚀 Quick Setup (Copy & Paste)

```bash
# Install dependencies
composer install && npm install

# Setup environment
copy .env.example .env
php artisan key:generate

# Configure database in .env, then:
php artisan migrate --seed

# Compile assets and start
npm run dev
php artisan serve
```

**Access**: http://localhost:8000/tasks

**Login**: admin@example.com / password

---

## 📋 Common Commands

### Development
```bash
php artisan serve              # Start dev server
npm run dev                    # Compile assets (watch mode)
php artisan migrate:fresh --seed  # Reset database
```

### Testing
```bash
php artisan test               # Run all tests
php artisan test --filter TaskTest  # Specific test
```

### Cache Management
```bash
php artisan cache:clear        # Clear cache
php artisan config:clear       # Clear config
php artisan view:clear         # Clear views
```

### Code Quality
```bash
./vendor/bin/pint              # Format code
```

---

## 🌐 Routes Quick Reference

### Web Routes
| URL | Method | Action |
|-----|--------|--------|
| `/tasks` | GET | List tasks |
| `/tasks/create` | GET | Create form |
| `/tasks` | POST | Store task |
| `/tasks/{id}` | GET | Show task |
| `/tasks/{id}/edit` | GET | Edit form |
| `/tasks/{id}` | PUT | Update task |
| `/tasks/{id}` | DELETE | Delete task |
| `/tasks/{id}/complete` | POST | Complete task |

### API Routes
| URL | Method | Action |
|-----|--------|--------|
| `/api/tasks` | GET | List tasks (JSON) |
| `/api/tasks` | POST | Create task (JSON) |
| `/api/tasks/{id}` | GET | Get task (JSON) |
| `/api/tasks/{id}` | PUT | Update task (JSON) |
| `/api/tasks/{id}` | DELETE | Delete task (JSON) |
| `/api/tasks/{id}/complete` | POST | Complete (JSON) |

---

## 📊 Database Schema

### Tasks Table
```sql
id                  BIGINT (PK)
user_id             BIGINT (FK -> users.id)
title               VARCHAR(255)
description         TEXT
status              ENUM(pending, in_progress, completed)
priority            ENUM(low, medium, high)
due_date            TIMESTAMP (nullable)
completed_at        TIMESTAMP (nullable)
created_at          TIMESTAMP
updated_at          TIMESTAMP
```

---

## 🧪 Testing Examples

### Feature Test
```php
public function test_can_create_task()
{
    $response = $this->post('/tasks', [
        'title' => 'Test Task',
        'status' => 'pending',
        'priority' => 'high'
    ]);
    
    $response->assertRedirect();
    $this->assertDatabaseHas('tasks', ['title' => 'Test Task']);
}
```

### API Test
```php
public function test_can_get_tasks_via_api()
{
    $response = $this->getJson('/api/tasks');
    
    $response->assertStatus(200)
             ->assertJsonStructure(['success', 'data']);
}
```

---

## 🔌 API Usage Examples

### cURL Examples

**Get All Tasks**
```bash
curl http://localhost:8000/api/tasks
```

**Create Task**
```bash
curl -X POST http://localhost:8000/api/tasks \
  -H "Content-Type: application/json" \
  -d '{
    "title": "New Task",
    "description": "Task details",
    "status": "pending",
    "priority": "high",
    "due_date": "2024-12-31"
  }'
```

**Update Task**
```bash
curl -X PUT http://localhost:8000/api/tasks/1 \
  -H "Content-Type: application/json" \
  -d '{"status": "completed"}'
```

**Delete Task**
```bash
curl -X DELETE http://localhost:8000/api/tasks/1
```

**Filter Tasks**
```bash
curl "http://localhost:8000/api/tasks?status=pending&priority=high"
```

---

## 🎨 Model Usage Examples

### Create Task
```php
$task = Task::create([
    'user_id' => 1,
    'title' => 'New Task',
    'status' => 'pending',
    'priority' => 'high',
]);
```

### Query with Scopes
```php
// Get active tasks
$tasks = Task::active()->get();

// Get completed tasks
$tasks = Task::completed()->get();

// Get high priority tasks
$tasks = Task::priority('high')->get();
```

### With Relationships
```php
// Load user relationship
$task = Task::with('user')->find(1);

// Get user's tasks
$tasks = $user->tasks;
```

---

## 📝 Validation Rules

### Task Creation/Update
```php
'title' => 'required|string|max:255'
'description' => 'nullable|string'
'status' => 'required|in:pending,in_progress,completed'
'priority' => 'required|in:low,medium,high'
'due_date' => 'nullable|date|after:today'
```

---

## 🎯 Factory Usage

### Generate Test Data
```php
// Create single task
$task = Task::factory()->create();

// Create multiple tasks
$tasks = Task::factory()->count(10)->create();

// Create with specific state
$task = Task::factory()->pending()->create();
$task = Task::factory()->completed()->create();
$task = Task::factory()->highPriority()->create();

// Create for specific user
$task = Task::factory()->create(['user_id' => $user->id]);
```

---

## 🔧 Artisan Commands

### Generate Components
```bash
php artisan make:model Task -mcr      # Model + Migration + Controller + Resource
php artisan make:controller TaskController --resource
php artisan make:migration create_tasks_table
php artisan make:factory TaskFactory
php artisan make:seeder TaskSeeder
php artisan make:test TaskTest
```

### Database
```bash
php artisan migrate                   # Run migrations
php artisan migrate:rollback          # Rollback last batch
php artisan migrate:fresh             # Drop all & re-run
php artisan migrate:fresh --seed      # Fresh + seed
php artisan db:seed                   # Run seeders
php artisan db:seed --class=TaskSeeder  # Specific seeder
```

---

## 📦 File Locations

```
Controllers:     app/Http/Controllers/TaskController.php
API Controller:  app/Http/Controllers/Api/TaskController.php
Model:           app/Models/Task.php
Migration:       database/migrations/*_create_tasks_table.php
Factory:         database/factories/TaskFactory.php
Seeder:          database/seeders/TaskSeeder.php
Views:           resources/views/tasks/
Routes (Web):    routes/web.php
Routes (API):    routes/api.php
Tests:           tests/Feature/TaskTest.php
CSS:             resources/css/app.css
```

---

## 🐛 Troubleshooting

### Common Issues

**Database connection error**
```bash
# Check .env database credentials
# Ensure database exists
php artisan migrate:status
```

**Permission denied**
```bash
chmod -R 775 storage bootstrap/cache
```

**Assets not loading**
```bash
npm run dev
# or
npm run build
```

**Class not found**
```bash
composer dump-autoload
```

**Route not found**
```bash
php artisan route:clear
php artisan route:list
```

---

## 📚 Documentation Files

- **README.md** - Project overview & quick start
- **SETUP_GUIDE.md** - Detailed installation guide
- **API_DOCUMENTATION.md** - Complete API reference
- **PROJECT_REVIEW.md** - Initial project analysis
- **COMPLETION_SUMMARY.md** - What was built
- **QUICK_REFERENCE.md** - This file

---

## ✅ Verification Checklist

After setup, verify:
- [ ] Server runs: `php artisan serve`
- [ ] Database connected: `php artisan migrate:status`
- [ ] Assets compiled: Check http://localhost:8000
- [ ] Tasks page loads: http://localhost:8000/tasks
- [ ] Can create task
- [ ] API responds: `curl http://localhost:8000/api/tasks`
- [ ] Tests pass: `php artisan test`

---

## 🎓 Learning Resources

- Laravel Docs: https://laravel.com/docs
- Eloquent ORM: https://laravel.com/docs/eloquent
- Blade Templates: https://laravel.com/docs/blade
- Testing: https://laravel.com/docs/testing
- API Resources: https://laravel.com/docs/eloquent-resources
