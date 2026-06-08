# Lebaladna - Survey Management System

<div align="center">

**Lebaladna** (Our Country 🇪🇬) - An intelligent survey management platform designed for charitable foundations to collect, analyze, and manage community feedback efficiently.

[![PHP Version](https://img.shields.io/badge/PHP-8.0+-blue.svg)](https://www.php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.0+-orange.svg)](https://www.mysql.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![Status](https://img.shields.io/badge/Status-Active-brightgreen.svg)

[Features](#features) • [Tech Stack](#tech-stack) • [Installation](#installation) • [Usage](#usage) • [Database](#database) • [Project Structure](#project-structure) • [Security](#security)

</div>

---

## 🎯 Overview

**Lebaladna** is a comprehensive survey management system built with Object-Oriented PHP and MySQL. It empowers charitable foundations to design, distribute, and analyze surveys with ease. The platform supports multiple user roles (Admin, Member, Analyst) with role-based access control, enabling organizations to collect structured feedback from their communities effectively.

### Why Lebaladna?
- 📊 **Comprehensive Survey Building**: Create surveys with multiple question types
- 👥 **Multi-Role Support**: Admin, Member, and Analyst roles with distinct permissions
- 📈 **Advanced Analytics**: Real-time data visualization and analytics dashboard
- 🔒 **Security First**: CSRF protection, password hashing, prepared statements, XSS prevention
- 📱 **Responsive Design**: Works seamlessly on desktop, tablet, and mobile devices
- ⚙️ **Export Capabilities**: Export survey results and analytics reports to PDF
- 🎨 **Modern UI**: Clean, intuitive interface with dark theme design

---

## ✨ Features

### Core Features
- ✅ **User Authentication & Authorization**
  - Secure login/registration system
  - Password reset functionality
  - Session management with CSRF protection
  - Role-based access control (Admin, Member, Analyst)

- ✅ **Survey Management**
  - Create surveys with multiple question types
  - Support for 7+ question types (text, paragraph, multiple choice, checkbox, dropdown, number, date)
  - Save surveys as drafts
  - Template creation for reusable surveys
  - Schedule survey open/close dates
  - Track survey status (draft, active, closed, scheduled)

- ✅ **Survey Distribution**
  - Assign surveys to specific members
  - Track survey assignments
  - Collect responses with submission tracking

- ✅ **Response Management**
  - Collect member responses to surveys
  - Save responses as drafts or submit
  - Support for complex answer types (arrays, JSON)
  - Track response submission timestamps

- ✅ **Analytics & Reporting**
  - Real-time analytics dashboard
  - Data visualization with charts
  - Export survey results to PDF
  - Generate detailed analytics reports

- ✅ **User Management**
  - Admin user management interface
  - User activation/deactivation
  - Track user login history
  - View user profiles and activity logs

- ✅ **Activity Logging**
  - Comprehensive activity tracking
  - User action logging
  - Audit trail for compliance

---

## 🛠️ Tech Stack

| Technology | Purpose | Version |
|-----------|---------|---------|
| **PHP** | Backend Server Language | 8.0+ |
| **MySQL** | Relational Database | 8.0+ |
| **HTML5** | Markup Language | - |
| **CSS3** | Styling | - |
| **JavaScript** | Client-side Interactivity | ES6+ |
| **PDO** | Database Abstraction | - |
| **Chart.js** | Data Visualization | Latest |

### Architecture
- **Pattern**: Object-Oriented Programming (OOP)
- **Architecture**: MVC-inspired (Models, Controllers, Views)
- **Database**: Singleton Pattern for database connection
- **Security**: OWASP best practices

---

## 📋 Prerequisites

Before you begin, ensure you have the following installed:

- **PHP 8.0 or higher** - [Download](https://www.php.net/downloads)
- **MySQL 8.0 or higher** - [Download](https://dev.mysql.com/downloads/mysql/)
- **Apache 2.4+** (or any PHP-compatible web server)
- **Composer** (optional, for dependency management) - [Download](https://getcomposer.org/)
- **Git** - [Download](https://git-scm.com/)

### System Requirements
- Minimum 512 MB RAM
- 100 MB free disk space
- UTF-8 support in browser

---

## 📦 Installation

### Step 1: Clone the Repository

```bash
# Clone from GitHub
git clone https://github.com/yourusername/lebaladna.git

# Navigate to project directory
cd lebaladna
```

### Step 2: Create Database

```bash
# Using MySQL command line
mysql -u root -p < database/schema.sql

# Or manually import schema.sql through phpMyAdmin
```

### Step 3: Configure Environment

Edit `config/config.php` with your database credentials:

```php
define('DB_HOST',    'localhost');      // Your database host
define('DB_NAME',    'lebaladna_db');   // Database name
define('DB_USER',    'root');           // Database username
define('DB_PASS',    '');               // Database password
define('DB_CHARSET', 'utf8mb4');

define('APP_NAME',    'Lebaladna Survey Helper');
define('APP_URL',     'http://localhost/lebaladna'); // Your app URL
define('APP_VERSION', '1.0.0');

define('UPLOAD_DIR',  __DIR__ . '/../uploads/');
define('EXPORT_DIR',  __DIR__ . '/../exports/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
```

### Step 4: Set File Permissions

```bash
# Set write permissions for uploads and exports directories (Linux/Mac)
chmod -R 755 uploads/
chmod -R 755 exports/
chmod -R 755 views/
```

### Step 5: Configure Web Server

**For Apache** - Create `.htaccess` (already included):
```apache
RewriteEngine On
RewriteBase /lebaladna/
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php?$1 [L,QSA]
```

**For Nginx** - Add to server block:
```nginx
location / {
    try_files $uri $uri/ /index.php?$args;
}
```

### Step 6: Start Development Server

```bash
# For Apache users, access through:
http://localhost/lebaladna

# For PHP built-in server
php -S localhost:8000 -t . 

# Then visit:
http://localhost:8000
```

---

## 🚀 Usage Guide

### First Login

1. Navigate to the login page
2. The system is pre-configured - you may need to create your first admin user via registration
3. Default credentials (if provided):
   - Email: `admin@lebaladna.com`
   - Password: Configure this after registration

### User Roles & Permissions

#### 👨‍💼 **Admin Role**
Access: `/admin/dashboard.php`

| Feature | Description |
|---------|-------------|
| **Dashboard** | Overview of system statistics and recent activities |
| **Survey Management** | Create, edit, delete, and publish surveys |
| **User Management** | Manage user accounts, roles, and permissions |
| **Assignments** | Assign surveys to members |
| **Activity Logs** | View comprehensive activity audit trail |

**Admin Capabilities:**
```
✓ Create and manage surveys
✓ Create survey templates
✓ Assign surveys to members
✓ Manage user accounts
✓ View all responses
✓ Access activity logs
✓ System configuration
```

#### 👤 **Member Role**
Access: `/member/dashboard.php`

| Feature | Description |
|---------|-------------|
| **Dashboard** | Personal survey overview and status |
| **Available Surveys** | View assigned surveys |
| **Fill Survey** | Complete and submit survey responses |

**Member Capabilities:**
```
✓ View assigned surveys
✓ Fill survey responses
✓ Save responses as draft
✓ Submit completed surveys
✓ View personal submission history
```

#### 📊 **Analyst Role**
Access: `/analyst/dashboard.php`

| Feature | Description |
|---------|-------------|
| **Dashboard** | Analytics overview and statistics |
| **Analytics** | Detailed data analysis and visualization |
| **Export Reports** | Generate and export PDF reports |

**Analyst Capabilities:**
```
✓ View survey analytics
✓ Create data visualizations
✓ Generate PDF reports
✓ Export analytics data
✓ View response statistics
```

### Workflow Example

```
1. Admin creates a survey
   └─> Configures questions and options
       └─> Sets survey dates
           └─> Publishes survey

2. Admin assigns survey to members
   └─> Members receive notification
       └─> Members access and fill survey
           └─> Submit responses

3. Analyst reviews responses
   └─> Generates analytics
       └─> Creates visualizations
           └─> Exports reports
```

---

## 🗄️ Database Schema

### Core Tables

#### `users`
Stores user accounts and authentication data
```sql
id, name, email, password, role, phone, avatar, is_active, 
last_login, created_at, updated_at
```

#### `surveys`
Stores survey metadata and configuration
```sql
id, title, description, status, created_by, open_date, 
close_date, is_template, template_name, created_at, updated_at
```

#### `questions`
Stores survey questions with validation rules
```sql
id, survey_id, question_text, type, is_required, sort_order, 
validation, options, created_at
```

#### `survey_assignments`
Tracks survey-to-member assignments
```sql
id, survey_id, user_id, assigned_by, assigned_at
```

#### `responses`
Stores user responses to surveys
```sql
id, survey_id, user_id, status, submitted_at, started_at, updated_at
```

#### `response_answers`
Stores individual question answers
```sql
id, response_id, question_id, answer_text, answer_json, created_at
```

#### `password_resets`
Manages password reset tokens
```sql
id, user_id, token, expires_at, used, created_at
```

### Relationships
```
users (1) ──→ (M) surveys
users (1) ──→ (M) responses
surveys (1) ──→ (M) questions
surveys (1) ──→ (M) survey_assignments
surveys (1) ──→ (M) responses
users (1) ──→ (M) survey_assignments
responses (1) ──→ (M) response_answers
questions (1) ──→ (M) response_answers
```

### Question Types Supported
- `text` - Short text input
- `paragraph` - Long text input
- `multiple_choice` - Single selection
- `checkbox` - Multiple selections
- `dropdown` - Dropdown menu selection
- `number` - Numeric input
- `date` - Date picker

---

## 📁 Project Structure

```
lebaladna/
│
├── config/                      # Configuration files
│   ├── config.php              # Main configuration
│   └── database.php            # Database connection (Singleton)
│
├── controllers/                # Business logic controllers
│   └── AuthController.php      # Authentication logic
│
├── models/                     # Data models
│   ├── Survey.php             # Survey model
│   └── Response.php           # Response model
│
├── views/                      # View templates
│   ├── auth/                  # Authentication views
│   │   ├── login.php
│   │   ├── register.php
│   │   └── forgot_password.php
│   ├── layouts/               # Layout templates
│   │   ├── header.php
│   │   ├── footer.php
│   │   ├── sidebar_admin.php
│   │   ├── sidebar_member.php
│   │   └── sidebar_analyst.php
│   └── analyst/               # Analyst specific views
│       └── pdf_report.php
│
├── admin/                      # Admin dashboard
│   ├── dashboard.php          # Admin dashboard
│   ├── surveys.php            # Survey management
│   ├── create_survey.php      # Survey creation
│   ├── edit_survey.php        # Survey editing
│   ├── users.php              # User management
│   └── logs.php               # Activity logs
│
├── member/                     # Member dashboard
│   ├── dashboard.php          # Member dashboard
│   ├── surveys.php            # Available surveys
│   └── fill_survey.php        # Survey response form
│
├── analyst/                    # Analyst dashboard
│   ├── dashboard.php          # Analyst dashboard
│   ├── analytics.php          # Data analytics
│   └── export.php             # Report export
│
├── assets/                     # Static assets
│   ├── css/
│   │   └── style.css          # Main stylesheet
│   ├── js/
│   │   ├── main.js            # Main JavaScript
│   │   ├── charts.js          # Chart.js integration
│   │   └── survey-builder.js  # Survey builder UI
│   └── images/                # Image assets
│
├── includes/                   # Shared utilities
│   ├── bootstrap.php          # Application bootstrap
│   └── functions.php          # Utility functions
│
├── database/                   # Database files
│   └── schema.sql             # Database schema
│
├── uploads/                    # User uploaded files
├── exports/                    # Generated exports (PDF, CSV)
│
├── index.php                   # Application entry point
├── login.php                   # Login page
├── register.php                # Registration page
├── forgot-password.php         # Password reset request
├── logout.php                  # Logout handler
├── home.php                    # Landing page
├── .htaccess                   # Apache rewrite rules
└── README.md                   # This file
```

---

## 🔐 Security Features

Lebaladna implements multiple security layers following OWASP standards:

### Authentication & Authorization
- ✅ **Password Hashing** - bcrypt hashing via `password_hash()`
- ✅ **CSRF Protection** - Token-based CSRF prevention
- ✅ **Session Security** - HTTPOnly cookies, session regeneration every 5 minutes
- ✅ **Role-Based Access Control (RBAC)** - Three-tier permission system

### Data Protection
- ✅ **Prepared Statements** - Prevents SQL injection
- ✅ **Input Sanitization** - HTML entity encoding, strip tags
- ✅ **XSS Prevention** - Output encoding and Content Security Policy
- ✅ **Password Reset Security** - Token expiration, one-time use tokens

### Database Security
- ✅ **Foreign Key Constraints** - Data integrity
- ✅ **Indexed Queries** - Performance optimization
- ✅ **UTC Timestamps** - Timezone consistency
- ✅ **CASCADE Deletes** - Orphaned data prevention

### Example Security Implementation
```php
// CSRF Protection
<?= csrfField() ?>

// Input Sanitization
$email = sanitize($_POST['email']);

// Prepared Statements
Database::query('SELECT * FROM users WHERE email = ?', [$email]);

// Password Hashing
password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

// XSS Prevention
echo htmlspecialchars($user_input, ENT_QUOTES, 'UTF-8');
```

---

## 🐛 Troubleshooting

### Common Issues

#### Database Connection Failed
```
Error: "Database connection failed"
```
**Solution:**
- Verify MySQL is running
- Check database credentials in `config/config.php`
- Ensure database exists: `CREATE DATABASE lebaladna_db;`
- Check MySQL user permissions

#### Permission Denied (uploads/exports)
```
Error: "Permission denied" when saving files
```
**Solution:**
```bash
# Linux/Mac
chmod -R 755 uploads/
chmod -R 755 exports/

# Windows - Run as Administrator
icacls uploads /grant Everyone:F /T
icacls exports /grant Everyone:F /T
```

#### Session Issues
```
Error: "Session not working" or "CSRF token invalid"
```
**Solution:**
- Ensure PHP session directory is writable
- Check `session.save_path` in php.ini
- Clear browser cookies
- Verify `session.use_strict_mode` is enabled

#### 404 Errors on Admin Panel
**Solution:**
- Verify `.htaccess` is in place
- Enable `mod_rewrite` in Apache: `a2enmod rewrite`
- Restart Apache: `sudo systemctl restart apache2`

#### Charts Not Displaying
**Solution:**
- Check Chart.js is loaded: `assets/js/charts.js`
- Verify JavaScript console for errors (F12)
- Ensure data is being fetched correctly

---

## 📊 API Response Examples

### Survey Creation Response
```json
{
  "success": true,
  "message": "Survey created successfully",
  "data": {
    "id": 1,
    "title": "Community Feedback Survey",
    "status": "draft",
    "created_by": 1
  }
}
```

### Response Submission
```json
{
  "success": true,
  "message": "Response submitted successfully",
  "data": {
    "response_id": 42,
    "survey_id": 1,
    "submitted_at": "2024-06-08 14:30:00"
  }
}
```

---

## 🤝 Contributing

We welcome contributions! Please follow these guidelines:

1. **Fork the repository**
   ```bash
   git clone https://github.com/yourusername/lebaladna.git
   cd lebaladna
   git checkout -b feature/your-feature-name
   ```

2. **Make your changes**
   - Follow the existing code style
   - Add comments for complex logic
   - Test thoroughly

3. **Commit and Push**
   ```bash
   git add .
   git commit -m "feat: description of your changes"
   git push origin feature/your-feature-name
   ```

4. **Create a Pull Request**
   - Describe your changes clearly
   - Reference any related issues
   - Wait for review and feedback

### Code Standards
- Follow PSR-12 coding standards
- Use meaningful variable names
- Document functions with PHPDoc
- Keep functions focused and small

---

## 📝 License

This project is licensed under the MIT License - see the LICENSE file for details.

```
MIT License - Feel free to use, modify, and distribute this project
as long as you include the original license and copyright notice.
```

---

## 📧 Support & Contact

### Get Help
- 📖 **Documentation**: Check [DOCUMENTATION.md](DOCUMENTATION.md)
- 🐛 **Report Issues**: Use [GitHub Issues](https://github.com/yourusername/lebaladna/issues)
- 💬 **Discussions**: Open a [GitHub Discussion](https://github.com/yourusername/lebaladna/discussions)

### Creator
- **Developer**: Your Name
- **Email**: your.email@example.com
- **GitHub**: [@yourusername](https://github.com/yourusername)
- **LinkedIn**: [Your LinkedIn](https://linkedin.com/in/yourprofile)

---

## 🙏 Acknowledgments

- **Inspiration**: Built for charitable foundations to manage community surveys
- **Technologies**: PHP, MySQL, Chart.js
- **Community**: Thanks to all contributors and supporters

---

## 📚 Additional Resources

- [PHP Official Documentation](https://www.php.net/docs.php)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [OWASP Security Guidelines](https://owasp.org/)
- [Chart.js Documentation](https://www.chartjs.org/)
- [Best Practices for Web Apps](https://developer.mozilla.org/)

---

<div align="center">

**Made with ❤️ for Community Development**

⭐ If you find this project helpful, please consider starring it on GitHub!

[⬆ Back to Top](#lebaladna---survey-management-system)

</div>
