# Deployment Guide - Panda Manager

## Pre-Deployment Checklist

### 1. Environment Configuration

Create a `.env` file in the root directory (or set environment variables on your server):

```env
APP_ENV=production
DB_HOST=localhost
DB_NAME=assignment_tracker
DB_USER=your_db_user
DB_PASS=your_secure_password
```

### 2. Database Setup

1. Create the database:
   ```sql
   CREATE DATABASE assignment_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. Import the schema:
   - Run `database.sql` in phpMyAdmin or MySQL command line
   - Or use the migration script if upgrading: `database_migration.sql`

3. Update database credentials in `config/database.php` or use environment variables

### 3. File Permissions

Set appropriate file permissions:

```bash
# Directories
chmod 755 config/
chmod 755 controllers/
chmod 755 models/
chmod 755 views/
chmod 755 public/
chmod 755 logs/

# Files
chmod 644 *.php
chmod 644 public/*.php
chmod 644 public/css/*.css
chmod 644 public/js/*.js

# Logs directory (writable)
chmod 777 logs/
```

### 4. Security Settings

- ✅ CSRF protection enabled
- ✅ Prepared statements for all queries
- ✅ Input sanitization
- ✅ Output escaping
- ✅ Session security configured
- ✅ Security headers set
- ✅ File upload validation

### 5. Server Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher (or MariaDB 10.2+)
- Apache with mod_rewrite enabled
- PDO MySQL extension

### 6. Apache Configuration

Ensure mod_rewrite is enabled:
```bash
sudo a2enmod rewrite
sudo service apache2 restart
```

### 7. Error Logging

The application logs errors to `logs/error.log`. Ensure:
- The `logs/` directory exists and is writable
- Log rotation is configured on your server

### 8. Production Settings

In `config/config.php`, ensure:
- `APP_ENV` is set to `'production'`
- Error display is disabled
- Error logging is enabled

### 9. Testing Checklist

Before going live, test:
- [ ] Database connection
- [ ] Create/Edit/Delete tasks
- [ ] Create/Edit/Delete courses
- [ ] Import/Export functionality
- [ ] Calendar display
- [ ] Analytics page
- [ ] Dark mode toggle
- [ ] Mobile responsiveness
- [ ] File upload security

### 10. Backup Strategy

- Regular database backups
- Backup `config/` directory
- Version control for code

## Post-Deployment

1. Monitor error logs: `logs/error.log`
2. Check Apache error logs
3. Monitor database performance
4. Set up automated backups
5. Configure SSL/HTTPS (recommended)

## Troubleshooting

### Database Connection Issues
- Verify credentials in `config/database.php`
- Check MySQL service is running
- Verify database exists

### 404 Errors
- Check `.htaccess` is working
- Verify mod_rewrite is enabled
- Check file permissions

### Permission Errors
- Verify `logs/` directory is writable
- Check file ownership

### Security Issues
- Review `.htaccess` files
- Verify security headers are set
- Check session configuration

