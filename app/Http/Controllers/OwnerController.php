<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Treatment;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class OwnerController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $totalRevenue = Payment::where('status', 'completed')->sum('amount');
        $totalBookings = Booking::count();
        $totalCustomers = Customer::count();
        $totalTreatments = Treatment::count();

        $monthlyRevenue = Payment::where('status', 'completed')
            ->whereYear('payment_date', Carbon::now()->year)
            ->whereMonth('payment_date', Carbon::now()->month)
            ->sum('amount');

        $recentPayments = Payment::with(['booking.customer', 'booking.treatment'])
            ->latest()
            ->take(10)
            ->get();

        return view('owner.dashboard', compact(
            'user',
            'totalRevenue',
            'totalBookings',
            'totalCustomers',
            'totalTreatments',
            'monthlyRevenue',
            'recentPayments'
        ));
    }

    public function reports()
    {
        return view('owner.reports.index');
    }

    public function financialReports(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        $payments = Payment::with(['booking.customer', 'booking.treatment'])
            ->whereBetween('payment_date', [$startDate, $endDate])
            ->where('status', 'completed')
            ->get();

        $totalRevenue = $payments->sum('amount');
        $totalTransactions = $payments->count();

        $revenueByTreatment = $payments->groupBy('booking.treatment.name')
            ->map(function ($payments) {
                return [
                    'revenue' => $payments->sum('amount'),
                    'count' => $payments->count(),
                ];
            });

        $revenueByDate = $payments->groupBy(function ($payment) {
            return $payment->payment_date->format('Y-m-d');
        })->map(function ($payments) {
            return [
                'revenue' => $payments->sum('amount'),
                'count' => $payments->count(),
            ];
        })->sortKeys();

        return view('owner.reports.financial', compact(
            'payments',
            'totalRevenue',
            'totalTransactions',
            'revenueByTreatment',
            'revenueByDate',
            'startDate',
            'endDate'
        ));
    }

    public function exportReports(Request $request)
    {
        $format = $request->get('format', 'csv');
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        $payments = Payment::with(['booking.customer', 'booking.treatment'])
            ->whereBetween('payment_date', [$startDate, $endDate])
            ->where('status', 'completed')
            ->get();

        if ($format === 'csv') {
            $filename = 'financial_report_' . $startDate . '_to_' . $endDate . '.csv';

            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ];

            $callback = function () use ($payments) {
                $file = fopen('php://output', 'w');

                fputcsv($file, ['Date', 'Customer', 'Treatment', 'Amount', 'Payment Method']);

                foreach ($payments as $payment) {
                    fputcsv($file, [
                        $payment->payment_date->format('Y-m-d'),
                        $payment->booking->customer->name,
                        $payment->booking->treatment->name,
                        $payment->amount,
                        $payment->payment_method,
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        return redirect()->back()->with('error', 'Unsupported export format.');
    }
}
