# School Management System - Installation Guide

This guide will walk you through the complete installation process of the School Management System.

## Prerequisites

Before you begin, ensure you have the following installed:

- **Web Server**: Apache (recommended) or Nginx
- **PHP**: Version 7.4 or higher
- **MySQL**: Version 5.7 or higher
- **PHP Extensions**:
  - PDO
  - PDO_MySQL
  - mysqli
  - mbstring
  - openssl

## Installation Methods

### Method 1: Using Laragon (Windows - Recommended)

#### Step 1: Install Laragon
1. Download Laragon from https://laragon.org/
2. Install Laragon with default settings
3. Start Laragon (All services should be running)

#### Step 2: Setup Project
1. Copy the entire `native` folder to `C:\laragon\www\`
2. The path should be: `C:\laragon\www\native\`

#### Step 3: Create Database
1. Right-click Laragon tray icon → MySQL → phpMyAdmin
2. Create a new database named `school_management`
3. Click on the database
4. Go to "Import" tab
5. Choose file: `C:\laragon\www\native\school_management_complete.sql`
6. Click "Go" to import

#### Step 4: Configure Database Connection
1. Open `C:\laragon\www\native\config\database.php`
2. Verify the settings (should work with defaults):
```php
private $host = "localhost";
private $db_name = "school_management";
private $username = "root";
private $password = "";
```

#### Step 5: Access the System
1. Open browser
2. Navigate to: `http://localhost/native`
3. Login with:
   - Email: `admin@school.com`
   - Password: `admin123`

---

### Method 2: Using XAMPP (Windows/Mac/Linux)

#### Step 1: Install XAMPP
1. Download XAMPP from https://www.apachefriends.org/
2. Install XAMPP
3. Start Apache and MySQL services

#### Step 2: Setup Project
1. Copy `native` folder to:
   - **Windows**: `C:\xampp\htdocs\`
   - **Mac/Linux**: `/Applications/XAMPP/htdocs/` or `/opt/lampp/htdocs/`

#### Step 3: Create Database
1. Open browser and go to: `http://localhost/phpmyadmin`
2. Click "New" to create database
3. Database name: `school_management`
4. Collation: `utf8mb4_general_ci`
5. Click "Create"
6. Select the database
7. Click "Import"
8. Choose `school_management_complete.sql` from the native folder
9. Click "Go"

#### Step 4: Configure Database
1. Open `config/database.php`
2. Update if needed (XAMPP defaults):
```php
private $host = "localhost";
private $db_name = "school_management";
private $username = "root";
private $password = ""; // Leave empty for XAMPP
```

#### Step 5: Access System
- URL: `http://localhost/native`
- Email: `admin@school.com`
- Password: `admin123`

---

### Method 3: Using Command Line (Linux/Mac)

#### Step 1: Install Requirements
```bash
# Ubuntu/Debian
sudo apt update
sudo apt install apache2 php php-mysql mysql-server

# macOS (using Homebrew)
brew install php mysql

# Start services
sudo systemctl start apache2
sudo systemctl start mysql
```

#### Step 2: Setup Project
```bash
# Clone or copy to web root
sudo cp -r native /var/www/html/

# Set permissions
sudo chown -R www-data:www-data /var/www/html/native
sudo chmod -R 755 /var/www/html/native
```

#### Step 3: Create Database
```bash
# Login to MySQL
mysql -u root -p

# Create database
CREATE DATABASE school_management;
exit;

# Import SQL file
mysql -u root -p school_management < /var/www/html/native/school_management_complete.sql
```

#### Step 4: Configure Apache (Optional)
Create virtual host `/etc/apache2/sites-available/school.conf`:
```apache
<VirtualHost *:80>
    ServerName school.local
    DocumentRoot /var/www/html/native
    
    <Directory /var/www/html/native>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/school_error.log
    CustomLog ${APACHE_LOG_DIR}/school_access.log combined
</VirtualHost>
```

Enable site:
```bash
sudo a2ensite school.conf
sudo systemctl reload apache2
```

Add to `/etc/hosts`:
```
127.0.0.1    school.local
```

