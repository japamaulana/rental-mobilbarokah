# Security Configuration Guide

## Overview
This document outlines the security measures implemented in the Rental Mobil Barokah application.

## Implemented Security Measures

### 1. Rate Limiting
- **API Requests**: 60 requests per minute
- **Web Requests**: 120 requests per minute
- **Review Submissions**: 5 requests per minute
- **Search Requests**: 30 requests per minute
- **Admin Login**: 5 attempts per minute

### 2. Input Validation & Sanitization
- All inputs are sanitized to remove HTML tags and dangerous characters
- Numeric validation for IDs, prices, and years
- String validation for text inputs
- Allowlist validation for transmission types
- Maximum length limits for text inputs

### 3. Security Headers
- **X-Frame-Options**: SAMEORIGIN (prevents clickjacking)
- **X-Content-Type-Options**: nosniff (prevents MIME type sniffing)
- **X-XSS-Protection**: 1; mode=block (enables XSS protection)
- **Strict-Transport-Security**: max-age=31536000 (HTTPS only)
- **Referrer-Policy**: strict-origin-when-cross-origin
- **Content-Security-Policy**: Controls resource loading
- **Permissions-Policy**: Controls browser features

### 4. Route Protection
- All routes with IDs require numeric validation (regex pattern)
- Admin routes protected with authentication middleware
- CSRF protection enabled for all state-changing operations
- Input sanitization middleware applied to all routes

### 5. Database Security
- Parameterized queries (Laravel ORM)
- No raw SQL queries
- Input validation before database operations

### 6. Environment Configuration
- Debug mode disabled in production
- Environment variables stored securely
- Sensitive data excluded from version control

## Deployment Security Checklist

### Before Deployment:
- [ ] Set `APP_DEBUG=false` in production environment
- [ ] Set strong `APP_KEY` using `php artisan key:generate`
- [ ] Set strong admin credentials in environment variables
- [ ] Configure proper file permissions
- [ ] Enable HTTPS
- [ ] Configure firewall rules
- [ ] Set up database backups
- [ ] Configure logging and monitoring

### After Deployment:
- [ ] Test all security headers are working
- [ ] Verify rate limiting is functioning
- [ ] Test input validation
- [ ] Monitor access logs
- [ ] Set up security alerts
- [ ] Regular security updates

## Additional Recommendations

### 1. Database Security
- Use environment-specific database credentials
- Implement database encryption for sensitive data
- Regular database backups
- Database user with limited privileges

### 2. Server Security
- Keep server updated with security patches
- Use a web application firewall (WAF)
- Implement intrusion detection system
- Regular security audits

### 3. Application Security
- Regular dependency updates
- Security scanning tools
- Code review process
- Penetration testing

### 4. Access Control
- Implement 2FA for admin access
- Regular password rotation
- Access logging and monitoring
- Role-based access control

## Monitoring & Alerts

Set up monitoring for:
- Unusual traffic patterns
- Failed login attempts
- SQL injection attempts
- XSS attempts
- CSRF failures
- Rate limit violations

## Contact
For security concerns, contact the development team immediately.

## Security Policy
This application follows security best practices and is regularly updated to address new security threats.