<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Treatment;
use App\Models\Customer;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OwnerController;


class SuperAdminController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $totalTreatments = Treatment::count();
        $totalCustomers = Customer::count();
        $totalBookings = Booking::count();
        $totalPayments = Payment::count();

        $deletedTreatments = Treatment::onlyTrashed()->count();
        $deletedCustomers = Customer::onlyTrashed()->count();
        $deletedBookings = Booking::onlyTrashed()->count();
        $deletedPayments = Payment::onlyTrashed()->count();

        return view('superadmin.dashboard', compact(
            'user',
            'totalTreatments',
            'totalCustomers',
            'totalBookings',
            'totalPayments',
            'deletedTreatments',
            'deletedCustomers',
            'deletedBookings',
            'deletedPayments'
        ));
    }

    public function restore()
    {
        $deletedTreatments = Treatment::onlyTrashed()->get();
        $deletedCustomers = Customer::onlyTrashed()->get();
        $deletedBookings = Booking::onlyTrashed()->get();
        $deletedPayments = Payment::onlyTrashed()->get();

        return view('superadmin.restore', compact(
            'deletedTreatments',
            'deletedCustomers',
            'deletedBookings',
            'deletedPayments'
        ));
    }

    public function restoreTreatments(Request $request)
    {
        $ids = $request->input('treatment_ids', []);

        if (empty($ids)) {
            return redirect()->back()->with('error', 'No treatments selected for restoration.');
        }

        Treatment::whereIn('id', $ids)->onlyTrashed()->restore();

        return redirect()->back()->with('success', 'Selected treatments restored successfully.');
    }

    public function restoreCustomers(Request $request)
    {
        $ids = $request->input('customer_ids', []);

        if (empty($ids)) {
            return redirect()->back()->with('error', 'No customers selected for restoration.');
        }

        Customer::whereIn('id', $ids)->onlyTrashed()->restore();

        return redirect()->back()->with('success', 'Selected customers restored successfully.');
    }

    public function restoreBookings(Request $request)
    {
        $ids = $request->input('booking_ids', []);

        if (empty($ids)) {
            return redirect()->back()->with('error', 'No bookings selected for restoration.');
        }

        Booking::whereIn('id', $ids)->onlyTrashed()->restore();

        return redirect()->back()->with('success', 'Selected bookings restored successfully.');
    }

    public function restorePayments(Request $request)
    {
        $ids = $request->input('payment_ids', []);

        if (empty($ids)) {
            return redirect()->back()->with('error', 'No payments selected for restoration.');
        }

        Payment::whereIn('id', $ids)->onlyTrashed()->restore();

        return redirect()->back()->with('success', 'Selected payments restored successfully.');
    }

    public function restoreAll()
    {
        // Restore all soft deleted records
        Treatment::onlyTrashed()->restore();
        Customer::onlyTrashed()->restore();
        Booking::onlyTrashed()->restore();
        Payment::onlyTrashed()->restore();

        return redirect()->back()->with('success', 'All deleted records restored successfully.');
    }

    public function permanentDeleteTreatments(Request $request)
    {
        $ids = $request->input('treatment_ids', []);

        if (empty($ids)) {
            return redirect()->back()->with('error', 'No treatments selected for permanent deletion.');
        }

        Treatment::whereIn('id', $ids)->onlyTrashed()->forceDelete();

        return redirect()->back()->with('success', 'Selected treatments permanently deleted.');
    }

    public function permanentDeleteCustomers(Request $request)
    {
        $ids = $request->input('customer_ids', []);

        if (empty($ids)) {
            return redirect()->back()->with('error', 'No customers selected for permanent deletion.');
        }

        Customer::whereIn('id', $ids)->onlyTrashed()->forceDelete();

        return redirect()->back()->with('success', 'Selected customers permanently deleted.');
    }

    public function permanentDeleteBookings(Request $request)
    {
        $ids = $request->input('booking_ids', []);

        if (empty($ids)) {
            return redirect()->back()->with('error', 'No bookings selected for permanent deletion.');
        }

        Booking::whereIn('id', $ids)->onlyTrashed()->forceDelete();

        return redirect()->back()->with('success', 'Selected bookings permanently deleted.');
    }

    public function permanentDeletePayments(Request $request)
    {
        $ids = $request->input('payment_ids', []);

        if (empty($ids)) {
            return redirect()->back()->with('error', 'No payments selected for permanent deletion.');
        }

        Payment::whereIn('id', $ids)->onlyTrashed()->forceDelete();

        return redirect()->back()->with('success', 'Selected payments permanently deleted.');
    }

    // SuperAdmin has full access to Admin functionality
    public function adminDashboard()
    {
        $user = Auth::user();
        $totalTreatments = Treatment::count();
        $totalCustomers = Customer::count();
        $totalBookings = Booking::count();
        $recentBookings = Booking::with(['customer', 'treatment'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('user', 'totalTreatments', 'totalCustomers', 'totalBookings', 'recentBookings'));
    }

    public function adminTreatments()
    {
        $treatments = Treatment::all();
        return view('admin.treatments.index', compact('treatments'));
    }

    public function adminCustomers()
    {
        $customers = Customer::all();
        return view('admin.customers.index', compact('customers'));
    }

    public function adminBookings()
    {
        $bookings = Booking::with(['customer', 'treatment'])->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    // SuperAdmin has full access to Owner functionality
    public function ownerDashboard()
    {
        $user = Auth::user();
        $totalRevenue = Payment::sum('amount');
        $totalBookings = Booking::count();
        $totalCustomers = Customer::count();
        $recentPayments = Payment::with(['booking.customer', 'booking.treatment'])->latest()->take(5)->get();

        return view('owner.dashboard', compact('user', 'totalRevenue', 'totalBookings', 'totalCustomers', 'recentPayments'));
    }

    public function ownerReports()
    {
        $totalRevenue = Payment::sum('amount');
        $totalBookings = Booking::count();
        $totalCustomers = Customer::count();
        $bookingsByStatus = Booking::selectRaw('status, COUNT(*) as count')->groupBy('status')->get();

        return view('owner.reports.index', compact('totalRevenue', 'totalBookings', 'totalCustomers', 'bookingsByStatus'));
    }

    public function ownerFinancialReports()
    {
        $payments = Payment::with(['booking.customer', 'booking.treatment'])->get();
        $totalRevenue = Payment::sum('amount');
        $averagePayment = Payment::avg('amount');

        return view('owner.reports.financial', compact('payments', 'totalRevenue', 'averagePayment'));
    }

    // SuperAdmin has access to all CRUD operations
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
            'booking_datetime' => 'required|datetime',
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
            'booking_datetime' => 'required|datetime',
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

    // Leave management
    public function adminLeaves()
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

        return redirect()->route('superadmin.admin.leaves')->with('success', 'Leave type created successfully.');
    }

    public function editLeave($type)
    {
        $leaves = json_decode(file_get_contents(storage_path('app/leaves.json')), true);
        $leave = $leaves[$type] ?? null;

        if (!$leave) {
            return redirect()->route('superadmin.admin.leaves')->with('error', 'Leave type not found.');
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

            return redirect()->route('superadmin.admin.leaves')->with('success', 'Leave type updated successfully.');
        }

        return redirect()->route('superadmin.admin.leaves')->with('error', 'Leave type not found.');
    }

    public function destroyLeave($type)
    {
        $leaves = json_decode(file_get_contents(storage_path('app/leaves.json')), true);

        if (isset($leaves[$type])) {
            unset($leaves[$type]);
            file_put_contents(storage_path('app/leaves.json'), json_encode($leaves, JSON_PRETTY_PRINT));

            return redirect()->route('superadmin.admin.leaves')->with('success', 'Leave type deleted successfully.');
        }

        return redirect()->route('superadmin.admin.leaves')->with('error', 'Leave type not found.');
    }

    public function leaveTypes()
    {
        $leaves = json_decode(file_get_contents(storage_path('app/leaves.json')), true);
        return view('admin.leaves.types', compact('leaves'));
    }

    // Payment CRUD
    public function adminPayments()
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

        return redirect()->route('superadmin.admin.payments')->with('success', 'Payment created successfully.');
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

        return redirect()->route('superadmin.admin.payments')->with('success', 'Payment updated successfully.');
    }

    public function destroyPayment(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('superadmin.admin.payments')->with('success', 'Payment deleted successfully.');
    }
}
