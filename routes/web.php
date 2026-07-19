<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\CareerController as AdminCareerController;
use App\Http\Controllers\Admin\DocumentController as AdminDocumentController;
use App\Http\Controllers\Admin\InvoiceController as AdminInvoiceController;
use App\Http\Controllers\Admin\PlatformUpdatesController as AdminPlatformUpdatesController;
use App\Http\Controllers\Admin\OperationsController as AdminOperationsController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\ShipmentController as AdminShipmentController;
use App\Http\Controllers\Admin\LorryReceiptController as AdminLorryReceiptController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Client\PortalController;
use App\Http\Controllers\Driver\DriverDashboardController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/services', [PublicController::class, 'services'])->name('services');
Route::get('/services/{service}', [PublicController::class, 'serviceDetail'])->name('services.detail');
Route::match(['get', 'post'], '/tracking', [PublicController::class, 'tracking'])->name('tracking');
Route::post('/tracking/barcode-validate', [PublicController::class, 'barcodeValidate'])->name('tracking.barcode.validate');
Route::match(['get', 'post'], '/quote', [PublicController::class, 'quote'])->name('quote');
Route::match(['get', 'post'], '/contact', [PublicController::class, 'contact'])->name('contact');
Route::get('/network', [PublicController::class, 'network'])->name('network');
Route::get('/industries', [PublicController::class, 'industries'])->name('industries');
Route::get('/faq', [PublicController::class, 'faq'])->name('faq');
Route::get('/careers', [PublicController::class, 'careers'])->name('careers');
Route::post('/careers/apply', [PublicController::class, 'applyCareer'])->name('careers.apply');
Route::get('/privacy-policy', [PublicController::class, 'privacyPolicy'])->name('privacy');
Route::get('/terms-of-service', [PublicController::class, 'terms'])->name('terms');
Route::get('/blog', [PublicController::class, 'blogIndex'])->name('blog.index');
Route::get('/blog/{slug}', [PublicController::class, 'blogShow'])->name('blog.show');

// Public Worker Registration Routes
Route::get('/worker-register', [\App\Http\Controllers\WorkerController::class, 'publicCreate'])->name('workers.register');
Route::post('/worker-register', [\App\Http\Controllers\WorkerController::class, 'publicStore'])->name('workers.register.store');

