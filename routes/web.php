<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\SuperAdminController;

// Public routes
Route::get('/', function () {
    return view('auth.login');
})->name('home');

// Image Upload Routes
Route::post('/image/crop', [\App\Http\Controllers\ImageUploadController::class, 'crop'])->name('image.crop');
Route::post('/image/preview', [\App\Http\Controllers\ImageUploadController::class, 'preview'])->name('image.preview');
Route::post('/image/delete', [\App\Http\Controllers\ImageUploadController::class, 'delete'])->name('image.delete');
Route::post('/upload-image', [ImageUploadController::class, 'upload'])->name('image.upload');



// Authentication routes
Route::get('/login', function () {
    return view('auth.login');
})->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->withoutMiddleware('csrf');
Route::get('/register', function () {
    return view('auth.register');
})->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin routes (admin, owner, superadmin can access)
Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Treatment management
    Route::get('/treatments', [AdminController::class, 'treatments'])->name('treatments');
    Route::get('/treatments/create', [AdminController::class, 'createTreatment'])->name('treatments.create');
    Route::post('/treatments', [AdminController::class, 'storeTreatment'])->name('treatments.store');
    Route::get('/treatments/{treatment}/edit', [AdminController::class, 'editTreatment'])->name('treatments.edit');
    Route::put('/treatments/{treatment}', [AdminController::class, 'updateTreatment'])->name('treatments.update');
    Route::delete('/treatments/{treatment}', [AdminController::class, 'destroyTreatment'])->name('treatments.destroy');

    // Customer management
    Route::get('/customers', [AdminController::class, 'customers'])->name('customers');
    Route::get('/customers/create', [AdminController::class, 'createCustomer'])->name('customers.create');
    Route::post('/customers', [AdminController::class, 'storeCustomer'])->name('customers.store');
    Route::get('/customers/{customer}/edit', [AdminController::class, 'editCustomer'])->name('customers.edit');
    Route::put('/customers/{customer}', [AdminController::class, 'updateCustomer'])->name('customers.update');
    Route::delete('/customers/{customer}', [AdminController::class, 'destroyCustomer'])->name('customers.destroy');

    // Booking management
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');
    Route::get('/bookings/create', [AdminController::class, 'createBooking'])->name('bookings.create');
    Route::post('/bookings', [AdminController::class, 'storeBooking'])->name('bookings.store');
    Route::get('/bookings/{booking}/edit', [AdminController::class, 'editBooking'])->name('bookings.edit');
    Route::put('/bookings/{booking}', [AdminController::class, 'updateBooking'])->name('bookings.update');
    Route::delete('/bookings/{booking}', [AdminController::class, 'destroyBooking'])->name('bookings.destroy');

    // Payment management
    Route::get('/payments', [AdminController::class, 'payments'])->name('payments');
    Route::get('/payments/create', [AdminController::class, 'createPayment'])->name('payments.create');
    Route::post('/payments', [AdminController::class, 'storePayment'])->name('payments.store');
    Route::get('/payments/{payment}/edit', [AdminController::class, 'editPayment'])->name('payments.edit');
    Route::put('/payments/{payment}', [AdminController::class, 'updatePayment'])->name('payments.update');
    Route::delete('/payments/{payment}', [AdminController::class, 'destroyPayment'])->name('payments.destroy');

    // Leave management
    Route::get('/leaves', [AdminController::class, 'leaves'])->name('leaves');
    Route::get('/leaves/create', [AdminController::class, 'createLeave'])->name('leaves.create');
    Route::post('/leaves', [AdminController::class, 'storeLeave'])->name('leaves.store');
    Route::get('/leaves/{leave}/edit', [AdminController::class, 'editLeave'])->name('leaves.edit');
    Route::put('/leaves/{leave}', [AdminController::class, 'updateLeave'])->name('leaves.edit');
    Route::delete('/leaves/{leave}', [AdminController::class, 'destroyLeave'])->name('leaves.destroy');
    Route::get('/leaves/types', [AdminController::class, 'leaveTypes'])->name('leaves.types');

    // Early Warning System
    Route::get('/early-warnings', [\App\Http\Controllers\EarlyWarningController::class, 'index'])->name('early-warnings.index');
    Route::get('/early-warnings/create', [\App\Http\Controllers\EarlyWarningController::class, 'create'])->name('early-warnings.create');
    Route::post('/early-warnings', [\App\Http\Controllers\EarlyWarningController::class, 'store'])->name('early-warnings.store');
    Route::get('/early-warnings/{earlyWarning}/edit', [\App\Http\Controllers\EarlyWarningController::class, 'edit'])->name('early-warnings.edit');
    Route::put('/early-warnings/{earlyWarning}', [\App\Http\Controllers\EarlyWarningController::class, 'update'])->name('early-warnings.update');
    Route::post('/early-warnings/{earlyWarning}/send', [\App\Http\Controllers\EarlyWarningController::class, 'send'])->name('early-warnings.send');
    Route::delete('/early-warnings/{earlyWarning}', [\App\Http\Controllers\EarlyWarningController::class, 'destroy'])->name('early-warnings.destroy');
});

// Owner routes (owner and superadmin can access)
Route::middleware(['role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerController::class, 'dashboard'])->name('dashboard');

    // Financial reports (read-only for admin, full access for owner)
    Route::get('/reports', [OwnerController::class, 'reports'])->name('reports');
    Route::get('/reports/financial', [OwnerController::class, 'financialReports'])->name('reports.financial');
    Route::get('/reports/export', [OwnerController::class, 'exportReports'])->name('reports.export');
});

