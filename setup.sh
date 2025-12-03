#!/bin/bash

# Setup Script untuk Eyelash Application
# Script ini akan menginstall dependencies dan setup fitur baru

set -e

echo "================================================"
echo "Eyelash Application - Setup Script"
echo "================================================"
echo ""

# Check PHP version
echo "[1/8] Checking PHP version..."
PHP_VERSION=$(php -v 2>/dev/null | head -n 1 | awk '{print $2}')
echo "PHP Version: $PHP_VERSION"
echo ""

# Install Composer dependencies
echo "[2/8] Installing Composer dependencies..."
if command -v composer &> /dev/null; then
    composer install
else
    php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');" && \
    php composer-setup.php && \
    php -r "unlink('composer-setup.php');" && \
    php composer.phar install
fi
echo "✓ Dependencies installed"
echo ""

# Install additional packages
echo "[3/8] Installing Twilio SDK and Intervention Image..."
if command -v composer &> /dev/null; then
    composer require twilio/sdk intervention/image
else
    php composer.phar require twilio/sdk intervention/image
fi
echo "✓ Additional packages installed"
echo ""

# Copy environment file
echo "[4/8] Setting up environment file..."
if [ ! -f .env ]; then
    cp .env.example .env
    echo "✓ .env file created"
else
    echo "✓ .env file already exists"
fi
echo ""

# Generate application key
echo "[5/8] Generating application key..."
php artisan key:generate --force
echo "✓ Application key generated"
echo ""

# Create storage symlink
echo "[6/8] Creating storage symlink..."
php artisan storage:link 2>/dev/null || true
echo "✓ Storage symlink created"
echo ""

# Run migrations
echo "[7/8] Running database migrations..."
php artisan migrate --force
echo "✓ Migrations completed"
echo ""

# Clear cache
echo "[8/8] Clearing application cache..."
php artisan cache:clear
php artisan config:clear
php artisan route:clear
echo "✓ Cache cleared"
echo ""

echo "================================================"
echo "Setup Completed Successfully!"
echo "================================================"
echo ""
echo "Next Steps:"
echo "1. Update .env file with your database credentials"
echo "2. Update .env with Twilio credentials for WhatsApp:"
echo "   - TWILIO_ACCOUNT_SID"
echo "   - TWILIO_AUTH_TOKEN"
echo "   - TWILIO_PHONE_NUMBER"
echo "3. Update MAIL_* settings for email notifications"
echo "4. Run: php artisan serve"
echo ""
echo "Documentation: See SETUP_GUIDE.md"
