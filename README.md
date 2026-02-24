# Login System with OTP Password Reset

A secure PHP login system with user registration, authentication, and email-based OTP password reset using Gmail SMTP.

## Features

✅ **User Registration** - Form validation, password hashing with bcrypt, duplicate email check  
✅ **Secure Login** - Password verification, session management, SQL injection prevention  
✅ **Forgot Password (OTP)** - 6-digit OTP, 10-minute expiry, single-use, email delivery via Gmail SMTP  
✅ **Bootstrap UI** - Responsive, centered forms, error/success alerts  
✅ **Prepared Statements** - All queries use MySQLi prepared statements (no SQL injection)  
✅ **Password Security** - Uses `password_hash()` (bcrypt), not MD5  
✅ **Security Features** - Timing-safe OTP comparison, no account enumeration, XSS protection  

## Project Structure

```
login_system/
├── db.php                    # Database connection
├── mail_config.php          # ⚠️ SENSITIVE (Git-ignored) - Your Gmail credentials
├── mail_config.example.php  # Template for mail_config.php
├── register.php             # Registration form + validation
├── login.php                # Login form + authentication
├── forgot.php               # Request OTP for password reset
├── reset_otp.php            # Verify OTP + reset password
├── dashboard.php            # Protected user dashboard
├── logout.php               # Logout & destroy session
├── composer.json            # PHPMailer dependency
├── vendor/                  # PHPMailer library
├── .gitignore               # Git ignore rules
└── README.md                # This file
```

## Setup Instructions

### 1. Database Setup

Create a MySQL database and table:

```sql
CREATE DATABASE login_system;
USE login_system;

CREATE TABLE users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  email VARCHAR(255) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE password_otps (
  email VARCHAR(255) PRIMARY KEY,
  otp_hash VARCHAR(128) NOT NULL,
  expires_at INT NOT NULL,
  attempts INT DEFAULT 0
);
```

### 2. Configure Database Connection

Edit `db.php` with your MySQL credentials:

```php
$host = "localhost";
$user = "root";
$pass = "";
$db = "login_system";
```

### 3. Set Up Gmail SMTP (Required for OTP emails)

1. **Enable 2-Factor Authentication on your Gmail account:**
   - Go to https://myaccount.google.com/security
   - Click "2-Step Verification"
   - Follow setup steps with phone verification

2. **Generate an App Password:**
   - Go to https://myaccount.google.com/apppasswords
   - Select **Mail** and **Windows**
   - Click **Generate**
   - Copy the 16-character password

3. **Create `mail_config.php`** (based on `mail_config.example.php`):

```bash
cp mail_config.example.php mail_config.php
```

Then edit `mail_config.php`:

```php
define('MAIL_USERNAME', 'your-email@gmail.com');      // Your Gmail
define('MAIL_PASSWORD', 'your-16-char-app-password'); // App Password from step 2
define('MAIL_FROM_ADDRESS', 'your-email@gmail.com');  // Same as USERNAME
```

### 4. Install PHPMailer

```bash
cd c:\xampp\htdocs\login_system
composer install
```

(Or if Composer is not installed globally, use the vendor folder included)

### 5. Run the Application

```
http://localhost/login_system/register.php    # Sign up new user
http://localhost/login_system/login.php       # Log in
http://localhost/login_system/forgot.php      # Request OTP for password reset
http://localhost/login_system/reset_otp.php   # Reset password with OTP
http://localhost/login_system/dashboard.php   # Protected user dashboard (after login)
```

## How It Works

### Registration Flow
1. User enters email + password + confirm password
2. Server validates: email format, password length (min 8), passwords match
3. Checks if email already exists
4. Hashes password with `password_hash()` (bcrypt)
5. Stores in `users` table
6. Shows success message with login link

### Login Flow
1. User enters email + password
2. Queries `users` table for email
3. Uses `password_verify()` to check password against stored hash
4. Creates `$_SESSION['auth']` with email
5. Redirects to dashboard.php

### Forgot Password (OTP) Flow
1. User clicks "Forgot password?" on login page
2. Enters email on `forgot.php`
3. System generates 6-digit OTP (100000-999999)
4. Hashes OTP: `hash('sha256', $otp)`
5. Stores in `password_otps` table with 10-minute expiry
6. **Sends OTP via Gmail SMTP email**
7. User receives email with OTP
8. User enters OTP on `reset_otp.php`
9. System verifies OTP hash (timing-safe comparison with `hash_equals()`)
10. User creates new password
11. Password is hashed & updated in `users` table
12. OTP record is deleted (single-use)

## Security Features

| Feature | Implementation |
|---------|-----------------|
| **Password Hashing** | `password_hash($pwd, PASSWORD_DEFAULT)` = bcrypt |
| **OTP Protection** | Stored as SHA256 hash, not plain text |
| **SQL Injection Prevention** | Prepared statements (`mysqli_prepare`) with bound parameters |
| **XSS Prevention** | All output uses `htmlspecialchars()` |
| **Timing Attack Prevention** | `hash_equals()` for OTP comparison |
| **No Account Enumeration** | Forgot password shows same message whether email exists or not |
| **Email Encryption** | SMTP over TLS (port 587) |
| **Single-Use OTP** | Deleted after successful reset |
| **OTP Expiry** | 10 minutes |
| **Session Management** | Uses `$_SESSION` with proper logout |

## Important Security Notes

⚠️ **Never commit `mail_config.php` to Git** - It contains your Gmail app password!
- `.gitignore` automatically excludes it
- Provide only `mail_config.example.php` in repo
- Each developer creates their own `mail_config.php` locally

⚠️ **For Production:**
- Use HTTPS (not HTTP)
- Set `SESSION_COOKIE_SECURE` and `SESSION_COOKIE_HTTPONLY`
- Use a proper email service (SendGrid, AWS SES) instead of personal Gmail
- Add rate limiting / CAPTCHA on forgot password form
- Log password reset attempts
- Consider 2FA (two-factor authentication)

## Testing

1. **Register:** Create a test account (e.g., `test@gmail.com` / `password123`)
2. **Login:** Log in with that account
3. **Forgot Password:** Click "Forgot password?", enter email, receive OTP
4. **Reset:** Enter OTP + new password
5. **Re-login:** Log in with new password

## Technologies Used

- **PHP 7.4+**
- **MySQL/MariaDB**
- **Bootstrap 5** (CSS Framework)
- **PHPMailer** (Gmail SMTP)
- **MySQLi** (Prepared Statements)

## License

MIT License - Feel free to use and modify!

## Questions?

Refer to the inline code comments in each `.php` file for detailed explanations.
