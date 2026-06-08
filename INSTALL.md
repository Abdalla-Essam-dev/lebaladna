# Lebaladna - Installation & Setup Guide

A comprehensive step-by-step guide to install and set up Lebaladna Survey Management System.

## Table of Contents

1. [Prerequisites](#prerequisites)
2. [Installation Steps](#installation-steps)
3. [Configuration](#configuration)
4. [Database Setup](#database-setup)
5. [Web Server Setup](#web-server-setup)
6. [Troubleshooting](#troubleshooting)
7. [Post-Installation](#post-installation)

---

## Prerequisites

### System Requirements

- **Operating System**: Windows, macOS, or Linux
- **PHP**: 8.0 or higher
- **MySQL**: 5.7 or higher (8.0+ recommended)
- **Web Server**: Apache 2.4+, Nginx, or PHP built-in server
- **RAM**: 512 MB minimum
- **Disk Space**: 100 MB minimum
- **Browser**: Modern browser with JavaScript enabled

### Required PHP Extensions

Ensure these PHP extensions are enabled:

```bash
# Check installed extensions
php -m

# Required extensions:
- pdo (PHP Data Objects)
- pdo_mysql (MySQL PDO driver)
- json (JSON support)
- mbstring (Multibyte string functions)
- filter (Input filtering)
- session (Session support)
- openssl (Secure connections)
```

### Software Installation

#### Windows

**PHP Installation:**
1. Download from [php.net](https://www.php.net/downloads)
2. Extract to `C:\php` or `C:\Program Files\PHP`
3. Add to System PATH (Environment Variables)
4. Configure `php.ini`

**MySQL Installation:**
1. Download from [mysql.com](https://dev.mysql.com/downloads/mysql/)
2. Run installer and follow setup wizard
3. Configure MySQL as Windows service

**Apache Installation:**
1. Download from [Apache Lounge](https://www.apachelounge.com/)
2. Extract and configure
3. Or use XAMPP/WAMP for bundled setup

#### macOS

```bash
# Using Homebrew (recommended)
brew install php@8.1
brew install mysql
brew install httpd

# Or use Docker
docker pull php:8.1-apache
docker pull mysql:8.0
```

#### Linux (Ubuntu/Debian)

```bash
# Update package manager
sudo apt update && sudo apt upgrade

# Install PHP
sudo apt install php8.1 php8.1-pdo php8.1-mysql php8.1-json php8.1-mbstring

# Install MySQL
sudo apt install mysql-server

# Install Apache
sudo apt install apache2 libapache2-mod-php8.1
```

---

## Installation Steps

### Step 1: Clone Repository

```bash
# Navigate to your web root
cd /var/www/html          # Linux/macOS
cd C:\xampp\htdocs        # Windows (XAMPP)

# Clone the repository
git clone https://github.com/yourusername/lebaladna.git
cd lebaladna

# Or download and extract ZIP
# Unzip lebaladna.zip
# cd lebaladna
```

### Step 2: Set Folder Permissions

**Linux/macOS:**
```bash
# Set proper permissions
sudo chmod -R 755 .
sudo chmod -R 755 uploads/
sudo chmod -R 755 exports/
sudo chmod -R 755 views/

# Set ownership (replace www-data with your web server user)
sudo chown -R www-data:www-data .
```

**Windows:**
```powershell
# Run PowerShell as Administrator
icacls "C:\path\to\lebaladna" /grant "IIS_IUSRS:F" /T
icacls "C:\path\to\lebaladna\uploads" /grant "IIS_IUSRS:F" /T
icacls "C:\path\to\lebaladna\exports" /grant "IIS_IUSRS:F" /T
```

### Step 3: Create Directories (if missing)

```bash
mkdir -p uploads
mkdir -p exports
mkdir -p logs

# Create .gitkeep files to preserve directories in git
touch uploads/.gitkeep
touch exports/.gitkeep
```

---

## Configuration

### Step 1: Update config/config.php

Edit `config/config.php` with your settings:

```php
<?php
// Database Configuration
define('DB_HOST',    'localhost');      // Your database server
define('DB_NAME',    'lebaladna_db');   // Database name
define('DB_USER',    'root');           // Database username
define('DB_PASS',    'password');       // Database password
define('DB_CHARSET', 'utf8mb4');        // Character set

// Application Configuration
define('APP_NAME',    'Lebaladna Survey Helper');
define('APP_URL',     'http://localhost/lebaladna'); // Your app URL
define('APP_VERSION', '1.0.0');

// Session Configuration
define('SESSION_LIFETIME', 3600);       // 1 hour in seconds

// File Upload Configuration
define('UPLOAD_DIR',    __DIR__ . '/../uploads/');
define('EXPORT_DIR',    __DIR__ . '/../exports/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB

// Timezone
date_default_timezone_set('Africa/Cairo'); // Change to your timezone
```

### Step 2: Create MySQL Database

**Option A: Using MySQL Command Line**

```bash
# Connect to MySQL
mysql -u root -p

# Create database
CREATE DATABASE lebaladna_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'lebaladna'@'localhost' IDENTIFIED BY 'strong_password';
GRANT ALL PRIVILEGES ON lebaladna_db.* TO 'lebaladna'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# Import schema
mysql -u lebaladna -p lebaladna_db < database/schema.sql
```

**Option B: Using phpMyAdmin**

1. Open phpMyAdmin (usually at `http://localhost/phpmyadmin`)
2. Click "New" to create new database
3. Name: `lebaladna_db`
4. Collation: `utf8mb4_unicode_ci`
5. Click "Create"
6. Go to "Import" tab
7. Choose `database/schema.sql`
8. Click "Go"

**Option C: Using MySQL Workbench**

1. Open MySQL Workbench
2. Click "File" → "New Query Tab"
3. Copy content of `database/schema.sql`
4. Execute the script
5. Refresh to see the database

### Step 3: Verify Database Connection

Create a test file `test-db.php`:

```php
<?php
require_once 'config/config.php';
require_once 'config/database.php';

try {
    $db = Database::getInstance();
    echo "✓ Database connection successful!";
    
    // Test query
    $result = $db->query("SELECT COUNT(*) as user_count FROM users")->fetch();
    echo "<br>Users in database: " . $result['user_count'];
} catch (Exception $e) {
    echo "✗ Connection failed: " . $e->getMessage();
}
?>
```

---

## Web Server Setup

### Apache (with .htaccess)

**Enable mod_rewrite:**

```bash
# Ubuntu/Debian
sudo a2enmod rewrite

# Restart Apache
sudo systemctl restart apache2
```

**Configure Virtual Host:**

```apache
<VirtualHost *:80>
    ServerName lebaladna.local
    ServerAlias www.lebaladna.local
    
    DocumentRoot /var/www/html/lebaladna
    
    <Directory /var/www/html/lebaladna>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    <FilesMatch \.php$>
        SetHandler "proxy:unix:/run/php/php8.1-fpm.sock|fcgi://localhost"
    </FilesMatch>
    
    # Security headers
    Header set X-Content-Type-Options "nosniff"
    Header set X-Frame-Options "SAMEORIGIN"
    Header set X-XSS-Protection "1; mode=block"
    
    ErrorLog ${APACHE_LOG_DIR}/lebaladna-error.log
    CustomLog ${APACHE_LOG_DIR}/lebaladna-access.log combined
</VirtualHost>
```

**Update /etc/hosts (Linux/macOS):**

```bash
sudo nano /etc/hosts

# Add line:
127.0.0.1   lebaladna.local
```

### Nginx Configuration

```nginx
server {
    listen 80;
    server_name lebaladna.local www.lebaladna.local;
    
    root /var/www/html/lebaladna;
    index index.php;
    
    # Rewrite rules
    location / {
        try_files $uri $uri/ /index.php?$args;
    }
    
    # PHP handling
    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }
    
    # Security
    add_header X-Content-Type-Options "nosniff";
    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-XSS-Protection "1; mode=block";
    
    # Deny access to sensitive files
    location ~ /\. {
        deny all;
    }
}
```

### PHP Built-in Server (Development Only)

```bash
# Navigate to project directory
cd /path/to/lebaladna

# Start server
php -S localhost:8000

# Access at http://localhost:8000
```

---

## Troubleshooting

### Common Issues & Solutions

#### 1. "Database Connection Failed"

**Symptoms:** Error when accessing application

**Solutions:**
```bash
# Check MySQL is running
sudo systemctl status mysql

# Verify credentials in config.php
mysql -u root -p -e "SELECT 1"

# Check database exists
mysql -u root -p -e "SHOW DATABASES LIKE 'lebaladna_db'"

# Check user has privileges
mysql -u root -p -e "SHOW GRANTS FOR 'lebaladna'@'localhost'"
```

#### 2. "Permission Denied" on uploads/exports

**Symptoms:** Cannot upload files or save exports

**Solutions:**
```bash
# Check and fix permissions
chmod -R 755 uploads/
chmod -R 755 exports/

# Fix ownership
sudo chown -R www-data:www-data uploads/
sudo chown -R www-data:www-data exports/
```

#### 3. 404 Errors on Admin Panel

**Symptoms:** Pages return 404 Not Found

**Solutions:**
```bash
# Apache - Enable mod_rewrite
sudo a2enmod rewrite
sudo systemctl restart apache2

# Verify .htaccess exists and is readable
ls -la .htaccess
cat .htaccess

# Check AllowOverride is set to All
```

#### 4. Session Not Working

**Symptoms:** Logged out immediately, session errors

**Solutions:**
```bash
# Check session save path is writable
php -r "echo ini_get('session.save_path');"
ls -la /var/lib/php/sessions/

# Clear PHP sessions
sudo rm /var/lib/php/sessions/sess_*

# Restart PHP-FPM
sudo systemctl restart php8.1-fpm
```

#### 5. CSRF Token Invalid

**Symptoms:** Form submission fails with CSRF error

**Solutions:**
- Clear browser cookies
- Restart session
- Check `session.cookie_httponly` is enabled in php.ini
- Verify CSRF token generation in functions.php

#### 6. White Screen of Death

**Symptoms:** Blank page with no error

**Solutions:**
```bash
# Enable error display (development only)
php -r "echo ini_get('display_errors');"
ini_set('display_errors', '1');
error_reporting(E_ALL);

# Check error logs
tail -f /var/log/php-fpm.log
tail -f /var/log/apache2/error.log

# Check file permissions
ls -la index.php
chmod 644 index.php
```

---

## Post-Installation

### Step 1: Access the Application

Navigate to your configured URL:
- Local: `http://localhost/lebaladna`
- Or: `http://lebaladna.local` (if configured)

### Step 2: Create First Admin User

1. Visit registration page: `/register.php`
2. Create an account
3. The first user should be promoted to Admin
4. Or modify database directly:

```sql
UPDATE users SET role = 'admin' WHERE email = 'your@email.com';
```

### Step 3: Initial Configuration

1. Login as Admin
2. Go to Admin Dashboard
3. Update system settings
4. Configure application preferences
5. Set up user roles and permissions

### Step 4: Security Hardening

```bash
# Disable test file
rm test-db.php

# Set restrictive permissions on config
chmod 640 config/config.php
chmod 640 config/database.php

# Ensure proper PHP settings in php.ini
display_errors = Off
log_errors = On
session.cookie_httponly = 1
session.cookie_secure = 1
session.use_strict_mode = 1
```

### Step 5: Backup Configuration

```bash
# Create backup
cp -r lebaladna lebaladna-backup-$(date +%Y%m%d)

# Backup database
mysqldump -u lebaladna -p lebaladna_db > backup-$(date +%Y%m%d).sql
```

### Step 6: Set Up Scheduled Backups (Linux)

```bash
# Edit crontab
crontab -e

# Add backup job (daily at 2 AM)
0 2 * * * mysqldump -u lebaladna -p'password' lebaladna_db > /backup/db-$(date +\%Y\%m\%d).sql
```

---

## Verification Checklist

- [ ] PHP version is 8.0+
- [ ] MySQL is running and accessible
- [ ] Database `lebaladna_db` exists
- [ ] All required PHP extensions are loaded
- [ ] File permissions are set correctly (755 for directories, 644 for files)
- [ ] Web server is running and accessible
- [ ] `.htaccess` is in place and `mod_rewrite` is enabled
- [ ] `config/config.php` has correct credentials
- [ ] Application loads without errors
- [ ] Database connection test passes
- [ ] File uploads work properly
- [ ] Session management works
- [ ] Can create user account
- [ ] Can login successfully

---

## Next Steps

1. **Read Documentation**: Check [README.md](README.md)
2. **Configure Roles**: Set up user roles and permissions
3. **Create First Survey**: Test the survey creation workflow
4. **Enable HTTPS**: Set up SSL certificate for production
5. **Set Up Backups**: Configure automatic database backups
6. **Monitor Logs**: Watch error and access logs
7. **Customize Theme**: Update colors and branding
8. **Configure Email**: Set up email notifications (future feature)

---

## Support

Need help? Check the following resources:

- 📖 [Main README](README.md)
- 🔒 [Security Guidelines](SECURITY.md)
- 🤝 [Contributing Guide](CONTRIBUTING.md)
- 🐛 [Report Issues](https://github.com/yourusername/lebaladna/issues)

---

Happy surveying! 🎉
