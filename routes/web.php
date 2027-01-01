<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BursaryController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataController;
use App\Http\Controllers\FamilyController;
use App\Http\Controllers\FeeStructureController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MpesaController;
use App\Http\Controllers\ParentPortalController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentPortalController;
use App\Http\Controllers\StreamController;
use App\Http\Controllers\Teacher\AssessmentController;
use App\Http\Controllers\Teacher\AttendanceController;
use App\Http\Controllers\Teacher\HomeworkController;
use App\Http\Controllers\Teacher\ReportCardController;
use App\Http\Controllers\TransferController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/

Route::get('/', fn () => view('welcome'))->name('home');
Route::get('/design', [DashboardController::class, 'showcase'])->name('design');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/locale/{locale}', [AuthController::class, 'locale'])->name('locale');

/*
|--------------------------------------------------------------------------
| Role dashboards (designed UI) — protected
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', [DashboardController::class, 'show'])->defaults('role', 'admin')->name('admin');
});
Route::middleware(['auth', 'role:admin,bursar'])->group(function () {
    Route::get('/bursar', [DashboardController::class, 'show'])->defaults('role', 'bursar')->name('bursar');
});
Route::middleware(['auth', 'role:teacher,admin'])->group(function () {
    Route::get('/teacher', [DashboardController::class, 'show'])->defaults('role', 'teacher')->name('teacher');
});

/*
|--------------------------------------------------------------------------
| Admissions, learners, families, classes, transfers, data — admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
    Route::post('/students', [StudentController::class, 'store'])->name('students.store');
    Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');

    Route::get('/families', [FamilyController::class, 'index'])->name('families.index');
    Route::post('/families/link', [FamilyController::class, 'link'])->name('families.link');
    Route::post('/families', [FamilyController::class, 'store'])->name('families.store');

    Route::get('/classes', [ClassController::class, 'index'])->name('classes.index');
    Route::post('/classes', [ClassController::class, 'store'])->name('classes.store');
    Route::put('/classes/{class}', [ClassController::class, 'update'])->name('classes.update');
    Route::delete('/classes/{class}', [ClassController::class, 'destroy'])->name('classes.destroy');

    Route::post('/streams', [StreamController::class, 'store'])->name('streams.store');
    Route::put('/streams/{stream}', [StreamController::class, 'update'])->name('streams.update');
    Route::delete('/streams/{stream}', [StreamController::class, 'destroy'])->name('streams.destroy');

    Route::get('/transfers', [TransferController::class, 'index'])->name('transfers.index');
    Route::post('/transfers', [TransferController::class, 'store'])->name('transfers.store');

    Route::get('/data', [DataController::class, 'index'])->name('data.index');
    Route::post('/data/import', [DataController::class, 'import'])->name('data.import');
    Route::get('/data/export', [DataController::class, 'export'])->name('data.export');
    Route::get('/data/template', [DataController::class, 'template'])->name('data.template');
});

/*
|--------------------------------------------------------------------------
| Finance — admin + bursar
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,bursar'])->group(function () {
    Route::get('/finance', [FinanceController::class, 'index'])->name('finance.index');
    Route::get('/finance/audit', [FinanceController::class, 'audit'])->name('finance.audit');

    Route::get('/finance/structures', [FeeStructureController::class, 'index'])->name('finance.structures');
    Route::post('/finance/structures', [FeeStructureController::class, 'store'])->name('finance.structures.store');
    Route::put('/finance/structures/{structure}', [FeeStructureController::class, 'update'])->name('finance.structures.update');
    Route::delete('/finance/structures/{structure}', [FeeStructureController::class, 'destroy'])->name('finance.structures.destroy');

    Route::get('/finance/invoices', [InvoiceController::class, 'index'])->name('finance.invoices');
    Route::post('/finance/invoices/generate', [InvoiceController::class, 'generate'])->name('finance.invoices.generate');
    Route::get('/finance/invoices/{invoice}', [InvoiceController::class, 'show'])->name('finance.invoices.show');

    Route::post('/finance/payments', [PaymentController::class, 'store'])->name('finance.payments.store');
    Route::get('/finance/receipts/{payment}', [PaymentController::class, 'receipt'])->name('finance.receipt');

    Route::get('/finance/bursaries', [BursaryController::class, 'index'])->name('finance.bursaries');
    Route::post('/finance/bursaries', [BursaryController::class, 'store'])->name('finance.bursaries.store');

    Route::get('/finance/mpesa', [MpesaController::class, 'index'])->name('finance.mpesa');
    Route::post('/finance/mpesa/stk', [MpesaController::class, 'stkPush'])->name('finance.mpesa.stk');
    Route::post('/finance/mpesa/simulate', [MpesaController::class, 'simulateC2b'])->name('finance.mpesa.simulate');
    Route::post('/finance/mpesa/reconcile', [MpesaController::class, 'reconcile'])->name('finance.mpesa.reconcile');
    Route::post('/finance/mpesa/register-url', [MpesaController::class, 'registerUrl'])->name('finance.mpesa.register');
});

/*
|--------------------------------------------------------------------------
| Teacher portal — teacher + admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:teacher,admin'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance');
    Route::get('attendance/roster', [AttendanceController::class, 'roster'])->name('attendance.roster');
    Route::post('attendance', [AttendanceController::class, 'save'])->name('attendance.save');
    Route::post('attendance/sync', [AttendanceController::class, 'sync'])->name('attendance.sync');

    Route::get('assessments', [AssessmentController::class, 'index'])->name('assessments');
    Route::post('assessments', [AssessmentController::class, 'store'])->name('assessments.store');
    Route::delete('assessments/{assessment}', [AssessmentController::class, 'destroy'])->name('assessments.destroy');

    Route::get('homework', [HomeworkController::class, 'index'])->name('homework');
    Route::post('homework', [HomeworkController::class, 'store'])->name('homework.store');
    Route::delete('homework/{homework}', [HomeworkController::class, 'destroy'])->name('homework.destroy');

    Route::get('report-cards', [ReportCardController::class, 'index'])->name('report-cards');
    Route::post('report-cards/generate', [ReportCardController::class, 'generate'])->name('report-cards.generate');
    Route::get('report-cards/{reportCard}', [ReportCardController::class, 'show'])->name('report-cards.show');
});

/*
|--------------------------------------------------------------------------
| Parent portal — parent role, ownership enforced in controller
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:parent'])->group(function () {
    Route::get('/parent', [ParentPortalController::class, 'dashboard'])->name('parent');
    Route::get('/parent/messages', [ParentPortalController::class, 'messages'])->name('parent.messages');
    Route::post('/parent/messages', [ParentPortalController::class, 'sendMessage'])->name('parent.messages.send');
    Route::post('/parent/pay', [ParentPortalController::class, 'payNow'])->name('parent.pay');
});

/*
|--------------------------------------------------------------------------
| Student portal — student role, own record only
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/student', [StudentPortalController::class, 'dashboard'])->name('student');
    Route::get('/student/report-cards/{reportCard}', [StudentPortalController::class, 'reportCard'])->name('student.report-card');
});

/*
|--------------------------------------------------------------------------
| Notifications & alerts centre (in-app + SMS/email delivery log)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'readAll'])->name('notifications.read-all');
});

Route::middleware(['auth', 'role:admin,bursar'])->group(function () {
    Route::post('/notifications/preview-cost', [\App\Http\Controllers\NotificationController::class, 'previewCost'])->name('notifications.preview');
    Route::post('/notifications/send', [\App\Http\Controllers\NotificationController::class, 'sendNotice'])->name('notifications.send');
    Route::post('/notifications/results', [\App\Http\Controllers\NotificationController::class, 'sendResults'])->name('notifications.results');
});

/*
|--------------------------------------------------------------------------
| Safaricom Daraja async callbacks (public + CSRF-exempt)
|--------------------------------------------------------------------------
*/

