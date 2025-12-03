# Early Warning System Tutorial

## 1. Prerequisites
- Twilio account (for WhatsApp)
- Mail server configured (for email)
- Ensure these are in your `.env`:
```ini
TWILIO_ACCOUNT_SID=your_account_sid
TWILIO_AUTH_TOKEN=your_auth_token
TWILIO_FROM_NUMBER=+1234567890
MAIL_MAILER=smtp
MAIL_HOST=your_smtp_host
MAIL_PORT=587
MAIL_USERNAME=your_email@domain.com
MAIL_PASSWORD=your_password
```

## 2. Enabling for Customers
1. Go to Customer Edit page
2. Check "Enable Early Warning Notifications"
3. Select notification type (Email/WhatsApp/Both)
4. For WhatsApp, enter number in format: +62812345678

## 3. Creating Warnings
1. Navigate to Admin > Early Warnings > New Warning
2. Select:
   - Customer
   - Booking
   - Warning Type (Appointment/Payment/Follow-up)
   - Channel (Email/WhatsApp/Both)
   - Schedule Time
3. Click Save

## 4. Testing Notifications
### Manual Test:
```bash
php artisan tinker
>>> $warning = App\Models\EarlyWarning::first();
>>> app(App\Services\NotificationService::class)->sendWarning($warning);
```

### Scheduled Test:
1. Run queue worker:
```bash
php artisan queue:work
```
2. Or test scheduler:
```bash
php artisan schedule:work
```

## 5. Monitoring
- Check `early_warnings` table for status:
  - pending
  - sent
  - failed (with error_message)

## 6. Customizing Messages
Edit `buildMessage()` in:
<mcfile name="NotificationService.php" path="c:\Users\ender\Downloads\eyelash\eyelash\app\Services\NotificationService.php"></mcfile>