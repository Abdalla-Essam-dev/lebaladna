# Quick Start Guide - Lebaladna

Get up and running with Lebaladna in 5 minutes!

## Prerequisites
- PHP 8.0+
- MySQL 8.0+
- Web Server (Apache/Nginx)

## Quick Installation

### 1. Clone Repository
```bash
git clone https://github.com/yourusername/lebaladna.git
cd lebaladna
```

### 2. Configure Database
Edit `config/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'lebaladna_db');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### 3. Create Database
```bash
mysql -u root < database/schema.sql
```

### 4. Set Permissions
```bash
chmod -R 755 uploads exports
```

### 5. Access Application
```
http://localhost/lebaladna
```

## First Steps

### Create First Admin User
1. Go to `/register.php`
2. Create an account
3. Promote to admin via database:
```sql
UPDATE users SET role = 'admin' WHERE email = 'your@email.com';
```

### Create Your First Survey
1. Login as Admin
2. Go to Admin Dashboard
3. Click "Create Survey"
4. Add title and questions
5. Set status to "active"
6. Publish survey

### Assign Survey to Members
1. Go to Surveys
2. Click survey
3. Click "Assign Survey"
4. Select members
5. Click "Assign"

### Members Fill Survey
1. Login as Member
2. Go to "My Surveys"
3. Click survey
4. Fill responses
5. Click "Submit"

### View Analytics
1. Login as Analyst
2. Go to Analytics Dashboard
3. View charts and stats
4. Export to PDF

## Troubleshooting

| Issue | Solution |
|-------|----------|
| Database Error | Check credentials in config.php |
| 404 Errors | Enable mod_rewrite for Apache |
| Can't Upload | Fix permissions: `chmod -R 755 uploads` |
| Session Issues | Clear browser cookies |
| CSRF Token Error | Restart session/clear cookies |

## Key Files
- 📄 [Full README](README.md) - Complete documentation
- 📦 [Installation Guide](INSTALL.md) - Detailed setup
- 🔐 [Security Guide](SECURITY.md) - Security best practices
- 📚 [API Documentation](DOCUMENTATION.md) - Developer guide
- 🤝 [Contributing Guide](.github/CONTRIBUTING.md) - How to contribute

## Support
- 📖 Documentation: See INSTALL.md and DOCUMENTATION.md
- 🐛 Issues: https://github.com/yourusername/lebaladna/issues
- 💬 Discussions: https://github.com/yourusername/lebaladna/discussions

## Next Steps
1. Read the full [README.md](README.md)
2. Configure your [SECURITY.md](SECURITY.md) settings
3. Create your first survey
4. Invite team members
5. Start collecting feedback!

---

**Ready to go?** Start creating surveys now! 🚀
