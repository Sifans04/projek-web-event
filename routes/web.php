
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Order;
use Inertia\Inertia;

use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminAttendanceController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\TicketController;

// ==========================================
// KONFIGURASI DOMAIN
// ==========================================

$adminDomain = 'bissmillah1.test';
$buyerDomain = '127.0.0.1:8000';

// ==========================================
// DUA HALAMAN UTAMA BERDASARKAN DOMAIN
// ==========================================

Route::get('/', function (Request $request) use ($adminDomain, $buyerDomain) {

    $host = $request->getHost();
    $user = Auth::user();

    // WEBSITE ADMIN
    if ($host === $adminDomain) {

        if ($user && $user->role !== 'admin') {
            return redirect()->away("http://{$buyerDomain}/");
        }

        return Inertia::render('AdminWelcome');
    }

    // WEBSITE PEMBELI
    if ($host === '127.0.0.1') {

        if ($user && $user->role === 'admin') {
            return redirect()->away("http://{$adminDomain}/");
        }
    }

    return Inertia::render('Welcome');

})->name('home');

// ==========================================
// HALAMAN KHUSUS ADMIN
// ==========================================

Route::middleware(['auth', 'admin'])->group(function () {

    // Dashboard admin
    Route::get('/admin/dashboard', [
        AdminDashboardController::class,
        'index'
    ])->name('admin.dashboard');

    // ======================================
    // SCANNER QR TIKET
    // ======================================

    // Halaman scanner QR
    Route::get('/admin/scanner', [
        AdminAttendanceController::class,
        'scanner'
    ])->name('admin.scanner');

    // Proses scan QR
    Route::post('/admin/scanner/scan', [
        AdminAttendanceController::class,
        'scan'
    ])->name('admin.scanner.scan');

    // ======================================
    // LAPORAN
    // ======================================

    // Export laporan Excel
    Route::get('/admin/reports/export', [
        AdminReportController::class,
        'export'
    ])->name('admin.reports.export');

    // ======================================
    // PENGELOLAAN PESANAN
    // ======================================

    // Setujui pembayaran dan kirim tiket
    Route::post('/admin/orders/{order}/approve', [
        AdminOrderController::class,
        'approve'
    ])->name('admin.orders.approve');

    // Kirim ulang tiket ke email pembeli
    Route::post('/admin/orders/{order}/resend-ticket', [
        AdminOrderController::class,
        'resendTicket'
    ])->name('admin.orders.resend-ticket');

    // Tolak pembayaran
    Route::post('/admin/orders/{order}/reject', [
        AdminOrderController::class,
        'reject'
    ])->name('admin.orders.reject');

    // Check-in pembeli (fitur lama)
    Route::post('/admin/orders/{order}/check-in', [
        AdminAttendanceController::class,
        'checkIn'
    ])->name('admin.orders.checkin');

    // Check-out pembeli (fitur lama)
    Route::post('/admin/orders/{order}/check-out', [
        AdminAttendanceController::class,
        'checkOut'
    ])->name('admin.orders.checkout');

});

// ==========================================
// HALAMAN TIKET DAN DOWNLOAD PDF
// ==========================================

// Tampilan tiket publik melalui signed URL
Route::get('/ticket/{order}', [
    TicketController::class,
    'show'
])->middleware('signed')->name('tickets.public');

// Download tiket PDF
Route::get('/ticket/{order}/download', [
    TicketController::class,
    'downloadPdf'
])->middleware('signed')->name('tickets.public.pdf');

// ==========================================
// DASHBOARD BERDASARKAN ROLE
// ==========================================

Route::middleware('auth')->get('/dashboard', function (Request $request) {

    $user = Auth::user();

    // Admin menuju dashboard admin
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    // Pembeli tidak boleh menggunakan domain admin
    if ($request->getHost() === 'bissmillah1.test') {
        return redirect()->away('http://127.0.0.1:8000/dashboard');
    }

    // Ambil pesanan milik pembeli
    $orders = Order::where('user_id', Auth::id())
        ->latest()
        ->get();

    return Inertia::render('Dashboard', [
        'orders' => $orders,
    ]);

})->name('dashboard');

// ==========================================
// HALAMAN KHUSUS PEMBELI
// ==========================================

Route::middleware(['auth', 'buyer'])->group(function () {

    // Halaman pemesanan tiket
    Route::get('/orders/create', [
        OrderController::class,
        'create'
    ])->name('orders.create');

    // Simpan pesanan
    Route::post('/orders', [
        OrderController::class,
        'store'
    ])->name('orders.store');

    // Halaman pembayaran
    Route::get('/payment/{order}', [
        PaymentController::class,
        'show'
    ])->name('payment.show');

    // Upload bukti pembayaran
    Route::post('/payment/{order}/upload', [
        PaymentController::class,
        'uploadProof'
    ])->name('payment.upload');

    // Tiket pembeli
    Route::get('/my-ticket/{order}', [
        TicketController::class,
        'open'
    ])->name('tickets.open');

});

// ==========================================
// PENGATURAN AKUN
// ==========================================

require __DIR__ . '/settings.php';
