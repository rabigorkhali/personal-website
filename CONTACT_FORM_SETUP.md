# Contact Form Setup Instructions

## Overview
The contact form has been successfully implemented with the following features:
- Saves submissions to the database
- Sends email notifications to rabigorkhaly@gmail.com
- Includes Google reCAPTCHA for spam protection
- Displays success/error messages

## Environment Variables Required

Add these variables to your `.env` file:

```env
# Google reCAPTCHA Configuration
RECAPTCHA_SITE_KEY=your_recaptcha_site_key_here
RECAPTCHA_SECRET_KEY=your_recaptcha_secret_key_here

# Email Configuration (update as needed)
MAIL_MAILER=smtp
MAIL_HOST=your_smtp_host
MAIL_PORT=587
MAIL_USERNAME=your_email@domain.com
MAIL_PASSWORD=your_email_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your_email@domain.com
MAIL_FROM_NAME="Your Website Name"
```

## Google reCAPTCHA Setup

1. Go to [Google reCAPTCHA Admin Console](https://www.google.com/recaptcha/admin)
2. Create a new site with reCAPTCHA v2
3. Add your domain(s) to the site
4. Copy the Site Key and Secret Key
5. Add them to your `.env` file

## Database Migration

The contact_us table has been updated with the following structure:
- id (primary key)
- name (string)
- email (string)
- subject (string)
- message (text)
- created_at, updated_at (timestamps)

## Files Modified/Created

### Backend Files:
- `app/Models/ContactUs.php` - Updated fillable fields
- `app/Http/Controllers/FrontendController.php` - Updated submitContact method
- `app/Mail/ContactFormMail.php` - New email class
- `config/services.php` - Added reCAPTCHA configuration
- `database/migrations/2024_12_18_035821_create_contact_us_table.php` - Updated schema

### Frontend Files:
- `resources/views/frontend/home.blade.php` - Added reCAPTCHA and error handling
- `resources/views/frontend/layouts/master.blade.php` - Added reCAPTCHA script
- `resources/views/emails/contact-form.blade.php` - New email template

## Testing

1. Ensure all environment variables are set
2. Run the migration: `php artisan migrate`
3. Test the contact form submission
4. Check that emails are sent to rabigorkhaly@gmail.com
5. Verify reCAPTCHA is working

## Email Template

The email template includes:
- Sender's name, email, subject, and message
- Submission timestamp
- Professional HTML formatting
- Instructions for replying

## Security Features

- CSRF protection
- reCAPTCHA verification
- Input validation
- Email error handling (won't break form if email fails)