Route::post('/mpesa/c2b/validation', [MpesaController::class, 'validation']);
Route::post('/mpesa/c2b/confirmation', [MpesaController::class, 'confirmation']);
Route::post('/mpesa/stk/callback', [MpesaController::class, 'stkCallback']);

/*
|--------------------------------------------------------------------------
| PWA manifest
|--------------------------------------------------------------------------
*/

Route::get('/manifest.webmanifest', function () {
    return response()->json([
        'id' => '/',
        'name' => 'Benedicta School Management',
        'short_name' => 'Benedicta',
        'description' => 'Fast, mobile-first school management for Kenyan CBC/CBE schools — PP1 to Senior School.',
        'start_url' => '/',
        'scope' => '/',
        'display' => 'standalone',
        'orientation' => 'portrait-primary',
        'background_color' => '#060c11',
        'theme_color' => '#0f766e',
        'categories' => ['education', 'productivity'],
        'icons' => [
            ['src' => '/icons/icon-192.png', 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any'],
            ['src' => '/icons/icon-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any'],
            ['src' => '/icons/icon-maskable-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable'],
            ['src' => '/icons/icon.svg', 'sizes' => 'any', 'type' => 'image/svg+xml', 'purpose' => 'any'],
        ],
    ])->header('Content-Type', 'application/manifest+json; charset=utf-8');
});
