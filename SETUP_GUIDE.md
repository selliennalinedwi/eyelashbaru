# Setup Early Warning System & Image Crop Feature

## 1. Installation & Configuration

### 1.1 Install Required Packages

```bash
cd c:\Users\ender\Downloads\eyelash\eyelash
composer install
```

### 1.2 Setup Environment Variables

Edit file `.env` dan tambahkan konfigurasi untuk Twilio:

```env
# TWILIO Configuration for WhatsApp Notifications
TWILIO_ACCOUNT_SID=your_twilio_account_sid
TWILIO_AUTH_TOKEN=your_twilio_auth_token
TWILIO_PHONE_NUMBER=whatsapp:+1234567890

# Mail Configuration (untuk Email Notifications)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your_email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

## 2. Setup Twilio Account (WhatsApp Integration)

### Step-by-step Setup Twilio WhatsApp:

1. **Create Twilio Account**
   - Buka https://www.twilio.com/console
   - Sign up atau login

2. **Get Credentials**
   - Dari dashboard, copy `Account SID` dan `Auth Token`
   - Simpan ke `.env` file

3. **Setup WhatsApp Sandbox**
   - Buka https://www.twilio.com/console/sms/whatsapp
   - Klik "Sandbox" atau "Senders"
   - Follow instructions untuk verify nomor WhatsApp Anda
   - Copy nomor WhatsApp dari Twilio (format: whatsapp:+14155552671)
   - Simpan ke `TWILIO_PHONE_NUMBER` di `.env`

4. **Send Test WhatsApp Message**
   - Send pesan "join [sandbox-name]" ke nomor Twilio
   - Tunggu konfirmasi bahwa Anda berhasil di-join ke sandbox

### Twilio Pricing:
- WhatsApp: ~$0.0075 per message (sandbox gratis untuk testing)
- Email via SMTP: Gratis (tergantung provider)

## 3. Database Migration

```bash
php artisan migrate
```

Migrations yang akan dijalankan:
- `2025_12_03_000001_add_image_and_warning_to_customers_table.php`
- `2025_12_03_000002_create_early_warnings_table.php`

## 4. Scheduler Configuration (Untuk Mengirim Warning Otomatis)

### Local Testing (Development):

Di terminal terpisah, jalankan queue listener:

```bash
php artisan queue:listen --tries=1
```

Atau untuk testing manual, jalankan command:

```bash
php artisan warnings:send
```

### Production Setup:

Tambahkan cron job ke server:

```bash
* * * * * cd /path/to/application && php artisan schedule:run >> /dev/null 2>&1
```

## 5. NPM Dependencies untuk Frontend

Library yang digunakan:
- **Cropper.js** - Image cropping (via CDN)
- **Bootstrap 5** - UI Framework
- **Font Awesome** - Icons

Semua sudah di-setup via CDN, tidak perlu NPM install.

## 6. File Structure

### New Controllers:
- `app/Http/Controllers/ImageUploadController.php` - Handle image upload & crop
- `app/Http/Controllers/EarlyWarningController.php` - Handle early warning management

### New Models:
- `app/Models/EarlyWarning.php` - Early warning model

### New Services:
- `app/Services/NotificationService.php` - Service untuk send notification

### New Commands:
- `app/Console/Commands/SendPendingWarnings.php` - Command untuk send pending warnings

### New Views:
- `resources/views/components/image-crop-modal.blade.php` - Image crop modal
- `resources/views/admin/early-warnings/` - Early warning management views
- `resources/views/emails/early-warning.blade.php` - Email template

### Updated Files:
- `routes/web.php` - Added new routes
- `config/services.php` - Added Twilio config
- `app/Models/Customer.php` - Added new fields & relationships
- `resources/views/admin/customers/edit.blade.php` - Added image upload & warning section

## 7. Feature Usage

### Image Crop & Upload

1. Edit Customer
2. Klik "Upload & Crop Image"
3. Select image dari device
4. Crop & edit image di modal
5. Click "Save & Upload"
6. Image akan disave ke storage/app/public/uploads/

### Early Warning System

1. Edit Customer
   - Enable "Early Warning Notifications"
   - Pilih notification type (Email, WhatsApp, atau Both)
   - Jika pilih WhatsApp, masukkan nomor WhatsApp (format: +62812345678)
   - Save

2. Create Warning
   - Admin > Early Warnings > New Warning
   - Select customer, booking, warning type, channel
   - Set schedule time
   - Save

3. Send Warning
   - Warning akan auto-send sesuai schedule
   - Atau admin bisa send manual dari index page
   - Status akan berubah menjadi "Sent"

## 8. Troubleshooting

### Image Upload Error
- Check storage symlink: `php artisan storage:link`
- Verify permissions: `chmod -R 755 storage/app/public`

### WhatsApp Not Sending
- Verify Twilio credentials di `.env`
- Check WhatsApp number format: +62812345678
- Ensure sandbox is active in Twilio console

### Email Not Sending
- Verify MAIL_* configuration di `.env`
- Check SMTP credentials
- For Gmail: use App Password (not regular password)

### Scheduler Not Running
- Check cron job is active
- Verify Laravel schedule is configured
- Test manually: `php artisan warnings:send`

## 9. API Testing

### Test Image Crop via API

```bash
curl -X POST http://localhost:8000/image/crop \
  -H "X-CSRF-TOKEN: $(csrf_token)" \
  -F "image=@image.jpg" \
  -F "x=10" \
  -F "y=10" \
  -F "width=200" \
  -F "height=200" \
  -F "model_type=customer" \
  -F "model_id=1"
```

### Test Send Warning

```bash
php artisan tinker

# Send pending warnings
App\Services\NotificationService::sendPendingWarnings()

# Or send specific warning
$warning = App\Models\EarlyWarning::find(1);
app(\App\Services\NotificationService::class)->sendWarning($warning);
```

## 10. Performance Tips

1. **Image Optimization**
   - Images akan auto-resize ke 300px height
   - Quality set ke 85% untuk optimal balance

2. **Database Indexing**
   - early_warnings table punya index pada:
     - customer_id + status
     - scheduled_time + status
   - Ini optimize query untuk pending warnings

3. **Notification Rate Limiting**
   - Implement rate limiting jika diperlukan
   - Edit `app/Services/NotificationService.php`

## References

- [Twilio PHP SDK](https://www.twilio.com/docs/libraries/php)
- [Cropper.js](https://fengyuanchen.github.io/cropperjs/)
- [Laravel Task Scheduling](https://laravel.com/docs/12.x/scheduling)
- [Intervention Image](https://image.intervention.io/)
