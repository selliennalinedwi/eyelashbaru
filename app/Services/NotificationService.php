<?php

namespace App\Services;

use App\Models\EarlyWarning;
use Twilio\Rest\Client as TwilioClient;
use Illuminate\Support\Facades\Mail;
use Exception;

class NotificationService
{
    protected TwilioClient $twilioClient;
    protected string $twilioPhoneNumber;

    public function __construct()
    {
        $accountSid = config('services.twilio.account_sid');
        $authToken = config('services.twilio.auth_token');
        
        if ($accountSid && $authToken) {
            $this->twilioClient = new TwilioClient($accountSid, $authToken);
        }
        
        $this->twilioPhoneNumber = config('services.twilio.from_number');
    }

    /**
     * Send warning notification
     */
    public function sendWarning(EarlyWarning $warning): bool
    {
        try {
            $customer = $warning->customer;
            $booking = $warning->booking;
            $messageBody = $this->buildMessage($warning, $customer, $booking);

            $sent = false;

            // Send email
            if (in_array($warning->channel, ['email', 'both'])) {
                $this->sendEmail($customer, $warning, $messageBody);
                $sent = true;
            }

            // Send WhatsApp
            if (in_array($warning->channel, ['whatsapp', 'both'])) {
                if ($customer->whatsapp_number) {
                    $this->sendWhatsApp($customer->whatsapp_number, $messageBody);
                    $sent = true;
                }
            }

            if ($sent) {
                $warning->update([
                    'status' => 'sent',
                    'sent_time' => now(),
                    'error_message' => null,
                ]);
                return true;
            }

            throw new Exception('No valid notification channel configured');
        } catch (Exception $e) {
            $warning->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Send email notification
     */
    protected function sendEmail(object $customer, EarlyWarning $warning, string $message): void
    {
        Mail::send('emails.early-warning', [
            'customer' => $customer,
            'warning' => $warning,
            'message' => $message,
        ], function ($mail) use ($customer) {
            $mail->to($customer->email)
                ->subject('Service Reminder - ' . config('app.name'));
        });
    }

    /**
     * Send WhatsApp notification via Twilio
     */
    protected function sendWhatsApp(string $phoneNumber, string $message): void
    {
        if (!$this->twilioClient) {
            throw new Exception('Twilio is not configured. Please set TWILIO_ACCOUNT_SID and TWILIO_AUTH_TOKEN in .env');
        }

        try {
            $this->twilioClient->messages->create(
                $phoneNumber,
                [
                    'from' => 'whatsapp:' . $this->twilioPhoneNumber,
                    'body' => $message,
                ]
            );
        } catch (Exception $e) {
            throw new Exception('Failed to send WhatsApp message: ' . $e->getMessage());
        }
    }

    /**
     * Build message based on warning type
     */
    protected function buildMessage(EarlyWarning $warning, object $customer, object $booking): string
    {
        $greeting = "Hi " . $customer->name . ",\n\n";

        return match ($warning->warning_type) {
            'appointment_reminder' => $greeting .
                "This is a reminder for your upcoming appointment:\n" .
                "Date: " . $booking->booking_datetime->format('d M Y H:i') . "\n" .
                "Treatment: " . $booking->treatment->name . "\n" .
                "Duration: " . $booking->treatment->duration_minutes . " minutes\n\n" .
                "Please confirm your attendance. Reply 'YES' to confirm.\n\n" .
                "Thank you,\n" . config('app.name'),

            'payment_reminder' => $greeting .
                "This is a reminder about your pending payment:\n" .
                "Treatment: " . $booking->treatment->name . "\n" .
                "Amount: Rp " . number_format($booking->treatment->price, 0, ',', '.') . "\n" .
                "Booking Date: " . $booking->booking_datetime->format('d M Y H:i') . "\n\n" .
                "Please process your payment as soon as possible.\n\n" .
                "Thank you,\n" . config('app.name'),

            'treatment_follow_up' => $greeting .
                "We hope you enjoyed your " . $booking->treatment->name . " treatment!\n" .
                "How was your experience? We'd love to hear from you.\n\n" .
                "Please rate your experience: " . config('app.url') . "/feedback/" . $booking->id . "\n\n" .
                "Looking forward to seeing you again!\n\n" .
                "Thank you,\n" . config('app.name'),

            default => $greeting . "You have a service reminder.\n\nThank you,\n" . config('app.name'),
        };
    }

    /**
     * Send bulk warnings (untuk scheduled job)
     */
    public function sendPendingWarnings(): int
    {
        $warnings = EarlyWarning::where('status', 'pending')
            ->where('scheduled_time', '<=', now())
            ->get();

        $successCount = 0;

        foreach ($warnings as $warning) {
            try {
                $this->sendWarning($warning);
                $successCount++;
            } catch (Exception $e) {
                \Log::error('Failed to send warning ' . $warning->id . ': ' . $e->getMessage());
            }
        }

        return $successCount;
    }
}
