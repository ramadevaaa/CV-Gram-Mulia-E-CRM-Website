<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Customer\RfqController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\ComplaintController;
use App\Http\Controllers\Supplier\SupplierTenderController;
use App\Http\Controllers\Admin\AdminRfqController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminTenderController;
use App\Http\Controllers\Admin\AdminComplaintController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminArticleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profile-company', [HomeController::class, 'profile'])->name('profile.company');
Route::get('/news', [HomeController::class, 'news'])->name('news');
Route::get('/news/{slug}', [HomeController::class, 'showArticle'])->name('article.show');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ==========================================
    // CLIENT ROUTES (B2C & B2B)
    // ==========================================
    Route::middleware('role:perorangan,perusahaan')->group(function () {
        // RFQ
        Route::get('/client/rfqs', [RfqController::class, 'index'])->name('client.rfqs');
        Route::get('/client/rfqs/create', [RfqController::class, 'create'])->name('client.rfqs.create');
        Route::post('/client/rfqs', [RfqController::class, 'store'])->name('client.rfqs.store');
        Route::get('/client/rfqs/{id}', [RfqController::class, 'show'])->name('client.rfqs.show');
        Route::get('/client/rfqs/{id}/pdf', [RfqController::class, 'downloadPdf'])->name('client.rfqs.pdf');
        Route::post('/client/rfqs/{id}/approve', [RfqController::class, 'approve'])->name('client.rfqs.approve');
        Route::get('/client/rfqs/{id}/reject', [RfqController::class, 'reject'])->name('client.rfqs.reject');

        // Orders
        Route::get('/client/orders', [OrderController::class, 'index'])->name('client.orders');
        Route::get('/client/orders/{id}', [OrderController::class, 'show'])->name('client.orders.show');
        Route::post('/client/orders/{id}/upload-po', [OrderController::class, 'uploadPo'])->name('client.orders.upload-po');
        Route::post('/client/orders/{id}/upload-payment', [OrderController::class, 'uploadPaymentProof'])->name('client.orders.upload-payment');

        // Complaint Tickets (E-CRM)
        Route::get('/client/tickets', [ComplaintController::class, 'index'])->name('client.tickets');
        Route::get('/client/tickets/create', [ComplaintController::class, 'create'])->name('client.tickets.create');
        Route::post('/client/tickets', [ComplaintController::class, 'store'])->name('client.tickets.store');
        Route::get('/client/tickets/{id}', [ComplaintController::class, 'show'])->name('client.tickets.show');
        Route::post('/client/tickets/{id}/message', [ComplaintController::class, 'sendMessage'])->name('client.tickets.message');
    });

    // ==========================================
    // SUPPLIER ROUTES
    // ==========================================
    Route::middleware('role:supplier')->group(function () {
        Route::get('/supplier/tenders', [SupplierTenderController::class, 'tenders'])->name('supplier.tenders');
        Route::post('/supplier/tenders/bid', [SupplierTenderController::class, 'storeBid'])->name('supplier.tenders.bid');
        Route::get('/supplier/bids', [SupplierTenderController::class, 'bids'])->name('supplier.bids');
    });

    // ==========================================
    // ADMIN ROUTES
    // ==========================================
    Route::middleware('role:admin')->group(function () {
        // Redirect /admin to /dashboard
        Route::get('/admin', function () {
            return redirect()->route('dashboard');
        });

        // User Verification
        Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users');
        Route::patch('/admin/users/{id}/verify', [AdminUserController::class, 'verify'])->name('admin.users.verify');

        // RFQ Review
        Route::get('/admin/rfqs', [AdminRfqController::class, 'index'])->name('admin.rfqs');
        Route::get('/admin/rfqs/{id}', [AdminRfqController::class, 'show'])->name('admin.rfqs.show');
        Route::patch('/admin/rfqs/{id}/price', [AdminRfqController::class, 'updatePrices'])->name('admin.rfqs.update-price');

        // Order Management
        Route::get('/admin/orders', [AdminOrderController::class, 'index'])->name('admin.orders');
        Route::get('/admin/orders/{id}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
        Route::patch('/admin/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.update-status');

        // Complaint Ticket Replies (E-CRM)
        Route::get('/admin/tickets', [AdminComplaintController::class, 'index'])->name('admin.tickets');
        Route::get('/admin/tickets/{id}', [AdminComplaintController::class, 'show'])->name('admin.tickets.show');
        Route::post('/admin/tickets/{id}/message', [AdminComplaintController::class, 'sendMessage'])->name('admin.tickets.message');
        Route::patch('/admin/tickets/{id}/resolve', [AdminComplaintController::class, 'resolve'])->name('admin.tickets.resolve');

        // Logistics Tenders
        Route::get('/admin/tenders', [AdminTenderController::class, 'index'])->name('admin.tenders');
        Route::post('/admin/tenders', [AdminTenderController::class, 'store'])->name('admin.tenders.store');
        Route::get('/admin/tenders/{id}', [AdminTenderController::class, 'show'])->name('admin.tenders.show');
        Route::patch('/admin/bids/{id}/accept', [AdminTenderController::class, 'acceptBid'])->name('admin.tenders.accept-bid');

        // News & Articles
        Route::get('/admin/articles', [AdminArticleController::class, 'index'])->name('admin.articles');
        Route::get('/admin/articles/create', [AdminArticleController::class, 'create'])->name('admin.articles.create');
        Route::post('/admin/articles', [AdminArticleController::class, 'store'])->name('admin.articles.store');
        Route::get('/admin/articles/{id}/edit', [AdminArticleController::class, 'edit'])->name('admin.articles.edit');
        Route::patch('/admin/articles/{id}', [AdminArticleController::class, 'update'])->name('admin.articles.update');
        Route::delete('/admin/articles/{id}', [AdminArticleController::class, 'destroy'])->name('admin.articles.destroy');
    });
});

require __DIR__.'/auth.php';

