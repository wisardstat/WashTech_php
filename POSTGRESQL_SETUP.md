# PostgreSQL Setup Guide for WashTech

## 🐘 PostgreSQL Database Configuration

### 1. Install PostgreSQL (if not already installed)

#### Windows:
- Download from: https://www.postgresql.org/download/windows/
- Install with default settings
- Remember the password you set for the `postgres` user

#### Using Chocolatey:
```powershell
choco install postgresql
```

### 2. Create Database and User

Connect to PostgreSQL and create the database:

```sql
-- Connect to PostgreSQL as superuser
psql -U postgres

-- Create database
CREATE DATABASE washtech_db;

-- Create user (optional - you can use postgres user)
CREATE USER washtech_user WITH PASSWORD 'your_secure_password';

-- Grant privileges
GRANT ALL PRIVILEGES ON DATABASE washtech_db TO washtech_user;
```

### 3. Update .env File

Replace your current database configuration in `.env` with:

```env
# PostgreSQL Database Configuration
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=washtech_db
DB_USERNAME=postgres
DB_PASSWORD=your_actual_password

# Alternative: Use connection string
# DATABASE_URL=pgsql://postgres:your_password@127.0.0.1:5432/washtech_db
```

### 4. Test Connection

Run the setup script:
```bash
php setup_postgresql.php
```

### 5. Clear Config and Run Migrations

```bash
# Clear configuration cache
php artisan config:clear

# Run migrations
php artisan migrate

# Seed the database
php artisan db:seed
```

## 🔧 Connection String Formats

### Standard Format:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=washtech_db
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

### URL Format:
```env
DATABASE_URL=pgsql://username:password@host:port/database
```

### Examples:
```env
# Local development
DATABASE_URL=pgsql://postgres:password123@127.0.0.1:5432/washtech_db

# Production
DATABASE_URL=pgsql://washtech_user:secure_password@db.example.com:5432/washtech_prod

# With SSL
DATABASE_URL=pgsql://postgres:password@localhost:5432/washtech_db?sslmode=require
```

## 🚀 Quick Start Commands

```bash
# 1. Update .env with PostgreSQL settings
# 2. Clear config cache
php artisan config:clear

# 3. Test connection
php artisan tinker
>>> DB::connection()->getPdo();

# 4. Run migrations
php artisan migrate

# 5. Seed database
php artisan db:seed

# 6. Start server
php artisan serve
```

## 🔍 Troubleshooting

### Common Issues:

1. **Connection refused**: PostgreSQL server not running
   ```bash
   # Start PostgreSQL service
   net start postgresql-x64-14
   ```

2. **Authentication failed**: Wrong password
   - Check your .env file password
   - Reset postgres user password if needed

3. **Database does not exist**: Create the database
   ```sql
   CREATE DATABASE washtech_db;
   ```

4. **Permission denied**: Grant proper privileges
   ```sql
   GRANT ALL PRIVILEGES ON DATABASE washtech_db TO postgres;
   ```

## 📊 Database Schema

After running migrations, you'll have:
- `users` table
- `password_reset_tokens` table
- `failed_jobs` table
- `personal_access_tokens` table

## 🔐 Security Notes

- Change default postgres password
- Use environment variables for sensitive data
- Consider using a dedicated database user
- Enable SSL in production
