@component('mail::message')
# Service Reminder

Hello {{ $customer->name }},

{{ $message }}

@if($warning->warning_type === 'appointment_reminder')
@component('mail::button', ['url' => route('booking.confirm', $warning->booking->id)])
Confirm Appointment
@endcomponent
@elseif($warning->warning_type === 'treatment_follow_up')
@component('mail::button', ['url' => route('feedback', $warning->booking->id)])
Rate Your Experience
@endcomponent
@endif

If you have any questions, please don't hesitate to contact us.

Thanks,<br>
{{ config('app.name') }}
@endcomponent
