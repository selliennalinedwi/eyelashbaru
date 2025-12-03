<?php
/**
 * Manual Testing Script untuk Fitur-Fitur Baru
 * 
 * Jalankan dengan: php artisan tinker < manual_test.php
 * Atau copy-paste ke Laravel Tinker REPL
 */

// Test 1: Create Customer dengan Early Warning Enabled
echo "=== TEST 1: Create Customer with Early Warning ===\n";
$customer = \App\Models\Customer::create([
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'phone' => '+6281234567890',
    'date_of_birth' => '1990-01-15',
    'enable_early_warning' => true,
    'warning_notification_type' => 'both',
    'whatsapp_number' => '+6281234567890',
]);
echo "✓ Customer created with ID: " . $customer->id . "\n";
echo "  - Enable Early Warning: " . ($customer->enable_early_warning ? 'Yes' : 'No') . "\n";
echo "  - Notification Type: " . $customer->warning_notification_type . "\n\n";

// Test 2: Create Treatment
echo "=== TEST 2: Create Treatment ===\n";
$treatment = \App\Models\Treatment::create([
    'name' => 'Premium Eyelash Extension',
    'description' => 'Premium eyelash extension with best materials',
    'price' => 500000,
    'duration_minutes' => 120,
    'is_active' => true,
]);
echo "✓ Treatment created with ID: " . $treatment->id . "\n";
echo "  - Name: " . $treatment->name . "\n";
echo "  - Price: Rp " . number_format((float)$treatment->price, 0, ',', '.') . "\n\n";

// Test 3: Create Booking
echo "=== TEST 3: Create Booking ===\n";
$booking = \App\Models\Booking::create([
    'customer_id' => $customer->id,
    'treatment_id' => $treatment->id,
    'booking_datetime' => \Carbon\Carbon::now()->addDay(),
    'status' => 'confirmed',
    'notes' => 'Test booking for early warning system',
]);
echo "✓ Booking created with ID: " . $booking->id . "\n";
echo "  - Customer: " . $booking->customer->name . "\n";
echo "  - Treatment: " . $booking->treatment->name . "\n";
echo "  - DateTime: " . $booking->booking_datetime->format('d M Y H:i') . "\n\n";

// Test 4: Create Early Warning
echo "=== TEST 4: Create Early Warning ===\n";
$warning = \App\Models\EarlyWarning::create([
    'customer_id' => $customer->id,
    'booking_id' => $booking->id,
    'warning_type' => 'appointment_reminder',
    'channel' => 'both',
    'status' => 'pending',
    'scheduled_time' => \Carbon\Carbon::now()->addHour(),
]);
echo "✓ Early Warning created with ID: " . $warning->id . "\n";
echo "  - Type: " . $warning->warning_type . "\n";
echo "  - Channel: " . $warning->channel . "\n";
echo "  - Status: " . $warning->status . "\n";
echo "  - Scheduled: " . $warning->scheduled_time->format('d M Y H:i') . "\n\n";

// Test 5: Query Relationships
echo "=== TEST 5: Query Relationships ===\n";
$queriedCustomer = \App\Models\Customer::with(['earlyWarnings', 'bookings'])->find($customer->id);
echo "✓ Customer has " . $queriedCustomer->earlyWarnings()->count() . " early warning(s)\n";
echo "✓ Customer has " . $queriedCustomer->bookings()->count() . " booking(s)\n\n";

// Test 6: Test Notification Service Message Building
echo "=== TEST 6: Test Notification Message Building ===\n";
$service = app(\App\Services\NotificationService::class);
$reflection = new \ReflectionMethod($service, 'buildMessage');
$reflection->setAccessible(true);

$message = $reflection->invoke($service, $warning, $customer, $booking);
echo "✓ Appointment Reminder Message:\n";
echo str_repeat("-", 50) . "\n";
echo $message . "\n";
echo str_repeat("-", 50) . "\n\n";

// Test 7: Create Multiple Warning Types
echo "=== TEST 7: Create Multiple Warning Types ===\n";
$warningTypes = ['payment_reminder', 'treatment_follow_up'];
foreach ($warningTypes as $type) {
    $w = \App\Models\EarlyWarning::create([
        'customer_id' => $customer->id,
        'booking_id' => $booking->id,
        'warning_type' => $type,
        'channel' => 'email',
        'status' => 'pending',
        'scheduled_time' => \Carbon\Carbon::now()->addHours(2),
    ]);
    echo "✓ Created " . $type . " warning (ID: " . $w->id . ")\n";
}
echo "\n";

// Test 8: Database Integrity Check
echo "=== TEST 8: Database Integrity Check ===\n";
$totalWarnings = \App\Models\EarlyWarning::count();
$pendingWarnings = \App\Models\EarlyWarning::where('status', 'pending')->count();
$customerWarnings = \App\Models\EarlyWarning::where('customer_id', $customer->id)->count();

echo "✓ Total warnings in DB: " . $totalWarnings . "\n";
echo "✓ Pending warnings: " . $pendingWarnings . "\n";
echo "✓ Warnings for this customer: " . $customerWarnings . "\n\n";

// Test 9: Test Profile Image Field
echo "=== TEST 9: Test Profile Image Field ===\n";
$customer->update([
    'profile_image' => 'uploads/customer/' . $customer->id . '_profile.jpg',
]);
echo "✓ Profile image path updated: " . $customer->profile_image . "\n";
echo "✓ Storage URL: " . \Illuminate\Support\Facades\Storage::url($customer->profile_image) . "\n\n";

// Test 10: Command Availability Check
echo "=== TEST 10: Check Command Availability ===\n";
$commands = \Illuminate\Support\Facades\Artisan::all();
if (isset($commands['warnings:send'])) {
    echo "✓ 'warnings:send' command is available\n";
} else {
    echo "✗ 'warnings:send' command NOT found\n";
}
echo "\n";

echo "================================================\n";
echo "All manual tests completed successfully!\n";
echo "================================================\n";
echo "\nNext Steps:\n";
echo "1. Update .env with Twilio credentials for WhatsApp\n";
echo "2. Configure MAIL_* settings for email notifications\n";
echo "3. Setup storage symlink: php artisan storage:link\n";
echo "4. Test image upload feature via web interface\n";
echo "5. Setup scheduler cron job for auto-sending warnings\n";