#### Step 5: Access System
- URL: `http://localhost/native` or `http://school.local`

---

## Post-Installation Steps

### 1. Change Default Password
1. Login as admin
2. Go to Settings → User Management
3. Change the admin password

### 2. Setup Academic Year
1. Go to Settings → Academic Year
2. Add current academic year
3. Set start and end dates
4. Mark as active

### 3. Configure System
1. Add subjects (Classes → Subjects)
2. Add teachers (Teachers → Add Teacher)
3. Create classes (Classes → Add Class)
4. Configure fee types (Fees → Fee Types)

### 4. Add Data
1. Add students (Students → Add Student)
2. Enroll students in classes (Classes → Assign Students)
3. Start daily operations!

---

## Verification Checklist

After installation, verify the following:

- [ ] Login page loads without errors
- [ ] Can login with default credentials
- [ ] Dashboard displays correctly
- [ ] Can navigate all menu items
- [ ] Can add a test student
- [ ] Can add a test teacher
- [ ] Can mark attendance
- [ ] Database connection is working
- [ ] No PHP errors in browser console
- [ ] All pages load properly

---

## Common Installation Issues

### Issue 1: "Can't connect to database"
**Solution:**
- Verify MySQL is running
- Check database credentials in `config/database.php`
- Ensure database `school_management` exists
- Test MySQL connection independently

### Issue 2: "404 Not Found"
**Solution:**
- Verify project path is correct
- Check web server is running
- Ensure .htaccess is present (if using Apache)
- Enable mod_rewrite: `sudo a2enmod rewrite`

### Issue 3: "PDO Driver not found"
**Solution:**
```bash
# Install PDO MySQL extension
# Ubuntu/Debian
sudo apt install php-mysql

# Restart web server
sudo systemctl restart apache2
```

### Issue 4: "Permission denied"
**Solution:**
```bash
# Set correct permissions (Linux)
sudo chown -R www-data:www-data /var/www/html/native
sudo chmod -R 755 /var/www/html/native
```

### Issue 5: "Blank page after login"
**Solution:**
- Check PHP error logs
- Enable error display in `index.php`:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

---

## Advanced Configuration

### Using Different Port
If port 80 is occupied, configure Apache/Nginx to use different port:

**Apache** (`httpd.conf` or `apache2.conf`):
```apache
Listen 8080
```

**Access**: `http://localhost:8080/native`

### Database Optimization
For better performance with large datasets:

```sql
-- Add indexes (already included in SQL file)
ALTER TABLE students ADD INDEX idx_status (status);
ALTER TABLE attendance ADD INDEX idx_date (date);
ALTER TABLE fee_assignments ADD INDEX idx_status (status);
```

### Backup Setup
Create automated backups:

```bash
#!/bin/bash
# backup.sh
mysqldump -u root -p school_management > backup_$(date +%Y%m%d).sql
```

---

## Upgrading from Previous Version

If you have an older version:

1. **Backup your database**:
```bash
mysqldump -u root -p school_management > backup_old.sql
```

2. **Backup old files**:
```bash
cp -r native native_backup
```

3. **Install new version** following steps above

4. **Migrate data** (if needed)

---

## Security Recommendations

1. **Change default password immediately**
2. **Use strong passwords** for all accounts
3. **Keep PHP and MySQL updated**
4. **Enable HTTPS** in production
5. **Regular backups** of database
6. **Restrict database access** to localhost only
7. **Disable directory listing** in Apache
8. **Use environment variables** for sensitive data

---

## Next Steps

After successful installation:

1. Read the [User Manual](USER_MANUAL.md)
2. Watch the [Video Tutorials](#)
3. Explore the [FAQ](FAQ.md)
4. Join our [Community Forum](#)

---

## Support

If you encounter issues:

1. Check this guide thoroughly
2. Review error logs
3. Search existing issues on GitHub
4. Create a new issue with:
   - Error message
   - PHP version
   - MySQL version
   - Operating system
   - Steps to reproduce

---

**Installation complete! You're ready to manage your school efficiently! 🎉**
