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
        Schema::table('customers', function (Blueprint $table) {
            $table->string('profile_image')->nullable()->comment('Customer profile image path');
            $table->string('phone_country_code')->default('+62')->comment('Country code for WhatsApp');
            $table->boolean('enable_early_warning')->default(false)->comment('Enable early warning notifications');
            $table->enum('warning_notification_type', ['email', 'whatsapp', 'both'])->default('email')->comment('Type of notification');
            $table->string('whatsapp_number')->nullable()->comment('WhatsApp number for notifications');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn(['profile_image', 'phone_country_code', 'enable_early_warning', 'warning_notification_type', 'whatsapp_number']);
        });
    }
};
