<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('early_warnings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            $table->enum('warning_type', ['appointment_reminder', 'payment_reminder', 'treatment_follow_up'])->comment('Type of warning');
            $table->enum('status', ['pending', 'sent', 'failed'])->default('pending')->comment('Status of notification');
            $table->enum('channel', ['email', 'whatsapp', 'both'])->default('email')->comment('Notification channel');
            $table->datetime('scheduled_time')->comment('When to send the notification');
            $table->datetime('sent_time')->nullable()->comment('When it was actually sent');
            $table->text('error_message')->nullable()->comment('Error message if failed');
            $table->timestamps();
            $table->index(['customer_id', 'status']);
            $table->index(['scheduled_time', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('early_warnings');
    }
};
