# Forgot Password Feature

## Overview
This feature adds a complete password reset flow to your email verification system. It reuses the same token + expiry pattern as the email verification feature.

## Files Added/Modified

### New Files:
1. **forgot_password.php** - Entry point where users request a password reset
   - User enters their email address
   - System generates a reset token with 1-hour expiry
   - Reset email is sent to the registered email
   - For security, doesn't reveal whether email exists

2. **reset_password.php** - Password reset form
   - Validates the reset token from the email link
   - Checks token expiry
   - Allows user to set a new password
   - Updates password and clears the reset token

3. **MIGRATION_forgot_password.sql** - Database migration
   - Adds `reset_token` column
   - Adds `reset_token_expires_at` column
   - Creates index on reset_token for performance

### Modified Files:
1. **mailer.php** - Added `sendPasswordResetEmail()` function
   - Mirrors the structure of `sendVerificationEmail()`
   - Sends password reset link to user email

2. **login.php** - Added "Forgot password?" link
   - Points to forgot_password.php
   - Located below password field for easy access

## Database Setup

Run the migration before using this feature:
```sql
ALTER TABLE users ADD COLUMN reset_token VARCHAR(255) NULL;
ALTER TABLE users ADD COLUMN reset_token_expires_at DATETIME NULL;
```

## Flow Diagram

```
User clicks "Forgot password?" on login page
    ↓
forgot_password.php - User enters email
    ↓
System generates reset_token (valid for 1 hour)
    ↓
Verification email sent with reset_password.php?token=...
    ↓
User clicks link in email
    ↓
reset_password.php validates token and displays form
    ↓
User enters new password
    ↓
Password updated, token cleared
    ↓
User logs in with new password
```

## Key Features

✓ **Reuses verification pattern** - Same token/expiry approach as email verification
✓ **Security best practices** - Tokens expire after 1 hour
✓ **Email security** - Doesn't reveal if email is registered
✓ **Token validation** - Checks token existence and expiry before allowing reset
✓ **Password validation** - Enforces 8-character minimum and confirmation match

## Configuration

Update the email domain in `mailer.php` functions:
- Change `https://yoursite.com/reset_password.php?token=` to your actual domain

SMTP settings are already configured in the existing `sendVerificationEmail()` function.

## Testing Checklist

- [ ] Run database migration
- [ ] Update domain in mailer.php
- [ ] Test: Click "Forgot password?" link
- [ ] Test: Submit form with valid email
- [ ] Test: Check email for reset link
- [ ] Test: Click reset link
- [ ] Test: Reset password with mismatched passwords (should error)
- [ ] Test: Reset password with password < 8 chars (should error)
- [ ] Test: Successfully reset password and login
- [ ] Test: Use expired token (after 1 hour)
- [ ] Test: Use token twice (second attempt should fail)
