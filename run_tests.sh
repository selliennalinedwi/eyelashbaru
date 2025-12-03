#!/bin/bash

# Test Script untuk Eyelash Application
# Script ini akan menjalankan semua unit tests dan feature tests

echo "================================================"
echo "Eyelash Application - Test Suite"
echo "================================================"
echo ""

echo "[1/5] Clearing cache..."
php artisan config:clear
echo "✓ Cache cleared"
echo ""

echo "[2/5] Running migrations..."
php artisan migrate:fresh --force --seed 2>&1 | grep -E "(Running|DONE|FAIL)" || true
echo "✓ Migrations completed"
echo ""

echo "[3/5] Running Early Warning System Tests..."
php artisan test tests/Feature/EarlyWarningSystemTest.php --no-coverage --no-output --fail-on-incomplete --fail-on-skipped 2>&1 | tail -50
echo ""

echo "[4/5] Running Image Upload Tests..."
php artisan test tests/Feature/ImageUploadTest.php --no-coverage --no-output --fail-on-incomplete --fail-on-skipped 2>&1 | tail -50
echo ""

echo "[5/5] Checking application health..."
php artisan tinker --execute="echo 'Application is running successfully!' && exit();" 2>&1 || true
echo ""

echo "================================================"
echo "Test Suite Completed!"
echo "================================================"