// SuperAdmin routes (only superadmin can access) - SuperAdmin has access to ALL routes
Route::middleware(['role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');

    // System restore functionality
    Route::get('/restore', [SuperAdminController::class, 'restore'])->name('restore');
    Route::post('/restore/treatments', [SuperAdminController::class, 'restoreTreatments'])->name('restore.treatments');
    Route::post('/restore/customers', [SuperAdminController::class, 'restoreCustomers'])->name('restore.customers');
    Route::post('/restore/bookings', [SuperAdminController::class, 'restoreBookings'])->name('restore.bookings');
    Route::post('/restore/payments', [SuperAdminController::class, 'restorePayments'])->name('restore.payments');
    Route::post('/restore/all', [SuperAdminController::class, 'restoreAll'])->name('restore.all');
    Route::post('/permanent-delete/treatments', [SuperAdminController::class, 'permanentDeleteTreatments'])->name('permanent-delete.treatments');
    Route::post('/permanent-delete/customers', [SuperAdminController::class, 'permanentDeleteCustomers'])->name('permanent-delete.customers');
    Route::post('/permanent-delete/bookings', [SuperAdminController::class, 'permanentDeleteBookings'])->name('permanent-delete.bookings');
    Route::post('/permanent-delete/payments', [SuperAdminController::class, 'permanentDeletePayments'])->name('permanent-delete.payments');

    // SuperAdmin also has access to ALL admin and owner routes
    Route::get('/admin/dashboard', [SuperAdminController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('/admin/treatments', [SuperAdminController::class, 'adminTreatments'])->name('admin.treatments');
    Route::get('/admin/treatments/create', [SuperAdminController::class, 'createTreatment'])->name('admin.treatments.create');
    Route::post('/admin/treatments', [SuperAdminController::class, 'storeTreatment'])->name('admin.treatments.store');
    Route::get('/admin/treatments/{treatment}/edit', [SuperAdminController::class, 'editTreatment'])->name('admin.treatments.edit');
    Route::put('/admin/treatments/{treatment}', [SuperAdminController::class, 'updateTreatment'])->name('admin.treatments.update');
    Route::delete('/admin/treatments/{treatment}', [SuperAdminController::class, 'destroyTreatment'])->name('admin.treatments.destroy');

    Route::get('/admin/customers', [SuperAdminController::class, 'adminCustomers'])->name('admin.customers');
    Route::get('/admin/customers/create', [SuperAdminController::class, 'createCustomer'])->name('admin.customers.create');
    Route::post('/admin/customers', [SuperAdminController::class, 'storeCustomer'])->name('admin.customers.store');
    Route::get('/admin/customers/{customer}/edit', [SuperAdminController::class, 'editCustomer'])->name('admin.customers.edit');
    Route::put('/admin/customers/{customer}', [SuperAdminController::class, 'updateCustomer'])->name('admin.customers.update');
    Route::delete('/admin/customers/{customer}', [SuperAdminController::class, 'destroyCustomer'])->name('admin.customers.destroy');

    Route::get('/admin/bookings', [SuperAdminController::class, 'adminBookings'])->name('admin.bookings');
    Route::get('/admin/bookings/create', [SuperAdminController::class, 'createBooking'])->name('admin.bookings.create');
    Route::post('/admin/bookings', [SuperAdminController::class, 'storeBooking'])->name('admin.bookings.store');
    Route::get('/admin/bookings/{booking}/edit', [SuperAdminController::class, 'editBooking'])->name('admin.bookings.edit');
    Route::put('/admin/bookings/{booking}', [SuperAdminController::class, 'updateBooking'])->name('admin.bookings.update');
    Route::delete('/admin/bookings/{booking}', [SuperAdminController::class, 'destroyBooking'])->name('admin.bookings.destroy');

    Route::get('/owner/dashboard', [SuperAdminController::class, 'ownerDashboard'])->name('owner.dashboard');
    Route::get('/owner/reports', [SuperAdminController::class, 'ownerReports'])->name('owner.reports');
    Route::get('/owner/reports/financial', [SuperAdminController::class, 'ownerFinancialReports'])->name('owner.reports.financial');

    // Leave management
    Route::get('/admin/leaves', [SuperAdminController::class, 'adminLeaves'])->name('admin.leaves');
    Route::get('/admin/leaves/create', [SuperAdminController::class, 'createLeave'])->name('admin.leaves.create');
    Route::post('/admin/leaves', [SuperAdminController::class, 'storeLeave'])->name('admin.leaves.store');
    Route::get('/admin/leaves/{type}/edit', [SuperAdminController::class, 'editLeave'])->name('admin.leaves.edit');
    Route::put('/admin/leaves/{type}', [SuperAdminController::class, 'updateLeave'])->name('admin.leaves.update');
    Route::delete('/admin/leaves/{type}', [SuperAdminController::class, 'destroyLeave'])->name('admin.leaves.destroy');
    Route::get('/admin/leaves/types', [SuperAdminController::class, 'leaveTypes'])->name('admin.leaves.types');

    // Payment management
    Route::get('/admin/payments', [SuperAdminController::class, 'adminPayments'])->name('admin.payments');
    Route::get('/admin/payments/create', [SuperAdminController::class, 'createPayment'])->name('admin.payments.create');
    Route::post('/admin/payments', [SuperAdminController::class, 'storePayment'])->name('admin.payments.store');
    Route::get('/admin/payments/{payment}/edit', [SuperAdminController::class, 'editPayment'])->name('admin.payments.edit');
    Route::put('/admin/payments/{payment}', [SuperAdminController::class, 'updatePayment'])->name('admin.payments.update');
    Route::delete('/admin/payments/{payment}', [SuperAdminController::class, 'destroyPayment'])->name('admin.payments.destroy');
});