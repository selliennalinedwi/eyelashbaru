<?php

namespace App\Http\Controllers;

use App\Models\EarlyWarning;
use App\Models\Customer;
use App\Models\Booking;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class EarlyWarningController extends Controller
{
    protected NotificationService $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * List semua early warnings
     */
    public function index()
    {
        $warnings = EarlyWarning::with(['customer', 'booking'])
            ->orderBy('scheduled_time', 'desc')
            ->paginate(15);
        
        return view('admin.early-warnings.index', compact('warnings'));
    }

    /**
     * Create new warning
     */
    public function create()
    {
        $customers = Customer::where('enable_early_warning', true)->get();
        $bookings = Booking::where('status', '!=', 'completed')->get();
        
        return view('admin.early-warnings.create', compact('customers', 'bookings'));
    }

    /**
     * Store new warning
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'booking_id' => 'required|exists:bookings,id',
            'warning_type' => 'required|in:appointment_reminder,payment_reminder,treatment_follow_up',
            'channel' => 'required|in:email,whatsapp,both',
            'scheduled_time' => 'required|date|after:now',
        ]);

        $warning = EarlyWarning::create($request->all());

        return redirect()->route('admin.early-warnings.index')
            ->with('success', 'Early warning created successfully. It will be sent at ' . $warning->scheduled_time);
    }

    /**
     * Edit warning
     */
    public function edit(EarlyWarning $earlyWarning)
    {
        $customers = Customer::where('enable_early_warning', true)->get();
        $bookings = Booking::where('status', '!=', 'completed')->get();
        
        return view('admin.early-warnings.edit', compact('earlyWarning', 'customers', 'bookings'));
    }

    /**
     * Update warning
     */
    public function update(Request $request, EarlyWarning $earlyWarning)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'booking_id' => 'required|exists:bookings,id',
            'warning_type' => 'required|in:appointment_reminder,payment_reminder,treatment_follow_up',
            'channel' => 'required|in:email,whatsapp,both',
            'scheduled_time' => 'required|date',
        ]);

        $earlyWarning->update($request->all());

        return redirect()->route('admin.early-warnings.index')
            ->with('success', 'Early warning updated successfully');
    }

    /**
     * Send warning immediately
     */
    public function send(Request $request, EarlyWarning $earlyWarning)
    {
        try {
            $this->notificationService->sendWarning($earlyWarning);
            
            return redirect()->back()
                ->with('success', 'Warning sent successfully');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to send warning: ' . $e->getMessage());
        }
    }

    /**
     * Delete warning
     */
    public function destroy(EarlyWarning $earlyWarning)
    {
        $earlyWarning->delete();

        return redirect()->route('admin.early-warnings.index')
            ->with('success', 'Early warning deleted successfully');
    }

    /**
     * Enable warning untuk customer
     */
    public function enableForCustomer(Request $request, Customer $customer)
    {
        $request->validate([
            'warning_notification_type' => 'required|in:email,whatsapp,both',
            'whatsapp_number' => 'nullable|required_if:warning_notification_type,whatsapp,both|regex:/^\+62[0-9]{9,12}$/',
        ]);

        $customer->update([
            'enable_early_warning' => true,
            'warning_notification_type' => $request->input('warning_notification_type'),
            'whatsapp_number' => $request->input('whatsapp_number'),
        ]);

        return redirect()->back()
            ->with('success', 'Early warning enabled for ' . $customer->name);
    }

    /**
     * Disable warning untuk customer
     */
    public function disableForCustomer(Customer $customer)
    {
        $customer->update([
            'enable_early_warning' => false,
        ]);

        return redirect()->back()
            ->with('success', 'Early warning disabled for ' . $customer->name);
    }
}