Route::middleware(['auth', 'role:customer'])->prefix('client')->name('client.')->group(function () {
    Route::get('/dashboard', [PortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard/export/{queue}/{format}', [PortalController::class, 'exportDashboardQueue'])
        ->middleware('throttle:20,1')
        ->name('dashboard.export');
    Route::get('/shipments', [PortalController::class, 'shipments'])->name('shipments');
    Route::post('/shipments/{shipment}/support-request', [PortalController::class, 'requestShipmentSupport'])->name('shipments.support');
    Route::get('/shipments/{shipment}/download', [PortalController::class, 'downloadShipment'])->name('shipments.download');
    Route::get('/book', [PortalController::class, 'bookShipment'])->name('book');
    Route::post('/book', [PortalController::class, 'storeShipment'])->name('book.store');
    Route::get('/invoices', [PortalController::class, 'invoices'])->name('invoices');
    Route::get('/invoices/{invoice}', [PortalController::class, 'showInvoice'])->name('invoices.show');
    Route::get('/invoices/{invoice}/download', [PortalController::class, 'downloadInvoice'])->name('invoices.download');
    Route::get('/payments', [PortalController::class, 'payments'])->name('payments');
    Route::get('/profile', [PortalController::class, 'profile'])->name('profile');
    Route::post('/pickup-request', [PortalController::class, 'pickupRequest'])->name('pickup.request');
    Route::delete('/notifications/{notification}', [PortalController::class, 'deleteNotification'])->name('notifications.delete');
    Route::delete('/notifications', [PortalController::class, 'clearNotifications'])->name('notifications.clear');
});

Route::middleware(['auth', 'role:super_admin,operations_manager,hub_manager'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/assign-driver', [AdminDashboardController::class, 'assignDriver'])
        ->middleware('permission:manage_drivers')
        ->name('dashboard.assign_driver');
    Route::get('/dashboard/export/{queue}/{format}', [AdminDashboardController::class, 'exportQueue'])
        ->middleware('throttle:30,1')
        ->name('dashboard.export');
    Route::get('/documents', [AdminDocumentController::class, 'index'])
        ->middleware('role:super_admin,operations_manager')
        ->name('documents.index');
    Route::post('/documents/quotation', [AdminDocumentController::class, 'generateQuotation'])
        ->middleware('role:super_admin,operations_manager')
        ->name('documents.quotation.generate');
    Route::get('/documents/quotation/download/{token}', [AdminDocumentController::class, 'downloadQuotation'])
        ->middleware('role:super_admin,operations_manager')
        ->name('documents.quotation.download');
    Route::post('/documents/notice', [AdminDocumentController::class, 'generateNotice'])
        ->middleware('role:super_admin,operations_manager')
        ->name('documents.notice.generate');
    Route::get('/documents/notice/download/{token}', [AdminDocumentController::class, 'downloadNotice'])
        ->middleware('role:super_admin,operations_manager')
        ->name('documents.notice.download');
    Route::resource('/shipments', AdminShipmentController::class);

    Route::get('/drivers', [AdminOperationsController::class, 'driversIndex'])->middleware('permission:manage_drivers')->name('drivers');
    Route::get('/drivers/create', [AdminOperationsController::class, 'driversCreate'])->middleware('permission:manage_drivers')->name('drivers.create');
    Route::post('/drivers', [AdminOperationsController::class, 'driversStore'])->middleware('permission:manage_drivers')->name('drivers.store');
    Route::get('/drivers/{driver}/edit', [AdminOperationsController::class, 'driversEdit'])->middleware('permission:manage_drivers')->name('drivers.edit');
    Route::put('/drivers/{driver}', [AdminOperationsController::class, 'driversUpdate'])->middleware('permission:manage_drivers')->name('drivers.update');
    Route::delete('/drivers/{driver}', [AdminOperationsController::class, 'driversDestroy'])->middleware('permission:manage_drivers')->name('drivers.destroy');

    Route::get('/vehicles', [AdminOperationsController::class, 'vehiclesIndex'])->middleware('permission:manage_vehicles')->name('vehicles');
    Route::get('/vehicles/create', [AdminOperationsController::class, 'vehiclesCreate'])->middleware('permission:manage_vehicles')->name('vehicles.create');
    Route::post('/vehicles', [AdminOperationsController::class, 'vehiclesStore'])->middleware('permission:manage_vehicles')->name('vehicles.store');
    Route::get('/vehicles/{vehicle}/edit', [AdminOperationsController::class, 'vehiclesEdit'])->middleware('permission:manage_vehicles')->name('vehicles.edit');
    Route::put('/vehicles/{vehicle}', [AdminOperationsController::class, 'vehiclesUpdate'])->middleware('permission:manage_vehicles')->name('vehicles.update');
    Route::delete('/vehicles/{vehicle}', [AdminOperationsController::class, 'vehiclesDestroy'])->middleware('permission:manage_vehicles')->name('vehicles.destroy');

    Route::get('/warehouses', [AdminOperationsController::class, 'warehousesIndex'])->middleware('permission:manage_warehouses')->name('warehouses');
    Route::get('/warehouses/create', [AdminOperationsController::class, 'warehousesCreate'])->middleware('permission:manage_warehouses')->name('warehouses.create');
    Route::post('/warehouses', [AdminOperationsController::class, 'warehousesStore'])->middleware('permission:manage_warehouses')->name('warehouses.store');
    Route::get('/warehouses/{warehouse}/edit', [AdminOperationsController::class, 'warehousesEdit'])->middleware('permission:manage_warehouses')->name('warehouses.edit');
    Route::put('/warehouses/{warehouse}', [AdminOperationsController::class, 'warehousesUpdate'])->middleware('permission:manage_warehouses')->name('warehouses.update');
    Route::delete('/warehouses/{warehouse}', [AdminOperationsController::class, 'warehousesDestroy'])->middleware('permission:manage_warehouses')->name('warehouses.destroy');

    Route::get('/hubs', [AdminOperationsController::class, 'hubsIndex'])->middleware('permission:manage_hubs')->name('hubs');
    Route::get('/hubs/create', [AdminOperationsController::class, 'hubsCreate'])->middleware('permission:manage_hubs')->name('hubs.create');
    Route::post('/hubs', [AdminOperationsController::class, 'hubsStore'])->middleware('permission:manage_hubs')->name('hubs.store');
    Route::get('/hubs/{hub}/edit', [AdminOperationsController::class, 'hubsEdit'])->middleware('permission:manage_hubs')->name('hubs.edit');
    Route::put('/hubs/{hub}', [AdminOperationsController::class, 'hubsUpdate'])->middleware('permission:manage_hubs')->name('hubs.update');
    Route::delete('/hubs/{hub}', [AdminOperationsController::class, 'hubsDestroy'])->middleware('permission:manage_hubs')->name('hubs.destroy');

    Route::get('/customers', [AdminOperationsController::class, 'customersIndex'])->middleware('permission:manage_customers')->name('customers');
    Route::get('/customers/create', [AdminOperationsController::class, 'customersCreate'])->middleware('permission:manage_customers')->name('customers.create');
    Route::post('/customers', [AdminOperationsController::class, 'customersStore'])->middleware('permission:manage_customers')->name('customers.store');
    Route::get('/customers/{customer}/edit', [AdminOperationsController::class, 'customersEdit'])->middleware('permission:manage_customers')->name('customers.edit');
    Route::put('/customers/{customer}', [AdminOperationsController::class, 'customersUpdate'])->middleware('permission:manage_customers')->name('customers.update');
    Route::delete('/customers/{customer}', [AdminOperationsController::class, 'customersDestroy'])->middleware('permission:manage_customers')->name('customers.destroy');

    Route::get('/access-management', [AdminOperationsController::class, 'accessManagement'])
        ->middleware('role:super_admin,operations_manager')
        ->name('access_management');
    Route::post('/access-management/driver', [AdminOperationsController::class, 'storeDriverAccount'])
        ->middleware('permission:manage_drivers')
        ->name('access_management.driver.store');
    Route::post('/access-management/warehouse-login', [AdminOperationsController::class, 'storeWarehouseLoginAccount'])
        ->middleware('permission:manage_warehouses')
        ->name('access_management.warehouse_login.store');
    Route::post('/access-management/operations-manager', [AdminOperationsController::class, 'storeOperationsManagerAccount'])
        ->middleware('role:super_admin')
        ->name('access_management.operations_manager.store');

    Route::get('/payments', [AdminPaymentController::class, 'index'])->middleware('permission:manage_payments')->name('payments');
    Route::post('/payments/{payment}/status', [AdminPaymentController::class, 'updateStatus'])->middleware('permission:manage_payments')->name('payments.status');

    Route::get('/invoices', [AdminInvoiceController::class, 'index'])->middleware('permission:manage_invoices')->name('invoices');
    Route::get('/invoices/create', [AdminInvoiceController::class, 'create'])->middleware('permission:manage_invoices')->name('invoices.create');
    Route::post('/invoices', [AdminInvoiceController::class, 'store'])->middleware('permission:manage_invoices')->name('invoices.store');
    Route::get('/invoices/{invoice}', [AdminInvoiceController::class, 'show'])->middleware('permission:manage_invoices')->name('invoices.show');
    Route::get('/invoices/{invoice}/download', [AdminInvoiceController::class, 'download'])->middleware('permission:manage_invoices')->name('invoices.download');
    Route::post('/invoices/{invoice}/status', [AdminInvoiceController::class, 'updateStatus'])->middleware('permission:manage_invoices')->name('invoices.status');
    Route::get('/tracking-logs', [AdminDashboardController::class, 'trackingLogs'])->middleware('permission:view_tracking_logs')->name('tracking_logs');
    Route::get('/pickup-requests', [AdminDashboardController::class, 'pickupRequests'])->middleware('permission:manage_pickup_requests')->name('pickup_requests');
    Route::post('/pickup-requests/{pickupRequest}/status', [AdminDashboardController::class, 'updatePickupStatus'])->middleware('permission:manage_pickup_requests')->name('pickup_requests.status');
    Route::get('/reports', [AdminDashboardController::class, 'reports'])->name('reports');
    Route::get('/analytics', [AdminDashboardController::class, 'analytics'])->name('analytics');
    Route::get('/platform-updates', [AdminPlatformUpdatesController::class, 'index'])
        ->middleware('role:super_admin,operations_manager,hub_manager')
        ->name('platform_updates');

    Route::get('/blog', [AdminBlogController::class, 'index'])->middleware('permission:manage_blog')->name('blog.index');
    Route::get('/blog/create', [AdminBlogController::class, 'create'])->middleware('permission:manage_blog')->name('blog.create');
    Route::post('/blog', [AdminBlogController::class, 'store'])->middleware('permission:manage_blog')->name('blog.store');
    Route::get('/blog/{blog}/edit', [AdminBlogController::class, 'edit'])->middleware('permission:manage_blog')->name('blog.edit');
    Route::put('/blog/{blog}', [AdminBlogController::class, 'update'])->middleware('permission:manage_blog')->name('blog.update');
    Route::delete('/blog/{blog}', [AdminBlogController::class, 'destroy'])->middleware('permission:manage_blog')->name('blog.destroy');

    Route::get('/careers', [AdminCareerController::class, 'index'])
        ->middleware('role:super_admin,operations_manager')
        ->name('careers.index');
    Route::get('/careers/create', [AdminCareerController::class, 'create'])
        ->middleware('role:super_admin,operations_manager')
        ->name('careers.create');
    Route::post('/careers', [AdminCareerController::class, 'store'])
        ->middleware('role:super_admin,operations_manager')
        ->name('careers.store');
    Route::get('/careers/{career}/edit', [AdminCareerController::class, 'edit'])
        ->middleware('role:super_admin,operations_manager')
        ->name('careers.edit');
    Route::put('/careers/{career}', [AdminCareerController::class, 'update'])
        ->middleware('role:super_admin,operations_manager')
        ->name('careers.update');
    Route::delete('/careers/{career}', [AdminCareerController::class, 'destroy'])
        ->middleware('role:super_admin,operations_manager')
        ->name('careers.destroy');
    Route::post('/careers/applications/{application}', [AdminCareerController::class, 'updateApplication'])
        ->middleware('role:super_admin,operations_manager')
        ->name('careers.applications.update');
    Route::delete('/careers/applications/{application}', [AdminCareerController::class, 'destroyApplication'])
        ->middleware('role:super_admin,operations_manager')
        ->name('careers.applications.destroy');

    // Worker Onboarding Routes
    Route::resource('/workers', \App\Http\Controllers\WorkerController::class);
    Route::post('/workers/{worker}/approve', [\App\Http\Controllers\WorkerController::class, 'approve'])
        ->middleware('role:super_admin,operations_manager,hub_manager')
        ->name('workers.approve');
    Route::post('/workers/{worker}/reject', [\App\Http\Controllers\WorkerController::class, 'reject'])
        ->middleware('role:super_admin,operations_manager,hub_manager')
        ->name('workers.reject');
    Route::post('/workers/{worker}/toggle-status', [\App\Http\Controllers\WorkerController::class, 'toggleStatus'])
        ->middleware('role:super_admin,operations_manager,hub_manager')
        ->name('workers.toggle_status');
    
    // Document Upload Routes
    Route::post('/documents', [\App\Http\Controllers\DocumentController::class, 'store'])
        ->name('documents.store');
    Route::post('/documents/{document}/verify', [\App\Http\Controllers\DocumentController::class, 'verify'])
        ->middleware('role:super_admin,operations_manager,hub_manager')
        ->name('documents.verify');
    Route::delete('/documents/{document}', [\App\Http\Controllers\DocumentController::class, 'destroy'])
        ->name('documents.destroy');
    Route::get('/documents/{document}/download', [\App\Http\Controllers\DocumentController::class, 'download'])
        ->name('documents.download');

    // Lorry Receipt Routes
    Route::get('/lorry-receipts', [AdminLorryReceiptController::class, 'index'])->name('lorry_receipts.index');
    Route::get('/lorry-receipts/create', [AdminLorryReceiptController::class, 'create'])->name('lorry_receipts.create');
    Route::post('/lorry-receipts', [AdminLorryReceiptController::class, 'store'])->name('lorry_receipts.store');
    Route::post('/lorry-receipts/autosave', [AdminLorryReceiptController::class, 'autosave'])->name('lorry_receipts.autosave');
    Route::get('/lorry-receipts/{lorryReceipt}', [AdminLorryReceiptController::class, 'show'])->name('lorry_receipts.show');
    Route::get('/lorry-receipts/{lorryReceipt}/edit', [AdminLorryReceiptController::class, 'edit'])->name('lorry_receipts.edit');
    Route::put('/lorry-receipts/{lorryReceipt}', [AdminLorryReceiptController::class, 'update'])->name('lorry_receipts.update');
    Route::get('/lorry-receipts/{lorryReceipt}/download', [AdminLorryReceiptController::class, 'download'])->name('lorry_receipts.download');
    Route::post('/lorry-receipts/{lorryReceipt}/duplicate', [AdminLorryReceiptController::class, 'duplicate'])->name('lorry_receipts.duplicate');
    Route::delete('/lorry-receipts/{lorryReceipt}', [AdminLorryReceiptController::class, 'destroy'])->name('lorry_receipts.destroy');

    Route::delete('/notifications/{notification}', [AdminDashboardController::class, 'deleteNotification'])
        ->name('notifications.delete');
    Route::delete('/notifications', [AdminDashboardController::class, 'clearNotifications'])
        ->name('notifications.clear');
});

Route::middleware(['auth', 'role:driver'])->prefix('driver')->name('driver.')->group(function () {
    Route::get('/dashboard', [DriverDashboardController::class, 'index'])->name('dashboard');
    Route::get('/assignments', [DriverDashboardController::class, 'assignments'])->name('assignments');
    Route::get('/status-updates', [DriverDashboardController::class, 'statusPage'])->name('status_page');
    Route::get('/exceptions', [DriverDashboardController::class, 'exceptionsPage'])->name('exceptions_page');
    Route::get('/proofs', [DriverDashboardController::class, 'proofsPage'])->name('proofs_page');
    Route::get('/dashboard/export/{queue}/{format}', [DriverDashboardController::class, 'exportDashboardQueue'])
        ->middleware('throttle:20,1')
        ->name('dashboard.export');
    Route::post('/status-update', [DriverDashboardController::class, 'updateStatus'])->name('status_update');
    Route::post('/bulk-status-update', [DriverDashboardController::class, 'bulkUpdateStatus'])->name('bulk_status_update');
    Route::post('/bulk-exception-report', [DriverDashboardController::class, 'bulkReportException'])->name('bulk_exception_report');
    Route::post('/bulk-proof-notes', [DriverDashboardController::class, 'bulkUpdateProofNotes'])->name('bulk_proof_notes');
    Route::post('/delivery-exception', [DriverDashboardController::class, 'reportDeliveryException'])->name('delivery_exception');
    Route::post('/delivery-proof', [DriverDashboardController::class, 'uploadDeliveryProof'])->name('delivery_proof');
    Route::delete('/notifications/{notification}', [DriverDashboardController::class, 'deleteNotification'])->name('notifications.delete');
    Route::delete('/notifications', [DriverDashboardController::class, 'clearNotifications'])->name('notifications.clear');
});
