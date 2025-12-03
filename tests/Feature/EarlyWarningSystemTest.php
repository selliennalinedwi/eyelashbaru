<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Customer;
use App\Models\Booking;
use App\Models\Treatment;
use App\Models\EarlyWarning;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class EarlyWarningSystemTest extends TestCase
{
    use RefreshDatabase;

    protected Customer $customer;
    protected Treatment $treatment;
    protected Booking $booking;

    protected function setUp(): void
    {
        parent::setUp();

        // Create test data
        $this->treatment = Treatment::create([
            'name' => 'Test Treatment',
            'description' => 'Test Description',
            'price' => 150000,
            'duration_minutes' => 60,
            'is_active' => true,
        ]);

        $this->customer = Customer::create([
            'name' => 'Test Customer',
            'email' => 'test@example.com',
            'phone' => '081234567890',
            'date_of_birth' => '1990-01-01',
            'enable_early_warning' => true,
            'warning_notification_type' => 'email',
            'whatsapp_number' => '+628123456789',
        ]);

        $this->booking = Booking::create([
            'customer_id' => $this->customer->id,
            'treatment_id' => $this->treatment->id,
            'booking_datetime' => now()->addDay(),
            'status' => 'confirmed',
        ]);
    }

    /**
     * Test 1: Create Early Warning
     */
    public function test_can_create_early_warning(): void
    {
        $warning = EarlyWarning::create([
            'customer_id' => $this->customer->id,
            'booking_id' => $this->booking->id,
            'warning_type' => 'appointment_reminder',
            'channel' => 'email',
            'status' => 'pending',
            'scheduled_time' => now()->addHour(),
        ]);

        $this->assertDatabaseHas('early_warnings', [
            'id' => $warning->id,
            'customer_id' => $this->customer->id,
            'status' => 'pending',
        ]);
    }

    /**
     * Test 2: Update Early Warning
     */
    public function test_can_update_early_warning(): void
    {
        $warning = EarlyWarning::create([
            'customer_id' => $this->customer->id,
            'booking_id' => $this->booking->id,
            'warning_type' => 'appointment_reminder',
            'channel' => 'email',
            'status' => 'pending',
            'scheduled_time' => now()->addHour(),
        ]);

        $warning->update([
            'channel' => 'whatsapp',
            'status' => 'sent',
            'sent_time' => now(),
        ]);

        $this->assertDatabaseHas('early_warnings', [
            'id' => $warning->id,
            'channel' => 'whatsapp',
            'status' => 'sent',
        ]);
    }

    /**
     * Test 3: Delete Early Warning
     */
    public function test_can_delete_early_warning(): void
    {
        $warning = EarlyWarning::create([
            'customer_id' => $this->customer->id,
            'booking_id' => $this->booking->id,
            'warning_type' => 'appointment_reminder',
            'channel' => 'email',
            'status' => 'pending',
            'scheduled_time' => now()->addHour(),
        ]);

        $warningId = $warning->id;
        $warning->delete();

        $this->assertDatabaseMissing('early_warnings', [
            'id' => $warningId,
        ]);
    }

    /**
     * Test 4: Enable Warning for Customer
     */
    public function test_can_enable_warning_for_customer(): void
    {
        $customer = Customer::create([
            'name' => 'New Customer',
            'email' => 'new@example.com',
            'phone' => '081234567890',
            'date_of_birth' => '1990-01-01',
            'enable_early_warning' => false,
        ]);

        $customer->update([
            'enable_early_warning' => true,
            'warning_notification_type' => 'both',
            'whatsapp_number' => '+628123456789',
        ]);

        $this->assertTrue($customer->enable_early_warning);
        $this->assertEquals('both', $customer->warning_notification_type);
    }

    /**
     * Test 5: Query Pending Warnings
     */
    public function test_can_query_pending_warnings(): void
    {
        // Create multiple warnings
        EarlyWarning::create([
            'customer_id' => $this->customer->id,
            'booking_id' => $this->booking->id,
            'warning_type' => 'appointment_reminder',
            'channel' => 'email',
            'status' => 'pending',
            'scheduled_time' => now()->addHour(),
        ]);

        EarlyWarning::create([
            'customer_id' => $this->customer->id,
            'booking_id' => $this->booking->id,
            'warning_type' => 'payment_reminder',
            'channel' => 'whatsapp',
            'status' => 'sent',
            'scheduled_time' => now()->subHour(),
            'sent_time' => now()->subMinutes(30),
        ]);

        $pendingWarnings = EarlyWarning::where('status', 'pending')->get();

        $this->assertEquals(1, $pendingWarnings->count());
        $this->assertEquals('appointment_reminder', $pendingWarnings->first()->warning_type);
    }

    /**
     * Test 6: Customer Relationships
     */
    public function test_customer_has_many_early_warnings(): void
    {
        EarlyWarning::create([
            'customer_id' => $this->customer->id,
            'booking_id' => $this->booking->id,
            'warning_type' => 'appointment_reminder',
            'channel' => 'email',
            'status' => 'pending',
            'scheduled_time' => now()->addHour(),
        ]);

        EarlyWarning::create([
            'customer_id' => $this->customer->id,
            'booking_id' => $this->booking->id,
            'warning_type' => 'payment_reminder',
            'channel' => 'email',
            'status' => 'pending',
            'scheduled_time' => now()->addHours(2),
        ]);

        $this->assertEquals(2, $this->customer->earlyWarnings()->count());
    }

    /**
     * Test 7: Warning has correct relationships
     */
    public function test_early_warning_has_customer_and_booking(): void
    {
        $warning = EarlyWarning::create([
            'customer_id' => $this->customer->id,
            'booking_id' => $this->booking->id,
            'warning_type' => 'appointment_reminder',
            'channel' => 'email',
            'status' => 'pending',
            'scheduled_time' => now()->addHour(),
        ]);

        $this->assertNotNull($warning->customer);
        $this->assertNotNull($warning->booking);
        $this->assertEquals($this->customer->id, $warning->customer->id);
        $this->assertEquals($this->booking->id, $warning->booking->id);
    }

    /**
     * Test 8: Send Pending Warnings Command
     */
    public function test_send_pending_warnings_command(): void
    {
        // Create warning yang sudah waktunya
        EarlyWarning::create([
            'customer_id' => $this->customer->id,
            'booking_id' => $this->booking->id,
            'warning_type' => 'appointment_reminder',
            'channel' => 'email',
            'status' => 'pending',
            'scheduled_time' => now()->subMinute(), // Sudah lewat
        ]);

        $this->artisan('warnings:send')
            ->assertSuccessful();

        // Verify command output
        $this->artisan('warnings:send')
            ->expectsOutput('Sending pending early warnings...')
            ->assertSuccessful();
    }

    /**
     * Test 9: Email Notification Service
     */
    public function test_notification_service_builds_correct_message(): void
    {
        $notificationService = app(NotificationService::class);

        $warning = EarlyWarning::create([
            'customer_id' => $this->customer->id,
            'booking_id' => $this->booking->id,
            'warning_type' => 'appointment_reminder',
            'channel' => 'email',
            'status' => 'pending',
            'scheduled_time' => now()->addHour(),
        ]);

        // Test message building using reflection
        $reflection = new \ReflectionMethod($notificationService, 'buildMessage');
        $reflection->setAccessible(true);

        $message = $reflection->invoke(
            $notificationService,
            $warning,
            $this->customer,
            $this->booking
        );

        $this->assertStringContainsString($this->customer->name, $message);
        $this->assertStringContainsString($this->booking->treatment->name, $message);
    }

    /**
     * Test 10: Warning Types
     */
    public function test_all_warning_types_are_valid(): void
    {
        $warningTypes = ['appointment_reminder', 'payment_reminder', 'treatment_follow_up'];

        foreach ($warningTypes as $type) {
            $warning = EarlyWarning::create([
                'customer_id' => $this->customer->id,
                'booking_id' => $this->booking->id,
                'warning_type' => $type,
                'channel' => 'email',
                'status' => 'pending',
                'scheduled_time' => now()->addHour(),
            ]);

            $this->assertEquals($type, $warning->warning_type);
        }
    }
}
