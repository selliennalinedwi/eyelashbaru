<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Treatment;
use App\Models\Customer;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $totalTreatments = Treatment::count();
        $totalCustomers = Customer::count();
        $totalBookings = Booking::count();
        $recentBookings = Booking::with(['customer', 'treatment'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('user', 'totalTreatments', 'totalCustomers', 'totalBookings', 'recentBookings'));
    }

    // Treatment CRUD
    public function treatments()
    {
        $treatments = Treatment::all();
        return view('admin.treatments.index', compact('treatments'));
    }

    public function createTreatment()
    {
        return view('admin.treatments.create');
    }

    public function storeTreatment(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
            'is_active' => 'boolean',
        ]);

        Treatment::create($request->all());

        return redirect()->route('admin.treatments')->with('success', 'Treatment created successfully.');
    }

    public function editTreatment(Treatment $treatment)
    {
        return view('admin.treatments.edit', compact('treatment'));
    }

    public function updateTreatment(Request $request, Treatment $treatment)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $treatment->update($request->all());

        return redirect()->route('admin.treatments')->with('success', 'Treatment updated successfully.');
    }

    public function destroyTreatment(Treatment $treatment)
    {
        $treatment->delete();

        return redirect()->route('admin.treatments')->with('success', 'Treatment deleted successfully.');
    }

    // Customer CRUD
    public function customers()
    {
        $customers = Customer::all();
        return view('admin.customers.index', compact('customers'));
    }

    public function createCustomer()
    {
        return view('admin.customers.create');
    }

    public function storeCustomer(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:customers',
            'phone' => 'required|string|max:20',
            'date_of_birth' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        Customer::create($request->all());

        return redirect()->route('admin.customers')->with('success', 'Customer created successfully.');
    }

    public function editCustomer(Customer $customer)
    {
        return view('admin.customers.edit', compact('customer'));
    }

    public function updateCustomer(Request $request, Customer $customer)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:customers,email,' . $customer->id,
            'phone' => 'required|string|max:20',
            'date_of_birth' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $customer->update($request->all());

        return redirect()->route('admin.customers')->with('success', 'Customer updated successfully.');
    }

    public function destroyCustomer(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('admin.customers')->with('success', 'Customer deleted successfully.');
    }

    // Booking CRUD
    public function bookings()
    {
        $bookings = Booking::with(['customer', 'treatment'])->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function createBooking()
    {
        $customers = Customer::all();
        $treatments = Treatment::where('is_active', true)->get();
        return view('admin.bookings.create', compact('customers', 'treatments'));
    }

    public function storeBooking(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'treatment_id' => 'required|exists:treatments,id',
            'booking_datetime' => 'required|date',
            'status' => 'required|in:pending,confirmed,completed,cancelled',
            'notes' => 'nullable|string',
        ]);

        Booking::create($request->all());

        return redirect()->route('admin.bookings')->with('success', 'Booking created successfully.');
    }

    public function editBooking(Booking $booking)
    {
        $customers = Customer::all();
        $treatments = Treatment::where('is_active', true)->get();
        return view('admin.bookings.edit', compact('booking', 'customers', 'treatments'));
    }

    public function updateBooking(Request $request, Booking $booking)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'treatment_id' => 'required|exists:treatments,id',
            'booking_datetime' => 'required|date',
            'status' => 'required|in:pending,confirmed,completed,cancelled',
            'notes' => 'nullable|string',
        ]);

        $booking->update($request->all());

        return redirect()->route('admin.bookings')->with('success', 'Booking updated successfully.');
    }

    public function destroyBooking(Booking $booking)
    {
        $booking->delete();

        return redirect()->route('admin.bookings')->with('success', 'Booking deleted successfully.');
    }

    // Payment CRUD
    public function payments()
    {
        $payments = Payment::with(['booking.customer', 'booking.treatment'])->get();
        return view('admin.payments.index', compact('payments'));
    }

    public function createPayment()
    {
        $bookings = Booking::all();
        return view('admin.payments.create', compact('bookings'));
    }

    public function storePayment(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string|max:255',
            'status' => 'required|in:pending,completed,failed',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        Payment::create($request->all());

        return redirect()->route('admin.payments')->with('success', 'Payment created successfully.');
    }

    public function editPayment(Payment $payment)
    {
        $bookings = Booking::all();
        return view('admin.payments.edit', compact('payment', 'bookings'));
    }

    public function updatePayment(Request $request, Payment $payment)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string|max:255',
            'status' => 'required|in:pending,completed,failed',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $payment->update($request->all());

        return redirect()->route('admin.payments')->with('success', 'Payment updated successfully.');
    }

    public function destroyPayment(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('admin.payments')->with('success', 'Payment deleted successfully.');
    }

    // Leave management
    public function leaves()
    {
        $leaves = json_decode(file_get_contents(storage_path('app/leaves.json')), true);
        return view('admin.leaves.index', compact('leaves'));
    }

    public function createLeave()
    {
        return view('admin.leaves.create');
    }

    public function storeLeave(Request $request)
    {
        $request->validate([
            'type' => 'required|string|max:255',
            'description' => 'required|string',
            'duration' => 'required|string|max:255',
            'requirements' => 'required|string',
            'approval' => 'required|string',
        ]);

        $leaves = json_decode(file_get_contents(storage_path('app/leaves.json')), true);
        $leaves[$request->type] = [
            'description' => $request->description,
            'duration' => $request->duration,
            'requirements' => $request->requirements,
            'approval' => $request->approval,
        ];

        file_put_contents(storage_path('app/leaves.json'), json_encode($leaves, JSON_PRETTY_PRINT));

        return redirect()->route('admin.leaves')->with('success', 'Leave type created successfully.');
    }

    public function editLeave($type)
    {
        $leaves = json_decode(file_get_contents(storage_path('app/leaves.json')), true);
        $leave = $leaves[$type] ?? null;

        if (!$leave) {
            return redirect()->route('admin.leaves')->with('error', 'Leave type not found.');
        }

        return view('admin.leaves.edit', compact('leave', 'type'));
    }

    public function updateLeave(Request $request, $type)
    {
        $request->validate([
            'description' => 'required|string',
            'duration' => 'required|string|max:255',
            'requirements' => 'required|string',
            'approval' => 'required|string',
        ]);

        $leaves = json_decode(file_get_contents(storage_path('app/leaves.json')), true);

        if (isset($leaves[$type])) {
            $leaves[$type] = [
                'description' => $request->description,
                'duration' => $request->duration,
                'requirements' => $request->requirements,
                'approval' => $request->approval,
            ];

            file_put_contents(storage_path('app/leaves.json'), json_encode($leaves, JSON_PRETTY_PRINT));

            return redirect()->route('admin.leaves')->with('success', 'Leave type updated successfully.');
        }

        return redirect()->route('admin.leaves')->with('error', 'Leave type not found.');
    }

    public function destroyLeave($type)
    {
        $leaves = json_decode(file_get_contents(storage_path('app/leaves.json')), true);

        if (isset($leaves[$type])) {
            unset($leaves[$type]);
            file_put_contents(storage_path('app/leaves.json'), json_encode($leaves, JSON_PRETTY_PRINT));

            return redirect()->route('admin.leaves')->with('success', 'Leave type deleted successfully.');
        }

        return redirect()->route('admin.leaves')->with('error', 'Leave type not found.');
    }

    public function leaveTypes()
    {
        $leaves = json_decode(file_get_contents(storage_path('app/leaves.json')), true);
        return view('admin.leaves.types', compact('leaves'));
    }
}
