# Laravel Task Manager

A complete task management application built with Laravel 9, featuring CRUD operations, RESTful API, filtering, and a modern UI.

## Features

- ✅ **Complete CRUD Operations** - Create, Read, Update, Delete tasks
- 🎯 **Task Management** - Organize tasks with status, priority, and due dates
- 🔍 **Advanced Filtering** - Filter by status, priority, and search by title
- 🎨 **Modern UI** - Beautiful gradient design with responsive layout
- 🚀 **RESTful API** - Full API support for external integrations
- ✔️ **Task Completion** - Mark tasks as completed with timestamps
- 📊 **Task Relationships** - Tasks linked to users
- 🧪 **Comprehensive Tests** - Feature tests for web and API endpoints
- 🌱 **Database Seeding** - Sample data for quick testing

## Tech Stack

- **Backend**: Laravel 9.x
- **PHP**: 8.0+
- **Database**: MySQL/PostgreSQL
- **Frontend**: Blade Templates, Vite
- **Styling**: Custom CSS with modern design
- **Testing**: PHPUnit

## Quick Start

### Prerequisites

- PHP >= 8.0.2
- Composer
- Node.js & npm
- MySQL or PostgreSQL

### Installation

1. **Clone the repository**
```bash
git clone <repository-url>
cd quickstart
```

2. **Install dependencies**
```bash
composer install
npm install
```

3. **Setup environment**
```bash
copy .env.example .env
php artisan key:generate
```

4. **Configure database** in `.env`
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_tasks
DB_USERNAME=root
DB_PASSWORD=your_password
```

5. **Run migrations and seed**
```bash
php artisan migrate --seed
```

6. **Compile assets**
```bash
npm run dev
```

7. **Start server**
```bash
php artisan serve
```

Visit: `http://localhost:8000`

## Default Credentials

After seeding:
- **Email**: admin@example.com
- **Password**: password

## Project Structure

```
app/
├── Http/Controllers/
│   ├── TaskController.php          # Web routes controller
│   └── Api/TaskController.php      # API controller
├── Models/
│   ├── Task.php                    # Task model
│   └── User.php                    # User model
database/
├── migrations/
│   └── create_tasks_table.php      # Tasks table migration
├── factories/
│   └── TaskFactory.php             # Task factory for testing
└── seeders/
    └── TaskSeeder.php              # Sample data seeder
resources/
├── views/
│   ├── layouts/app.blade.php       # Main layout
│   └── tasks/                      # Task views
│       ├── index.blade.php
│       ├── create.blade.php
│       ├── edit.blade.php
│       └── show.blade.php
└── css/app.css                     # Custom styles
routes/
├── web.php                         # Web routes
└── api.php                         # API routes
tests/
├── Feature/
│   ├── TaskTest.php                # Web feature tests
│   └── TaskApiTest.php             # API tests
```

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/tasks` | List all tasks |
| POST | `/api/tasks` | Create new task |
| GET | `/api/tasks/{id}` | Get single task |
| PUT | `/api/tasks/{id}` | Update task |
| DELETE | `/api/tasks/{id}` | Delete task |
| POST | `/api/tasks/{id}/complete` | Mark as completed |

**Query Parameters:**
- `status` - Filter by status (pending, in_progress, completed)
- `priority` - Filter by priority (low, medium, high)
- `search` - Search by title

See [API_DOCUMENTATION.md](API_DOCUMENTATION.md) for detailed API documentation.

## Web Routes

- `/` - Welcome page
- `/tasks` - List all tasks
- `/tasks/create` - Create task form
- `/tasks/{id}` - View task details
- `/tasks/{id}/edit` - Edit task form

## Task Properties

- **Title** - Task name (required)
- **Description** - Detailed description (optional)
- **Status** - pending, in_progress, completed (required)
- **Priority** - low, medium, high (required)
- **Due Date** - Target completion date (optional)
- **Completed At** - Auto-set when marked complete

## Testing

Run all tests:
```bash
php artisan test
```

Run specific test suite:
```bash
php artisan test --filter TaskTest
php artisan test --filter TaskApiTest
```

## Docker & Deployment

### Quick Docker Start

```bash
# Local development with Docker Compose
docker-compose up -d

# Access at http://localhost:8080
```

### Build and Push to ACR

```bash
# Build image
docker build -t laravel-task-manager:latest .

# Tag for ACR
docker tag laravel-task-manager:latest yourregistry.azurecr.io/laravel-task-manager:latest

# Push to ACR
docker push yourregistry.azurecr.io/laravel-task-manager:latest
```

### Azure Pipeline

The project includes a complete Azure DevOps pipeline:
- Automated testing
- Docker image building
- Push to Azure Container Registry
- Deployment to Azure

See [DOCKER_QUICK_START.md](DOCKER_QUICK_START.md) for quick commands.

## Documentation

- [SETUP_GUIDE.md](SETUP_GUIDE.md) - Detailed setup instructions
- [API_DOCUMENTATION.md](API_DOCUMENTATION.md) - Complete API reference
- [PROJECT_REVIEW.md](PROJECT_REVIEW.md) - Project analysis and recommendations
- [DOCKER_DEPLOYMENT.md](DOCKER_DEPLOYMENT.md) - Docker and Azure deployment guide
- [PIPELINE_SETUP.md](PIPELINE_SETUP.md) - Azure DevOps pipeline configuration
- [DOCKER_QUICK_START.md](DOCKER_QUICK_START.md) - Quick reference for Docker commands

## Development

### Code Style
```bash
./vendor/bin/pint
```

### Clear Cache
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

### Generate New Components
```bash
php artisan make:model ModelName -mcr
php artisan make:controller ControllerName
php artisan make:migration create_table_name
```

## Production Deployment

1. **Optimize application**
```bash
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build
```

2. **Set environment**
```env
APP_ENV=production
APP_DEBUG=false
```

3. **Set permissions**
```bash
chmod -R 755 storage bootstrap/cache
```

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For detailed setup instructions, see [SETUP_GUIDE.md](SETUP_GUIDE.md)

For API usage, see [API_DOCUMENTATION.md](API_DOCUMENTATION.md)
