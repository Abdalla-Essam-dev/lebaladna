# Security Policy

## Supported Versions

| Version | Supported          |
| ------- | ------------------ |
| 1.0.x   | :white_check_mark: |
| < 1.0   | :x:                |

## Reporting a Vulnerability

**Do not open public issues for security vulnerabilities.**

If you discover a security vulnerability in Lebaladna, please email us at **security@lebaladna.dev** with:

1. **Description** - Clear description of the vulnerability
2. **Steps to Reproduce** - How to reproduce the issue
3. **Potential Impact** - Severity and impact assessment
4. **Suggested Fix** - If you have one

We will acknowledge your report within 48 hours and provide updates on our progress.

## Security Best Practices

### For Users
1. **Keep PHP Updated** - Use PHP 8.0 or higher
2. **Use HTTPS** - Always deploy with SSL/TLS certificates
3. **Strong Passwords** - Use complex passwords for admin accounts
4. **Regular Backups** - Back up your database regularly
5. **Update Promptly** - Apply security updates when available

### For Developers
1. **Input Validation** - Always validate and sanitize user input
2. **Output Encoding** - Encode output to prevent XSS
3. **Use Prepared Statements** - Prevent SQL injection
4. **CSRF Protection** - Implement and verify CSRF tokens
5. **Error Handling** - Don't expose sensitive information in errors
6. **Logging** - Log security events for audit trails

## Security Features Implemented

✅ **CSRF Protection**
- Token-based CSRF prevention
- Token validation on all state-changing requests

✅ **Authentication**
- Secure password hashing (bcrypt)
- Session regeneration every 5 minutes
- HTTPOnly and Secure session cookies

✅ **Authorization**
- Role-Based Access Control (RBAC)
- Fine-grained permission system
- Admin, Member, and Analyst roles

✅ **Data Protection**
- Prepared SQL statements
- Input sanitization and validation
- XSS prevention with output encoding
- HTML entity encoding

✅ **Database Security**
- Foreign key constraints
- Indexed queries for performance
- Timezone-aware timestamps
- CASCADE delete for data integrity

✅ **Password Security**
- bcrypt hashing with cost factor 12
- Password reset with one-time tokens
- Token expiration after use
- Secure token generation

✅ **Session Security**
- Strict mode session handling
- SameSite cookie attribute (Lax)
- Session timeout configuration
- Last activity tracking

## Security Checklist for Deployment

### Pre-Deployment
- [ ] Update all dependencies to latest versions
- [ ] Run security audits and code reviews
- [ ] Configure proper file permissions
- [ ] Set up HTTPS with valid SSL certificate
- [ ] Configure firewall rules
- [ ] Set up database backups

### Configuration
- [ ] Change default database credentials
- [ ] Update `APP_URL` to match your domain
- [ ] Set appropriate `SESSION_LIFETIME`
- [ ] Configure `UPLOAD_DIR` and `EXPORT_DIR` properly
- [ ] Disable PHP error display in production
- [ ] Set `log_errors = On` in php.ini

### Web Server
- [ ] Disable directory listing
- [ ] Configure proper CORS headers if needed
- [ ] Enable HTTP security headers
- [ ] Set up rate limiting for login attempts
- [ ] Configure Apache modules (mod_rewrite, mod_ssl)

### Database
- [ ] Use strong passwords for database users
- [ ] Restrict database user privileges
- [ ] Enable database backups and replication
- [ ] Monitor database access logs
- [ ] Use encrypted connections (SSL)

### Monitoring
- [ ] Set up activity logging
- [ ] Monitor error logs regularly
- [ ] Track failed login attempts
- [ ] Monitor file changes
- [ ] Set up alerts for suspicious activities

## Security Headers

Recommended headers to set in your web server:

```
X-Content-Type-Options: nosniff
X-Frame-Options: SAMEORIGIN
X-XSS-Protection: 1; mode=block
Strict-Transport-Security: max-age=31536000; includeSubDomains
Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'
```

## Known Limitations

- File uploads are limited to 5MB by default
- Session timeout is set to 1 hour by default
- Database must be accessible only from application server

## Future Security Improvements

- [ ] Two-factor authentication (2FA)
- [ ] API key-based authentication
- [ ] OAuth2 integration
- [ ] End-to-end encryption for sensitive data
- [ ] Advanced threat detection
- [ ] Security audit logging
- [ ] Vulnerability scanning automation

## Security Disclosure

Thank you for helping keep Lebaladna secure! We appreciate your responsible disclosure and will work quickly to address any issues you report.

**Security Team**  
Email: security@lebaladna.dev
