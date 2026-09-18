# Rental Mobil Barokah

Aplikasi web rental mobil berbasis Laravel dengan PostgreSQL database.

## Fitur

- 🚗 **Manajemen Mobil**: CRUD lengkap untuk data mobil
- 👤 **Admin Panel**: Dashboard khusus untuk admin
- 🔐 **Sistem Keamanan**: Authentication, rate limiting, input sanitization
- 📊 **Database PostgreSQL**: Menggunakan PostgreSQL via Docker
- 🎨 **UI Modern**: Interface dengan Tailwind CSS
- ⭐ **Sistem Review**: User bisa memberikan review mobil

## Tech Stack

- **Backend**: Laravel 11
- **Database**: PostgreSQL 15 (via Docker)
- **Frontend**: Blade Templates + Tailwind CSS
- **Authentication**: Custom Admin Authentication
- **Security**: CSRF Protection, Rate Limiting, Input Sanitization

## Installation

### Prerequisites

- PHP 8.2+
- Composer
- Node.js & NPM
- Docker (untuk PostgreSQL)

### Setup Lokal

1. **Clone repository**
```bash
git clone https://github.com/japamaulana/rental-mobil.git
cd rental-mobil
```

2. **Install dependencies**
```bash
composer install
npm install
```

3. **Setup environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Setup PostgreSQL dengan Docker**
```bash
docker run --name rental-mobil-postgres \
  -e POSTGRES_DB=rental_mobil_db \
  -e POSTGRES_USER=rental_user \
  -e POSTGRES_PASSWORD=rental_password \
  -p 5432:5432 \
  -d postgres:15
```

5. **Update .env untuk PostgreSQL**
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=rental_mobil_db
DB_USERNAME=rental_user
DB_PASSWORD=rental_password
```

6. **Run migrations dan seeders**
```bash
php artisan migrate
php artisan db:seed
```

7. **Start development server**
```bash
php artisan serve
npm run dev
```

8. **Access aplikasi**
- Public: `http://localhost:8000`
- Admin Login: `http://localhost:8000/secret-admin-login`
- Admin Credentials: `admin` / `admin123`

## Project Structure

```
├── app/
│   ├── Http/Controllers/    # Controllers (Admin, Home)
│   ├── Http/Middleware/     # Custom middleware (Admin, Sanitize, Security)
│   └── Models/              # Eloquent models (Car, Admin, Review)
├── config/                  # Laravel configuration
├── database/
│   ├── migrations/         # Database migrations
│   └── seeders/            # Database seeders
├── resources/views/        # Blade templates
│   ├── admin/             # Admin panel views
│   ├── layouts/           # Layout templates
│   └── sections/          # Page sections
├── routes/                # Route definitions
│   ├── admin.php          # Admin routes
│   └── web.php            # Public routes
└── storage/               # Storage files (logs, uploads)
```

## Security Features

- ✅ CSRF Protection
- ✅ Rate Limiting (Admin login: 5 attempts/min)
- ✅ Input Sanitization (HTML tags removal)
- ✅ SQL Injection Protection (Eloquent ORM)
- ✅ XSS Protection
- ✅ Security Headers
- ✅ Admin Authentication Middleware

## Admin Access

**URL**: `/secret-admin-login`
**Default Credentials**:
- Username: `admin`
- Password: `admin123`

> ⚠️ **Important**: Change default admin credentials in production!

## Database Schema

### Tables:
- `users` - User accounts
- `admins` - Admin accounts
- `cars` - Car inventory
- `reviews` - Car reviews
- `cache` - Application cache
- `jobs` - Background jobs
- `sessions` - User sessions

## Development

### Available Commands:

```bash
# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Clear cache
php artisan cache:clear
php artisan view:clear

# Check PostgreSQL container
docker ps | grep rental-mobil-postgres

# Connect to PostgreSQL
docker exec -it rental-mobil-postgres psql -U rental_user -d rental_mobil_db
```

## Deployment

Untuk deployment ke production:

1. Set environment variables di platform deployment
2. Change `APP_DEBUG=false` di `.env`
3. Use strong admin credentials
4. Configure HTTPS
5. Setup database backups

Lihat [SECURITY.md](SECURITY.md) untuk detail keamanan deployment.

## Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Open a Pull Request

## License

This project is open-sourced software licensed under the MIT license.

## Author

Japa Maulana

## Acknowledgments

- Laravel Framework
- Tailwind CSS
- PostgreSQL
- Docker