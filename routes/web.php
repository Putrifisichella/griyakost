<?php

use App\Http\Controllers\Admin\BillingController as AdminBillingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PropertyController as AdminPropertyController;
use App\Http\Controllers\Admin\RentalApplicationController as AdminRentalApplicationController;
use App\Http\Controllers\Admin\TenantController as AdminTenantController;
use App\Http\Controllers\Auth\InvitationActivationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PaymentNotificationController;
use App\Http\Controllers\Tenant\BillController as TenantBillController;
use App\Http\Controllers\Tenant\DashboardController as TenantDashboardController;
use App\Http\Controllers\Tenant\PaymentController as TenantPaymentController;
use App\Http\Controllers\Website\HomeController;
use App\Http\Controllers\Website\PropertyController;
use App\Http\Controllers\Website\RentalApplicationController;
use Illuminate\Support\Facades\Route;

// Website Publik
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/properti', [PropertyController::class, 'index'])
    ->name('website.properties.index');

Route::get('/properti/{slug}', [PropertyController::class, 'show'])
    ->name('website.properties.show');

Route::get('/ajukan-sewa', [RentalApplicationController::class, 'create'])
    ->name('website.rental-applications.create');

Route::post('/ajukan-sewa', [RentalApplicationController::class, 'store'])
    ->name('website.rental-applications.store');

// Autentikasi & Aktivasi Tautan Privat
Route::get('/login', [LoginController::class, 'show'])
    ->name('login');

Route::post('/login', [LoginController::class, 'store'])
    ->name('login.store');

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/aktivasi/{token}', [InvitationActivationController::class, 'show'])
    ->name('auth.activate.show');

Route::post('/aktivasi/{token}', [InvitationActivationController::class, 'store'])
    ->name('auth.activate.store');

// Payment Gateway Webhook
Route::post('/payment/notification', PaymentNotificationController::class)
    ->name('payment.notification');

// Portal Penghuni
Route::prefix('penghuni')
    ->middleware(['auth', 'role:tenant'])
    ->name('tenant.')
    ->group(function (): void {
        Route::get('/', [TenantDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/tagihan', [TenantBillController::class, 'index'])
            ->name('bills.index');

        Route::get('/tagihan/{bill}', [TenantBillController::class, 'show'])
            ->name('bills.show');

        Route::post('/tagihan/{bill}/bayar', [TenantPaymentController::class, 'store'])
            ->name('bills.pay');

        Route::get('/pembayaran/{payment}', [TenantPaymentController::class, 'checkout'])
            ->name('payments.checkout');

        Route::post('/pembayaran/{payment}/selesaikan', [TenantPaymentController::class, 'complete'])
            ->name('payments.complete');
    });

// Panel Admin / Pengelola
Route::prefix('admin')
    ->middleware(['auth', 'role:admin'])
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/properti', [AdminPropertyController::class, 'index'])
            ->name('properties.index');

        Route::get('/properti/{property}/edit', [AdminPropertyController::class, 'edit'])
            ->name('properties.edit');

        Route::put('/properti/{property}', [AdminPropertyController::class, 'update'])
            ->name('properties.update');

        Route::post('/properti/{property}/foto', [AdminPropertyController::class, 'storeImage'])
            ->name('properties.images.store');

        Route::patch('/properti/{property}/foto/{image}/utama', [AdminPropertyController::class, 'setPrimaryImage'])
            ->name('properties.images.primary');

        Route::delete('/properti/{property}/foto/{image}', [AdminPropertyController::class, 'destroyImage'])
            ->name('properties.images.destroy');

        Route::post('/properti/{property}/tipe-kamar', [AdminPropertyController::class, 'storeRoomType'])
            ->name('room-types.store');

        Route::put('/tipe-kamar/{roomType}', [AdminPropertyController::class, 'updateRoomType'])
            ->name('room-types.update');

        Route::post('/tipe-kamar/{roomType}/kamar', [AdminPropertyController::class, 'storeRoom'])
            ->name('rooms.store');

        Route::put('/kamar/{room}', [AdminPropertyController::class, 'updateRoom'])
            ->name('rooms.update');

        Route::delete('/kamar/{room}', [AdminPropertyController::class, 'destroyRoom'])
            ->name('rooms.destroy');

        Route::get('/pengajuan', [AdminRentalApplicationController::class, 'index'])
            ->name('applications.index');

        Route::get('/pengajuan/{application}', [AdminRentalApplicationController::class, 'show'])
            ->name('applications.show');

        Route::post('/pengajuan/{application}/setujui', [AdminRentalApplicationController::class, 'approve'])
            ->name('applications.approve');

        Route::post('/pengajuan/{application}/tolak', [AdminRentalApplicationController::class, 'reject'])
            ->name('applications.reject');

        Route::post('/pengajuan/{application}/undangan', [AdminRentalApplicationController::class, 'regenerateInvitation'])
            ->name('applications.invitation');

        Route::get('/penghuni', [AdminTenantController::class, 'index'])
            ->name('tenants.index');

        Route::get('/penghuni/{tenant}', [AdminTenantController::class, 'show'])
            ->name('tenants.show');

        Route::post('/penghuni/{tenant}/sewa', [AdminTenantController::class, 'storeRental'])
            ->name('tenants.rentals.store');

        Route::patch('/sewa/{rental}/status', [AdminTenantController::class, 'updateRentalStatus'])
            ->name('rentals.update-status');

        Route::post('/sewa/{rental}/tagihan', [AdminBillingController::class, 'generateForRental'])
            ->name('rentals.generate-bill');

        Route::get('/tagihan', [AdminBillingController::class, 'bills'])
            ->name('bills.index');

        Route::post('/tagihan/generate', [AdminBillingController::class, 'generateUpcoming'])
            ->name('bills.generate');

        Route::patch('/tagihan/{bill}/status', [AdminBillingController::class, 'updateBillStatus'])
            ->name('bills.update-status');

        Route::get('/pembayaran', [AdminBillingController::class, 'payments'])
            ->name('payments.index');
    });
