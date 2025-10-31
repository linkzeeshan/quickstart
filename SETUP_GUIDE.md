# Laravel Task Manager - Setup Guide

## Prerequisites

Before you begin, ensure you have the following installed:

- **PHP** >= 8.0.2
- **Composer** (PHP dependency manager)
- **Node.js** >= 14.x and npm
- **MySQL** or **PostgreSQL** database
- **Git** (optional, for version control)

## Installation Steps

### 1. Install PHP Dependencies

```bash
composer install
```

### 2. Install Node Dependencies

```bash
npm install
```

### 3. Environment Configuration

Copy the example environment file:

```bash
copy .env.example .env
```

Or on Unix/Mac:

```bash
cp .env.example .env
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Configure Database

Edit the `.env` file and update the database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_tasks
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 6. Create Database

Create a new database in MySQL:

```sql
CREATE DATABASE laravel_tasks;
```

### 7. Run Migrations

```bash
php artisan migrate
```

### 8. Seed Database (Optional)

To populate the database with sample data:

```bash
php artisan db:seed
```

This will create:
- 1 admin user (email: admin@example.com, password: password)
- 17 sample tasks with various statuses and priorities

### 9. Compile Frontend Assets

For development:

```bash
npm run dev
```

For production:

```bash
npm run build
```

### 10. Start Development Server

```bash
php artisan serve
```

The application will be available at: `http://localhost:8000`

## Quick Start Commands

Run all setup commands at once:

```bash
composer install && npm install && copy .env.example .env && php artisan key:generate && php artisan migrate --seed && npm run dev
```

Then in a separate terminal:

```bash
php artisan serve
```

## Default Credentials

After seeding, you can use these credentials:

- **Email**: admin@example.com
- **Password**: password

## Testing

Run the test suite:

```bash
php artisan test
```

Run specific test file:

```bash
php artisan test --filter TaskTest
```

## API Endpoints

The application includes RESTful API endpoints:

### Tasks API

- `GET /api/tasks` - List all tasks
- `POST /api/tasks` - Create a new task
- `GET /api/tasks/{id}` - Get a specific task
- `PUT /api/tasks/{id}` - Update a task
- `DELETE /api/tasks/{id}` - Delete a task
- `POST /api/tasks/{id}/complete` - Mark task as completed

### Query Parameters

- `status` - Filter by status (pending, in_progress, completed)
- `priority` - Filter by priority (low, medium, high)
- `search` - Search tasks by title

Example:
```
GET /api/tasks?status=pending&priority=high
```

## Web Routes

- `/` - Welcome page
- `/tasks` - List all tasks
- `/tasks/create` - Create new task form
- `/tasks/{id}` - View task details
- `/tasks/{id}/edit` - Edit task form

## Troubleshooting

### Permission Issues

If you encounter permission errors:

```bash
chmod -R 775 storage bootstrap/cache
```

On Windows, ensure the web server has write access to these directories.

### Clear Cache

If you make configuration changes:

```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

### Database Connection Issues

1. Verify MySQL service is running
2. Check database credentials in `.env`
3. Ensure the database exists
4. Test connection: `php artisan migrate:status`

### Node/NPM Issues

Clear npm cache and reinstall:

```bash
npm cache clean --force
rm -rf node_modules package-lock.json
npm install
```

## Production Deployment

### 1. Optimize Application

```bash
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build
```

### 2. Set Environment

Update `.env`:

```env
APP_ENV=production
APP_DEBUG=false
```

### 3. Set Permissions

```bash
chmod -R 755 storage bootstrap/cache
```

### 4. Configure Web Server

Point your web server document root to the `public` directory.

#### Apache

Create `.htaccess` in public directory (already included).

#### Nginx

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/project/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

## Additional Configuration

### Queue Workers (Optional)

If using queues, start a worker:

```bash
php artisan queue:work
```

### Task Scheduler (Optional)

Add to crontab:

```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

## Support

For issues or questions:
- Check Laravel documentation: https://laravel.com/docs
- Review error logs in `storage/logs/laravel.log`
