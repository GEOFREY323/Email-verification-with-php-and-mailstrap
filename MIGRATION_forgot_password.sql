-- Database Migration for Forgot Password Feature
-- Run this SQL to add password reset columns to the users table

ALTER TABLE users ADD COLUMN reset_token VARCHAR(255) NULL;
ALTER TABLE users ADD COLUMN reset_token_expires_at DATETIME NULL;

-- Optional: Add indexes for better performance on token lookups
CREATE INDEX idx_reset_token ON users(reset_token);
